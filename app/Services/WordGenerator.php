<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

class WordGenerator
{
    const CHUNKS_PER_PAGE = 10;
    const MAX_PAGES_PER_FILE = 100;
    public function generate(
        array $words,
        string $outputDir,
        string $namaKitab,
        string $paperSize,
        bool $tafsir = false
    ): array
    {

        $chunks = array_chunk($words, 5);

        $chunksPerFile =
            self::CHUNKS_PER_PAGE *
            self::MAX_PAGES_PER_FILE;

        $fileGroups = array_chunk(
            $chunks,
            $chunksPerFile
        );

        $generatedFiles = [];

        $timestamp = time();

        foreach ($fileGroups as $fileIndex => $fileGroup) {

            $phpWord = new PhpWord();

            $paper = $this->getPaperSettings(
                $paperSize
            );

            $section = $phpWord->addSection([
                'pageSizeW' => $paper['width'],
                'pageSizeH' => $paper['height'],
                'marginTop' => 500,
                'marginBottom' => 500,
                'marginLeft' => 500,
                'marginRight' => 500,
            ]);

            foreach ($fileGroup as $chunk) {

                $chunk = array_pad($chunk, 5, '');

                $chunk = array_reverse($chunk);

                $table = $section->addTable([
                    'alignment' => Jc::CENTER,
                ]);

                // BARIS ARAB
                $table->addRow();

                foreach ($chunk as $word) {

                    $cell = $table->addCell(2000);
                    
                    if ($tafsir) {
                        $word = $this->applyTafsirStyle(
                            $word
                        );
                    }
                    // Paksa RTL

                    $displayWord =
                        "\u{202B}" .
                        trim($word) .
                        "\u{202C}";

                    $textrun = $cell->addTextRun([
                        'alignment' => Jc::CENTER,
                    ]);

                    $textrun->addText(
                        $displayWord,
                        [
                            'name' => 'Traditional Arabic',
                            'size' => 18,
                        ]
                    );
                }

                // BARIS MAKNA
                $table->addRow(700);

                foreach ($chunk as $word) {

                    $cell = $table->addCell(1500);

                    // Jika kolom Arab kosong,
                    // jangan buat border makna
                    if (trim($word) === '') {
                        continue;
                    }

                    $style = $cell->getStyle();

                    $style->setBorderTopSize(0);
                    $style->setBorderBottomSize(0);

                    $style->setBorderLeftSize(8);
                    $style->setBorderRightSize(8);

                    $style->setBorderLeftColor('000000');
                    $style->setBorderRightColor('000000');

                    $style->setBorderTopColor('FFFFFF');
                    $style->setBorderBottomColor('FFFFFF');
                }
            }
            $fileName =
                $namaKitab .
                '_' .
                $timestamp .
                '_part_' .
                ($fileIndex + 1) .
                '.docx';

            $fullPath =
                $outputDir .
                DIRECTORY_SEPARATOR .
                $fileName;

            $writer = IOFactory::createWriter(
                $phpWord,
                'Word2007'
            );

            $writer->save($fullPath);

            $generatedFiles[] = $fileName;
        }

        return $generatedFiles;
    }

    private function applyTafsirStyle(
        string $word
    ): string
    {
        return str_replace(
            [
                '{',
                '}',
                '«',
                '»',
            ],
            [
                '﴿',
                '﴾',
                '«',
                '»',
            ],
            $word
        );
    }

    private function getPaperSettings(
        string $paperSize
    ): array
    {
        return match ($paperSize) {

            'A5' => [
                'width' => 8390,
                'height' => 11905,
            ],

            'F4' => [
                'width' => 12240,
                'height' => 20160,
            ],

            default => [
                'width' => 11905,
                'height' => 16837,
            ],
        };
    }
}