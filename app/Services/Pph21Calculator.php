<?php

namespace App\Services;

class Pph21Calculator
{
    /**
     * Create a new class instance.
     */

    public static function calculate($grossSalary, $ptkpStatus)
    {
        $category = self::getCategory($ptkpStatus);

        $rate = self::getTerRate($category, $grossSalary);

        return $grossSalary * $rate;
    }

    private static function getCategory($status)
    {
        return match (strtoupper($status)) {
            'TK/0', 'TK/1', 'K/0' => 'A',
            'TK/2', 'TK/3', 'K/1', 'K/2' => 'B',
            'K/3' => 'C',
            default => 'A',
        };
    }

    private static function getTerRate($category, $income)
    {
        $rates = [
            'A' => [
                [5400000, 0],
                [5650000, 0.0025],
                [5950000, 0.005],
                [6300000, 0.0075],
                [6750000, 0.01],
                [7500000, 0.015],
                [8550000, 0.02],
                [9650000, 0.0225],
                [10050000, 0.025],
                [10350000, 0.03],
                [9999999999, 0.34]
            ],
            'B' => [
                [6200000, 0],
                [6500000, 0.0025],
                [6850000, 0.005],
                [9999999999, 0.34]
            ],
            'C' => [
                [6600000, 0],
                [6950000, 0.0025],
                [9999999999, 0.34]
            ]
        ];

        foreach ($rates[$category] as $tier) {
            if ($income <= $tier[0]) {
                return $tier[1];
            }
        }

        return 0;
    }
}
