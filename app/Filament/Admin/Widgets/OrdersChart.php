<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class OrdersChart extends ChartWidget
{
    protected static ?string $heading = 'Orders (last 30 days)';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $start = Carbon::now()->subDays(29)->startOfDay();
        $labels = [];
        $values = [];
        $revenue = [];

        for ($i = 0; $i < 30; $i++) {
            $day = $start->copy()->addDays($i);
            $labels[] = $day->format('M j');
            $values[] = Order::whereDate('created_at', $day->toDateString())->count();
            $revenue[] = (float) Order::whereDate('created_at', $day->toDateString())
                ->where('status', Order::STATUS_PAID)
                ->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $values,
                    'borderColor' => 'rgb(99, 102, 241)',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.15)',
                    'tension' => 0.35,
                    'fill' => true,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Revenue',
                    'data' => $revenue,
                    'borderColor' => 'rgb(236, 72, 153)',
                    'backgroundColor' => 'rgba(236, 72, 153, 0.15)',
                    'tension' => 0.35,
                    'fill' => false,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['type' => 'linear', 'display' => true, 'position' => 'left'],
                'y1' => ['type' => 'linear', 'display' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false]],
            ],
        ];
    }
}
