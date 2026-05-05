<?php

namespace App\Services;

use Illuminate\Support\Str;
use ZipArchive;

class XlsxStudentListImporter
{
    /**
     * Parse the workbook (all sheets) and return rows keyed by normalized header names.
     *
     * Required headers (case-insensitive): Firstname, Middlename (optional), Lastname, Email
     *
     * @return array<int, array{first_name:string, middle_name:?string, last_name:string, email:string}>
     */
    public function parse(string $absolutePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($absolutePath) !== true) {
            return [];
        }

        $sharedStrings = $this->readSharedStrings($zip);
        $sheetPaths = $this->listSheetPaths($zip);

        $all = [];
        $seenEmails = [];

        foreach ($sheetPaths as $sheetPath) {
            $rows = $this->readSheetRowsFromZip($zip, $sheetPath, $sharedStrings);
            if ($rows === []) {
                continue;
            }

            $parsed = $this->parseRowsWithHeader($rows);
            foreach ($parsed as $item) {
                $email = $item['email'];
                if (isset($seenEmails[$email])) {
                    continue;
                }
                $seenEmails[$email] = true;
                $all[] = $item;
            }
        }

        $zip->close();
        return $all;
    }

    private function normalizeHeader(string $value): string
    {
        $v = Str::of($value)->lower()->replaceMatches('/[^a-z]/', '')->toString();
        return $v;
    }

    /**
     * Minimal XLSX reader using ZipArchive + XML.
     *
     * @return array<int, array<int, string>>
     */
    private function readSheetRowsFromZip(ZipArchive $zip, string $sheetPath, array $sharedStrings): array
    {
        $sheetXml = $zip->getFromName($sheetPath);
        if ($sheetXml === false) {
            return [];
        }

        $xml = @simplexml_load_string($sheetXml);
        if ($xml === false || !isset($xml->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                $ref = (string)($c['r'] ?? '');
                $colIndex = $this->columnIndexFromCellRef($ref);
                $type = (string)($c['t'] ?? '');
                $v = isset($c->v) ? (string)$c->v : '';

                $value = $v;
                if ($type === 's') {
                    $value = $sharedStrings[(int)$v] ?? '';
                }

                $cells[$colIndex] = $value;
            }

            if ($cells === []) {
                continue;
            }

            $max = max(array_keys($cells));
            $out = [];
            for ($i = 0; $i <= $max; $i++) {
                $out[] = (string)($cells[$i] ?? '');
            }
            $rows[] = $out;
        }

        return $rows;
    }

    /**
     * @return array<int, array{first_name:string, middle_name:?string, last_name:string, email:string}>
     */
    private function parseRowsWithHeader(array $rows): array
    {
        // Find the first non-empty row that contains the required headers.
        $headerRowIndex = null;
        $headerIndex = null;
        $format = null; // 'split' = Firstname/Lastname/Email, 'combined' = NO/Name/Email

        foreach ($rows as $i => $r) {
            $normalized = array_map([$this, 'normalizeHeader'], $r);
            $index = [];
            foreach ($normalized as $ci => $h) {
                if ($h !== '') {
                    $index[$h] = $ci;
                }
            }

            // Format 1: separate Firstname, Lastname, Email columns
            $firstIdx = $index['firstname'] ?? null;
            $lastIdx  = $index['lastname']  ?? null;
            $emailIdx = $index['email']     ?? null;

            if ($firstIdx !== null && $lastIdx !== null && $emailIdx !== null) {
                $headerRowIndex = $i;
                $headerIndex    = $index;
                $format         = 'split';
                break;
            }

            // Format 2: NO / Name / EMAIL  (Name = "LASTNAME, Firstname Middlename")
            $nameIdx  = $index['name']  ?? null;
            $emailIdx = $index['email'] ?? null;

            if ($nameIdx !== null && $emailIdx !== null) {
                $headerRowIndex = $i;
                $headerIndex    = $index;
                $format         = 'combined';
                break;
            }
        }

        if ($headerRowIndex === null || $headerIndex === null || $format === null) {
            return [];
        }

        $out = [];

        if ($format === 'split') {
            $firstIdx  = $headerIndex['firstname'];
            $middleIdx = $headerIndex['middlename'] ?? null;
            $lastIdx   = $headerIndex['lastname'];
            $emailIdx  = $headerIndex['email'];

            foreach (array_slice($rows, $headerRowIndex + 1) as $r) {
                $email  = trim((string)($r[$emailIdx] ?? ''));
                $first  = trim((string)($r[$firstIdx] ?? ''));
                $last   = trim((string)($r[$lastIdx]  ?? ''));
                $middle = $middleIdx !== null ? trim((string)($r[$middleIdx] ?? '')) : '';

                if ($email === '' && $first === '' && $last === '') {
                    continue;
                }
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                if ($first === '' || $last === '') {
                    continue;
                }

                $out[] = [
                    'first_name'  => $first,
                    'middle_name' => $middle !== '' ? $middle : null,
                    'last_name'   => $last,
                    'email'       => Str::lower($email),
                ];
            }
        } else {
            // Format 2: Name column is "LASTNAME, Firstname Middlename"
            $nameIdx  = $headerIndex['name'];
            $emailIdx = $headerIndex['email'];

            foreach (array_slice($rows, $headerRowIndex + 1) as $r) {
                $email    = trim((string)($r[$emailIdx] ?? ''));
                $fullName = trim((string)($r[$nameIdx]  ?? ''));

                if ($email === '' && $fullName === '') {
                    continue;
                }
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                if ($fullName === '') {
                    continue;
                }

                // Split "LASTNAME, Given Names" on the first comma
                if (str_contains($fullName, ',')) {
                    [$rawLast, $rawGiven] = explode(',', $fullName, 2);
                    $last  = trim($rawLast);
                    $given = trim($rawGiven);
                } else {
                    // No comma: treat entire value as first name, last name unknown
                    $last  = '';
                    $given = $fullName;
                }

                if ($last === '' || $given === '') {
                    continue;
                }

                // Split given names: first word = first name, rest = middle name
                $givenParts = preg_split('/\s+/', $given, 2);
                $first      = $givenParts[0] ?? '';
                $middle     = isset($givenParts[1]) && $givenParts[1] !== '' ? $givenParts[1] : null;

                if ($first === '') {
                    continue;
                }

                $out[] = [
                    'first_name'  => $first,
                    'middle_name' => $middle,
                    'last_name'   => $last,
                    'email'       => Str::lower($email),
                ];
            }
        }

        return $out;
    }

    /**
     * @return array<int, string> paths inside zip, e.g. "xl/worksheets/sheet1.xml"
     */
    private function listSheetPaths(ZipArchive $zip): array
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        if ($workbookXml === false) {
            return ['xl/worksheets/sheet1.xml'];
        }

        $workbook = @simplexml_load_string($workbookXml);
        if ($workbook === false) {
            return ['xl/worksheets/sheet1.xml'];
        }

        $workbook->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $rels = $relsXml !== false ? @simplexml_load_string($relsXml) : false;

        $ridToTarget = [];
        if ($rels !== false) {
            foreach ($rels->Relationship as $rel) {
                $id = (string)($rel['Id'] ?? '');
                $target = (string)($rel['Target'] ?? '');
                if ($id !== '' && $target !== '') {
                    $ridToTarget[$id] = 'xl/' . ltrim($target, '/');
                }
            }
        }

        $paths = [];
        if (isset($workbook->sheets->sheet)) {
            foreach ($workbook->sheets->sheet as $sheet) {
                $rid = (string)($sheet->attributes('r', true)->id ?? '');
                if ($rid !== '' && isset($ridToTarget[$rid])) {
                    $paths[] = $ridToTarget[$rid];
                }
            }
        }

        if ($paths === []) {
            return ['xl/worksheets/sheet1.xml'];
        }

        return array_values(array_unique($paths));
    }

    /**
     * @return array<int, string>
     */
    private function readSharedStrings(ZipArchive $zip): array
    {
        $xmlStr = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlStr === false) {
            return [];
        }

        $xml = @simplexml_load_string($xmlStr);
        if ($xml === false) {
            return [];
        }

        $out = [];
        foreach ($xml->si as $si) {
            // Rich text can have multiple <r><t> nodes.
            if (isset($si->t)) {
                $out[] = (string)$si->t;
                continue;
            }

            $parts = [];
            foreach ($si->r as $r) {
                if (isset($r->t)) {
                    $parts[] = (string)$r->t;
                }
            }
            $out[] = implode('', $parts);
        }

        return $out;
    }

    private function columnIndexFromCellRef(string $ref): int
    {
        // e.g. "C5" -> "C"
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($ref)) ?? '';
        $n = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $n = $n * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $n - 1);
    }
}

