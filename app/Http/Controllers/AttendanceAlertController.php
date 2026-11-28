<?php

namespace App\Http\Controllers;

use App\Models\AttendanceAlert;

class AttendanceAlertController extends Controller
{
    public function markRead(AttendanceAlert $alert)
    {
        // Orang tua hanya boleh membaca notifikasi miliknya.
        abort_unless(
            $alert->user_id === auth()->id(),
            403
        );

        $alert->update([
            'read_at' => now(),
        ]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        AttendanceAlert::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}
