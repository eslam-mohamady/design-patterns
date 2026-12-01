<?php

namespace App\Reports;

use App\Domain\Money;
use App\Models\Order;

final class SalesReport extends Report
{
    protected function title(): string { return 'Sales report'; }

    protected function rows(): array
    {
        return Order::where('status', 'paid')
            ->orderBy('id')
            ->get(['id', 'customer_email', 'total_cents'])
            ->toArray();
    }

    protected function formatRow(array $row): string
    {
        $total = Money::fromCents($row['total_cents'])->format();

        return "#{$row['id']} {$row['customer_email']} {$total}";
    }

    protected function footer(): string
    {
        $sum = (int) Order::where('status', 'paid')->sum('total_cents');

        return 'Total: '.Money::fromCents($sum)->format();
    }
}
