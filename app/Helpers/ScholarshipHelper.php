<?php

namespace App\Helpers;

use Illuminate\Support\Collection;

class ScholarshipHelper
{
    /**
     * Get semester name with year.
     */
    public static function getSemesterLabel($semester, $year): string
    {
        return "Semester {$semester}, {$year}";
    }

    /**
     * Get current semester (1 or 2 based on month).
     */
    public static function getCurrentSemester(): int
    {
        return now()->month <= 6 ? 1 : 2;
    }

    /**
     * Format Philippine peso amount.
     */
    public static function formatPeso($amount): string
    {
        return '₱' . number_format($amount, 2);
    }

    /**
     * Get claim status label with color.
     */
    public static function getStatusBadge($status): string
    {
        $colors = [
            'claimed' => 'bg-green-100 text-green-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'not_claimed' => 'bg-red-100 text-red-800',
        ];

        $color = $colors[$status] ?? 'bg-gray-100 text-gray-800';
        $label = ucfirst(str_replace('_', ' ', $status));

        return "<span class=\"inline-block px-3 py-1 rounded-full text-sm font-semibold {$color}\">{$label}</span>";
    }

    /**
     * Calculate total by grouping collection.
     */
    public static function calculateTotal(Collection $items, $amountField = 'amount_received'): float
    {
        return $items->sum($amountField) ?? 0;
    }

    /**
     * Get percentage of total.
     */
    public static function getPercentage($amount, $total): float
    {
        return $total > 0 ? round(($amount / $total) * 100, 2) : 0;
    }
}
