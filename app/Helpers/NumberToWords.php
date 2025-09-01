<?php

namespace App\Helpers;

class NumberToWords
{
    private static $ones = [
        '', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan',
        'sepuluh', 'sebelas', 'dua belas', 'tiga belas', 'empat belas', 'lima belas', 'enam belas', 'tujuh belas', 'delapan belas', 'sembilan belas'
    ];

    private static $tens = [
        '', '', 'dua puluh', 'tiga puluh', 'empat puluh', 'lima puluh', 'enam puluh', 'tujuh puluh', 'delapan puluh', 'sembilan puluh'
    ];

    private static $scales = [
        '', 'ribu', 'juta', 'miliar', 'triliun'
    ];

    /**
     * Convert number to Indonesian words
     *
     * @param int $number
     * @return string
     */
    public static function convert(int $number): string
    {
        if ($number == 0) {
            return 'nol';
        }

        if ($number < 0) {
            return 'minus ' . self::convert(abs($number));
        }

        $words = '';
        $scaleIndex = 0;

        while ($number > 0) {
            $chunk = $number % 1000;
            
            if ($chunk != 0) {
                $chunkWords = self::convertChunk($chunk);
                
                if ($scaleIndex > 0) {
                    $chunkWords .= ' ' . self::$scales[$scaleIndex];
                }
                
                $words = $chunkWords . ($words ? ' ' . $words : '');
            }
            
            $number = intval($number / 1000);
            $scaleIndex++;
        }

        return trim($words);
    }

    /**
     * Convert a 3-digit chunk to words
     *
     * @param int $number
     * @return string
     */
    private static function convertChunk(int $number): string
    {
        $words = '';
        
        // Handle hundreds
        $hundreds = intval($number / 100);
        if ($hundreds > 0) {
            if ($hundreds == 1) {
                $words .= 'seratus';
            } else {
                $words .= self::$ones[$hundreds] . ' ratus';
            }
        }
        
        // Handle tens and ones
        $remainder = $number % 100;
        if ($remainder > 0) {
            if ($words) {
                $words .= ' ';
            }
            
            if ($remainder < 20) {
                $words .= self::$ones[$remainder];
            } else {
                $tens = intval($remainder / 10);
                $ones = $remainder % 10;
                
                $words .= self::$tens[$tens];
                if ($ones > 0) {
                    $words .= ' ' . self::$ones[$ones];
                }
            }
        }
        
        return $words;
    }

    /**
     * Convert currency amount to Indonesian words with "rupiah"
     *
     * @param int $amount
     * @return string
     */
    public static function convertCurrency(int $amount): string
    {
        if ($amount == 0) {
            return 'nol rupiah';
        }

        $words = self::convert($amount);
        return $words . ' rupiah';
    }

    /**
     * Convert currency amount to Indonesian words with proper capitalization
     *
     * @param int $amount
     * @return string
     */
    public static function convertCurrencyCapitalized(int $amount): string
    {
        $words = self::convertCurrency($amount);
        return ucfirst($words);
    }
}