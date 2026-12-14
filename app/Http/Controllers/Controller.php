<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * Periksa apakah pengguna saat ini berperan sebagai admin_satkoryon.
     */
    protected function isSatkoryonAdmin(): bool
    {
        return strtolower(Auth::user()->role ?? '') === 'admin_satkoryon';
    }

    /**
     * Batasi query agar admin_satkoryon hanya melihat data milik satuannya.
     */
    protected function scopeQueryBySatuan(Builder $query, string $userColumn = 'dibuat_oleh'): Builder
    {
        if (!$this->isSatkoryonAdmin()) {
            return $query;
        }

        $user = Auth::user();
        if (!empty($user->satuan_id)) {
            $satuanUserIds = User::where('satuan_id', $user->satuan_id)->pluck('id');
            return $query->whereIn($userColumn, $satuanUserIds);
        }

        return $query->where($userColumn, $user->id);
    }

    /**
     * Pastikan admin_satkoryon hanya dapat mengakses/mengubah data milik satuannya.
     */
    protected function authorizeSatuanAccess(?int $ownerUserId): void
    {
        if (!$this->isSatkoryonAdmin()) {
            return;
        }

        $user = Auth::user();
        if ((int) $ownerUserId === (int) $user->id) {
            return;
        }

        if (!empty($user->satuan_id) && $ownerUserId) {
            $ownerSatuanId = User::whereKey($ownerUserId)->value('satuan_id');
            if ((int) $ownerSatuanId === (int) $user->satuan_id) {
                return;
            }
        }

        abort(403, 'Akses ditolak. Data ini bukan milik satuan Anda.');
    }
}
