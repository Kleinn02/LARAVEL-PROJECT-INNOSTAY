<?php

namespace App\Filament\Admin\Pages;

use App\Models\BookingNotification;
use Filament\Pages\Page;

class Notifications extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-bell';

    protected static string $view = 'filament.admin.pages.notifications';

    protected static ?string $navigationLabel = 'Notifications';

    protected static ?int $navigationSort = 2;

    // ❌ Remove this: public $notifications;

    // ✅ Use computed property instead
    public bool $unreadOnly = false;

    public function getNotificationsProperty()
    {
        $query = BookingNotification::with('booking')->orderByDesc('created_at');

        if ($this->unreadOnly) {
            $query->where('is_read', false);
        }

        return $query->paginate(10);
    }

    public function markAsRead(string $id): void
    {
        BookingNotification::where('id', $id)->update(['is_read' => true]);
    }
    
    public function markAllAsRead(): void
    {
        BookingNotification::where('is_read', false)->update(['is_read' => true]);
        $this->dispatch('notify', [
            'message' => 'All notifications marked as read!',
            'type' => 'success',
        ]);
    }

}
