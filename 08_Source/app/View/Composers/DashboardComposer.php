<?php

namespace App\View\Composers;

use App\Models\Booking;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardComposer
{
    public function compose(View $view): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $isAdmin = $user->role === 'ADMIN';

        if ($isAdmin) {
            $stats = [
                ['label' => 'Listing aktif', 'value' => Item::query()->whereNull('deleted_at')->where('status', 'ACTIVE')->count()],
                ['label' => 'Menunggu keputusan', 'value' => Booking::query()->where('status', 'PENDING')->count()],
                ['label' => 'Total pengajuan', 'value' => Booking::query()->count()],
                ['label' => 'Transaksi selesai', 'value' => Booking::query()->where('status', 'COMPLETED')->count()],
            ];

            $recent = Booking::query()
                ->with(['item', 'renter', 'owner'])
                ->latest()
                ->take(5)
                ->get();
        } else {
            $stats = [
                ['label' => 'Listing saya', 'value' => Item::query()->whereNull('deleted_at')->where('owner_id', $user->id)->count()],
                ['label' => 'Menunggu keputusan', 'value' => Booking::query()->where('owner_id', $user->id)->where('status', 'PENDING')->count()],
                ['label' => 'Pengajuan saya', 'value' => Booking::query()->where('renter_id', $user->id)->count()],
                ['label' => 'Transaksi selesai', 'value' => Booking::query()
                    ->where(fn ($query) => $query->where('owner_id', $user->id)->orWhere('renter_id', $user->id))
                    ->where('status', 'COMPLETED')
                    ->count()],
            ];

            $recent = Booking::query()
                ->with(['item', 'renter', 'owner'])
                ->where(fn ($query) => $query->where('owner_id', $user->id)->orWhere('renter_id', $user->id))
                ->latest()
                ->take(5)
                ->get();
        }

        $view->with([
            'stats' => $stats,
            'recentBookings' => $recent,
            'isAdminDashboard' => $isAdmin,
        ]);
    }
}
