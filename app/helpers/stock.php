<?php
declare(strict_types=1);

function stock_balance(array $ledger): int
{
    return array_reduce($ledger, function ($carry, $entry) {
        $qty = (int) ($entry['quantity'] ?? 0);
        $direction = strtolower($entry['direction'] ?? $entry['type'] ?? 'in');

        if (in_array($direction, ['out', 'sale', 'issue'], true)) {
            return $carry - $qty;
        }

        return $carry + $qty;
    }, 0);
}
