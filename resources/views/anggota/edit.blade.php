@extends('layouts.app')

@section('title', 'Edit Anggota: ' . $anggota->nama . ' - SIGAP BANSER')

@push('styles')
<style>
    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        padding: 32px 36px;
        max-width: 920px;
        margin: 0 auto;
    }
    @media (max-width: 640px) { .form-card { padding: 20px 16px; } }
    .form-section-title {
        font-size: 1.05rem; font-weight: 800; color: var(--ink);
        margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--border);
        display: flex; align-items: center; gap: 8px;
    }
    .form-section-subtitle {
        font-size: 0.85rem; font-weight: 800; color: var(--accent);
        text-transform: uppercase; letter-spacing: 0.05em;
        padding-bottom: 6px; border-bottom: 1px dashed var(--border);
        margin-bottom: 4px;
    }
    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px 20px;
    }
    @media (max-width: 720px) { .form-grid-2 { grid-template-columns: 1fr; } }
    .form-group { margin-bottom: 4px; }
    .form-label {
        display: block; font-size: 0.8rem; font-weight: 700;
        color: var(--ink-muted); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px;
    }
    .form-label .required { color: var(--red); margin-left: 2px; }
    .form-control {
        width: 100%; padding: 9px 12px; border-radius: var(--radius-sm);
        border: 1px solid var(--border); background: var(--surface-alt);
        color: var(--ink); font-size: 0.9rem; font-family: inherit;
    }
    .form-control:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(142,27,34,0.12); }
    .form-control.is-invalid { border-color: var(--red); }
    .invalid-feedback { color: var(--red); font-size: 0.78rem; margin-top: 4px; }
    .form-hint { font-size: 0.78rem; color: var(--ink-muted); }
    .form-actions {
        display: flex; align-items: center; gap: 12px;
        margin-top: 26px; padding-top: 18px; border-top: 1px solid var(--border); flex-wrap: wrap;
    }
</style>
@endpush

@section('content')
<div class="page-container">
    <a href="{{ route('anggota.index') }}"
       style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--ink-muted); text-decoration:none; margin-bottom:18px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Anggota
    </a>

    <div class="form-card">
        <div class="form-section-title">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Edit Data: {{ $anggota->nama }}
        </div>

        <form method="POST" action="{{ route('anggota.update', $anggota->id) }}" enctype="multipart/form-data" id="form-edit-anggota">
            @csrf
            @method('PUT')

            @include('anggota._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="btn-update-anggota">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Perbarui Data Anggota
                </button>
                <a href="{{ route('anggota.show', $anggota->id) }}" class="btn btn-secondary">Lihat Detail</a>
                <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
