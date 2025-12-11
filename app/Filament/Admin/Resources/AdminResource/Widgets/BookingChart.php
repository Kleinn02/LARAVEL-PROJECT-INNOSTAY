<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Booking;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class BookingChart extends ChartWidget
{
    protected static ?string $heading = 'Bookings This Week';

    protected function getData(): array
    {
        $bookings = Booking::query()
            ->where('created_at', '>=', now()->startOfWeek())
            ->get()
            ->groupBy(fn($booking) => Carbon::parse($booking->created_at)->format('l'))
            ->map(fn($group) => $group->count());

        $days = collect(Carbon::getDays())->map(fn($day) => ucfirst($day));

        return [
            'datasets' => [
                [
                    'label' => 'Bookings',
                    'data' => $days->map(fn($day) => $bookings->get($day, 0))->toArray(),
                ],
            ],
            'labels' => $days->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): ?array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1, // Shows 0, 1, 2, 3, ...
                        'precision' => 0, // No decimal places
                    ],
                ],
            ],
        ];
    }




}
