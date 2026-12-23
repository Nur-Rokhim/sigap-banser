@extends('layouts.app')

@section('title', 'Edit Kabar Gerakan - SIGAP BANSER')

@push('styles')
<style>
    .form-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:28px 32px; max-width:920px; margin:0 auto; box-shadow:var(--shadow-md); }
    .form-label { display:block; font-size:0.8rem; font-weight:700; color:var(--ink-muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px; }
    .form-label .required { color:var(--red); }
    .form-control { width:100%; padding:9px 12px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.92rem; font-family:inherit; }
    .invalid-feedback { color:var(--red); font-size:0.78rem; margin-top:4px; }
    .form-hint { font-size:0.78rem; color:var(--ink-muted); }
</style>
@endpush

@section('content')
<div class="page-container">
    <a href="{{ route('kabar-gerakan.index') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--ink-muted); text-decoration:none; margin-bottom:18px;">
        &larr; Kembali ke Kabar Gerakan
    </a>

    <div class="form-card">
        <h3 style="margin:0 0 20px; padding-bottom:12px; border-bottom:2px solid var(--border); font-size:1.1rem; font-weight:800;">
            Edit Kabar: {{ $kabar->judul }}
        </h3>

        <form method="POST" action="{{ route('kabar-gerakan.update', $kabar->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('kabar-gerakan._form')

            <div style="display:flex; gap:12px; margin-top:24px; padding-top:18px; border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Perbarui Kabar Gerakan</button>
                <a href="{{ route('kabar-gerakan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
