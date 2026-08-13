<?php

namespace App\Filament\Pages;

use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class UserApproval extends Page
{
    use HasPageShield;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-check-badge';
    protected static string|\UnitEnum|null $navigationGroup = 'Administration';
    protected static ?string $title = 'Internship Applications';
    protected static ?string $navigationLabel = 'Internship Applications';
    protected string $view = 'filament.pages.user-approval';

    public function approve(int $userId): void
    {
        $user = User::findOrFail($userId);

        $user->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        Notification::make()
            ->title("{$user->name} has been approved")
            ->success()
            ->send();
    }

    public function reject(int $userId): void
    {
        $user = User::findOrFail($userId);
        $userName = $user->name;

        // Hapus relasi dulu kalau tidak ada cascade di foreign key
        $user->teams()->detach();
        $user->detailUser()?->delete();

        $user->delete();

        Notification::make()
            ->title("{$userName} telah ditolak dan akun dihapus")
            ->danger()
            ->send();
    }

    public function getPendingUsers()
    {
        return User::query()
            ->where('status', 'pending')
            ->with(['detailUser', 'teams'])
            ->get();
    }
}