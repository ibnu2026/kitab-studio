<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\Element\Table;

class WordReader
{
    public function read(string $file): string
    {
        $phpWord = IOFactory::load($file);

        $text = '';

        foreach ($phpWord->getSections() as $section) {
            $text .= $this->extractText(
                $section->getElements()
            );
        }

        return trim($text);
    }

    private function extractText(array $elements): string
    {
        $text = '';

        foreach ($elements as $element) {

            if ($element instanceof Text) {

                $text .= ' ' . $element->getText();

            }

            elseif ($element instanceof TextRun) {

                $text .= $this->extractText(
                    $element->getElements()
                );

            }

            elseif ($element instanceof Table) {

                foreach ($element->getRows() as $row) {

                    foreach ($row->getCells() as $cell) {

                        $text .= $this->extractText(
                            $cell->getElements()
                        );

                    }

                }

            }

        }

        return $text;
    }
}