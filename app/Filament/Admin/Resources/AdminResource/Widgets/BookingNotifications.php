<?php

namespace App\Filament\Widgets;

use App\Models\BookingNotification;
use Filament\Widgets\Widget;
use Illuminate\Contracts\View\View;

class BookingNotifications extends Widget
{
    protected static string $view = 'filament.widgets.booking-notifications';
    
    protected int|string|array $columnSpan = 'full';

    public function getViewData(): array
    {
        return [
            'notifications' => $this->getUnreadNotifications(),
        ];
    }

    protected function getUnreadNotifications()
    {
        return BookingNotification::with('booking')
            ->where('is_read', false)
            ->latest()
            ->limit(10)
            ->get();
    }

    public function markAsRead($id): void
    {
        BookingNotification::where('id', $id)->update(['is_read' => true]);
        $this->dispatch('notification-marked-read');
    }
}