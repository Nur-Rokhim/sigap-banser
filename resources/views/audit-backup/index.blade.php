@extends('layouts.app')

@section('title', 'Audit Trail & Backup Database - SIGAP BANSER')

@section('content')
<div class="page-container">
    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:22px;">
        <div>
            <h2 style="margin:0; font-size:1.45rem; font-weight:800; color:var(--ink);">Audit Trail &amp; Backup Database</h2>
            <p style="margin:4px 0 0; color:var(--ink-muted); font-size:0.88rem;">
                Pantau seluruh riwayat aktivitas pengguna dan unduh cadangan basis data (.sql)
            </p>
        </div>

        <form method="POST" action="{{ route('audit-backup.backup') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-gold" id="btn-backup-db">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Unduh Backup Database (.sql)</span>
            </button>
        </form>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('audit-backup.index') }}"
          style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-md); padding:14px 18px; margin-bottom:20px; display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
        <div style="flex:1; min-width:200px;">
            <label style="display:block; font-size:0.74rem; font-weight:700; text-transform:uppercase; color:var(--ink-muted); margin-bottom:4px;">Kata Kunci Aksi</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas (setujui, hapus, surat)…"
                   style="width:100%; padding:8px 12px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.88rem;">
        </div>
        <div style="min-width:180px;">
            <label style="display:block; font-size:0.74rem; font-weight:700; text-transform:uppercase; color:var(--ink-muted); margin-bottom:4px;">Pengguna</label>
            <select name="user_id" style="width:100%; padding:8px 12px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.88rem;">
                <option value="">Semua Pengguna</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ $u->role }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block; font-size:0.74rem; font-weight:700; text-transform:uppercase; color:var(--ink-muted); margin-bottom:4px;">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ request('dari') }}"
                   style="padding:8px 10px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.86rem;">
        </div>
        <div>
            <label style="display:block; font-size:0.74rem; font-weight:700; text-transform:uppercase; color:var(--ink-muted); margin-bottom:4px;">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}"
                   style="padding:8px 10px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.86rem;">
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn btn-primary" style="padding:8px 16px;">Filter</button>
            @if(request()->hasAny(['q', 'user_id', 'dari', 'sampai']))
                <a href="{{ route('audit-backup.index') }}" class="btn btn-secondary" style="padding:8px 14px;">Reset</a>
            @endif
        </div>
    </form>

    {{-- Table --}}
    <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-md); overflow:hidden; box-shadow:var(--shadow-sm);">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--surface-alt); border-bottom:1px solid var(--border); text-align:left; font-size:0.78rem; color:var(--ink-muted); text-transform:uppercase;">
                        <th style="padding:12px 16px; width:170px;">Waktu</th>
                        <th style="padding:12px 16px; width:210px;">Pengguna</th>
                        <th style="padding:12px 16px;">Aktivitas / Jejak Audit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr style="border-bottom:1px solid var(--border-light); font-size:0.88rem;">
                            <td style="padding:11px 16px; color:var(--ink-muted); white-space:nowrap;">
                                {{ $log->waktu ? \Carbon\Carbon::parse($log->waktu)->translatedFormat('d/m/Y H:i:s') : '-' }}
                            </td>
                            <td style="padding:11px 16px;">
                                <strong style="color:var(--ink);">{{ $log->user->name ?? 'Sistem' }}</strong>
                                @if($log->user?->role)
                                    <span style="display:block; font-size:0.75rem; color:var(--ink-muted);">{{ $log->user->role }}</span>
                                @endif
                            </td>
                            <td style="padding:11px 16px; color:var(--ink);">{{ $log->aksi }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="padding:36px; text-align:center; color:var(--ink-muted);">
                                Belum ada catatan aktivitas yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div style="padding:14px 18px; border-top:1px solid var(--border-light); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <span style="font-size:0.84rem; color:var(--ink-muted);">
                    Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }} log
                </span>
                <div style="display:flex; gap:6px;">
                    @if(!$logs->onFirstPage())
                        <a href="{{ $logs->previousPageUrl() }}" class="btn btn-secondary" style="padding:6px 12px; font-size:0.82rem;">‹ Sebelumnya</a>
                    @endif
                    @if($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}" class="btn btn-secondary" style="padding:6px 12px; font-size:0.82rem;">Berikutnya ›</a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
