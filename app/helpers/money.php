<?php
declare(strict_types=1);

function format_ugx(float $amount, bool $withSymbol = true): string
{
    $formatted = number_format($amount, 0, '.', ',');
    return $withSymbol ? 'UGX ' . $formatted : $formatted;
}

function sum_amounts(array $rows, string $field): float
{
    return array_reduce($rows, function ($carry, $row) use ($field) {
        return $carry + (float) ($row[$field] ?? 0);
    }, 0.0);
}
