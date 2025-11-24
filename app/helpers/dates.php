<?php
declare(strict_types=1);

function date_presets(): array
{
    $today = new DateTimeImmutable('today');
    $yesterday = $today->modify('-1 day');

    return [
        'today' => [
            'label' => 'Today',
            'start' => $today->format('Y-m-d 00:00:00'),
            'end' => $today->format('Y-m-d 23:59:59'),
        ],
        'yesterday' => [
            'label' => 'Yesterday',
            'start' => $yesterday->format('Y-m-d 00:00:00'),
            'end' => $yesterday->format('Y-m-d 23:59:59'),
        ],
        'last7' => [
            'label' => 'Last 7 Days',
            'start' => $today->modify('-6 days')->format('Y-m-d 00:00:00'),
            'end' => $today->format('Y-m-d 23:59:59'),
        ],
        'last30' => [
            'label' => 'Last 30 Days',
            'start' => $today->modify('-29 days')->format('Y-m-d 00:00:00'),
            'end' => $today->format('Y-m-d 23:59:59'),
        ],
        'this_month' => [
            'label' => 'This Month',
            'start' => $today->modify('first day of this month')->format('Y-m-d 00:00:00'),
            'end' => $today->modify('last day of this month')->format('Y-m-d 23:59:59'),
        ],
        'last_month' => [
            'label' => 'Last Month',
            'start' => $today->modify('first day of last month')->format('Y-m-d 00:00:00'),
            'end' => $today->modify('last day of last month')->format('Y-m-d 23:59:59'),
        ],
    ];
}

function parse_date_range(?string $input): ?array
{
    if ($input === null || $input === '') {
        return null;
    }

    $presets = date_presets();
    if (isset($presets[$input])) {
        return $presets[$input];
    }

    $parts = preg_split('/\\s+to\\s+/i', trim($input));
    if (count($parts) === 2) {
        try {
            $start = new DateTimeImmutable($parts[0]);
            $end = new DateTimeImmutable($parts[1]);
            return [
                'label' => 'Custom',
                'start' => $start->format('Y-m-d 00:00:00'),
                'end' => $end->format('Y-m-d 23:59:59'),
            ];
        } catch (Exception $e) {
            return null;
        }
    }

    return null;
}
