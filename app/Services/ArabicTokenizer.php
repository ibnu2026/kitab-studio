<?php

namespace App\Services;

class ArabicTokenizer
{
    public function split(string $text): array
    {
        $text = $this->normalizeArabic($text);
        // Hapus spasi sebelum tanda baca penutup
        $text = preg_replace(
            '/\s+([،؛:.,\)\]}\»])/u',
            '$1',
            $text
        );

        // Hapus spasi sesudah tanda baca pembuka
        $text = preg_replace(
            '/([\(\[\{«])\s+/u',
            '$1',
            $text
        );

        // Rapikan spasi berlebih
        $text = preg_replace('/\s+/u', ' ', $text);

        $words = preg_split('/\s+/u', trim($text));

        return array_values(
            array_filter($words, fn ($word) => trim($word) !== '')
        );
    }

    private function normalizeArabic(string $text): string
    {
        $harakat = '[\x{064B}-\x{065F}\x{0670}]';

        $text = preg_replace(
            '/\s+(' . $harakat . ')/u',
            '$1',
            $text
        );

        return $text;
    }
}