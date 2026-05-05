<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

class PdfStudentIdExtractor
{
    public function extractFromFile(string $filePath): array
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($filePath);

        return $this->extractStudentIdsFromText($pdf->getText());
    }

    public function extractStudentIdsFromText(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $ids = [];

        $headerFound = false;
        $codeColumnIndex = -1;

        foreach ($lines as $line) {
            $columns = preg_split('/\s+/', trim($line)) ?: [];
            foreach ($columns as $index => $column) {
                if (strtoupper($column) === 'CODE') {
                    $codeColumnIndex = $index;
                    $headerFound = true;
                    break 2;
                }
            }
        }

        if ($headerFound && $codeColumnIndex >= 0) {
            foreach ($lines as $line) {
                $columns = preg_split('/\s+/', trim($line)) ?: [];
                if (count($columns) > $codeColumnIndex) {
                    $value = trim((string) $columns[$codeColumnIndex]);
                    if ($value !== '' && strtoupper($value) !== 'CODE') {
                        $ids[] = $value;
                    }
                }
            }
        } else {
            preg_match_all('/\b\d{4,20}\b/', $text, $matches);
            $ids = $matches[0] ?? [];
        }

        $ids = array_map(static fn (string $id) => trim($id), $ids);
        $ids = array_filter($ids, static fn (string $id) => $id !== '');

        return array_values(array_unique($ids));
    }
}

