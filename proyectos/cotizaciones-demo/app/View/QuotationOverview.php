<?php

namespace App\View;

use App\Models\Cotizacion;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class QuotationOverview
{
    public function compose(View $view): void
    {
        $today = CarbonImmutable::now();
        $month = $today->startOfMonth();
        $start = $month->subMonths(11);
        $series = [];
        $ranges = [
            '1D' => [$today->startOfDay(), 'hour', 24, 'Y-m-d H', 'H:i'],
            '1W' => [$today->startOfDay()->subDays(6), 'day', 7, 'Y-m-d', 'd/m'],
            '1M' => [$today->startOfDay()->subDays(29), 'day', 30, 'Y-m-d', 'd/m'],
            '6M' => [$month->subMonths(5), 'month', 6, 'Y-m', 'm/Y'],
            '1Y' => [$start, 'month', 12, 'Y-m', 'm/Y'],
        ];
        foreach ($ranges as $range => [$first, $unit, $length, $key, $label]) {
            for ($i = 0; $i < $length; $i++) {
                $date = $first->addUnit($unit, $i);
                if ($date > $today) break;
                $series[$range][$date->format($key)] = ['date' => $date->format($label), 'amount' => 0, 'count' => 0];
            }
        }
        $sales = (int) auth()->user()->role_id === 3;
        $query = Cotizacion::query()->whereBetween('created_at', [$start, $today]);
        if ($sales) $query->where('user_id', auth()->id());
        $months = [];
        foreach ($query->select('created_at', 'estado', 'total_usd')->cursor() as $quote) {
            $date = $quote->created_at;
            foreach ($ranges as $range => $definition) {
                $key = $date->format($definition[3]);
                if (!isset($series[$range][$key])) continue;
                $series[$range][$key]['amount'] += (int) round((float) $quote->total_usd * 100);
                $series[$range][$key]['count']++;
            }
            $monthKey = $date->format('Y-m');
            foreach (['total', $quote->estado] as $state) {
                $months[$monthKey][$state] = ($months[$monthKey][$state] ?? 0) + 1;
            }
        }
        $view->with([
            'periods' => array_map('array_values', $series),
            'thisMonth' => $months[$month->format('Y-m')] ?? [],
            'lastMonth' => $months[$month->subMonth()->format('Y-m')] ?? [],
        ]);
    }
}
