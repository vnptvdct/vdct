<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function vn_money_words(int $amount): string
{
    if ($amount === 0) {
        return 'Không đồng';
    }

    $units = ['', ' nghìn', ' triệu', ' tỷ'];
    $number = (string) $amount;
    $chunks = [];

    while ($number !== '') {
        $chunks[] = (int) substr($number, -3);
        $number = substr($number, 0, -3);
    }

    $text = [];
    foreach ($chunks as $index => $chunk) {
        if ($chunk === 0) {
            continue;
        }
        $text[] = trim(read_three_digits($chunk) . $units[$index]);
    }

    return ucfirst(implode(' ', array_reverse($text))) . ' đồng chẵn';
}

function read_three_digits(int $n): string
{
    $digits = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
    $hundreds = intdiv($n, 100);
    $tens = intdiv($n % 100, 10);
    $ones = $n % 10;

    $parts = [];
    if ($hundreds > 0) {
        $parts[] = $digits[$hundreds] . ' trăm';
    }

    if ($tens > 1) {
        $parts[] = $digits[$tens] . ' mươi';
        if ($ones === 1) {
            $parts[] = 'mốt';
        } elseif ($ones === 5) {
            $parts[] = 'lăm';
        } elseif ($ones > 0) {
            $parts[] = $digits[$ones];
        }
    } elseif ($tens === 1) {
        $parts[] = 'mười';
        if ($ones === 5) {
            $parts[] = 'lăm';
        } elseif ($ones > 0) {
            $parts[] = $digits[$ones];
        }
    } elseif ($ones > 0) {
        if ($hundreds > 0) {
            $parts[] = 'lẻ';
        }
        $parts[] = $digits[$ones];
    }

    return implode(' ', $parts);
}
