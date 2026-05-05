<?php

namespace Tests\Unit;

use App\Services\PdfStudentIdExtractor;
use PHPUnit\Framework\TestCase;

class PdfStudentIdExtractorTest extends TestCase
{
    public function test_it_extracts_ids_from_code_column_text(): void
    {
        $text = <<<TEXT
        NAME COURSE CODE
        Alice BSIT 20240001
        Bob BSEd 20240002
        TEXT;

        $extractor = new PdfStudentIdExtractor();

        $this->assertSame(
            ['20240001', '20240002'],
            $extractor->extractStudentIdsFromText($text),
        );
    }

    public function test_it_falls_back_to_numeric_tokens_when_no_code_column_exists(): void
    {
        $text = 'Student IDs: 99112233 and 88445566.';

        $extractor = new PdfStudentIdExtractor();

        $this->assertSame(
            ['99112233', '88445566'],
            $extractor->extractStudentIdsFromText($text),
        );
    }
}
