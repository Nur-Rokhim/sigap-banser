@extends('layouts.app')

@section('title', 'Kabar Gerakan BANSER - Satkorcab Kab. Blitar')

@section('content')
<div class="page-container">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:22px;">
        <div>
            <h2 style="margin:0; font-size:1.45rem; font-weight:800; color:var(--ink);">Kabar Gerakan BANSER</h2>
            <p style="margin:4px 0 0; color:var(--ink-muted); font-size:0.88rem;">
                Kelola berita, informasi kegiatan Kebanseran, dan galeri foto yang tampil di Landing Page
            </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ url('/#kabar-gerakan') }}" target="_blank" class="btn btn-secondary">
                <span>Lihat di Landing Page</span>
            </a>
            <a href="{{ route('kabar-gerakan.create') }}" class="btn btn-primary" id="btn-tambah-kabar">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span>Tambah Kabar Gerakan</span>
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('kabar-gerakan.index') }}"
          style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-md); padding:14px 18px; margin-bottom:20px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, ringkasan, atau lokasi…"
               style="flex:1; min-width:220px; padding:9px 12px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.88rem;">
        <select name="kategori" onchange="this.form.submit()"
                style="padding:9px 12px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.88rem;">
            <option value="">Semua Kategori</option>
            @foreach(\App\Models\KabarGerakan::KATEGORI_OPTIONS as $kat)
                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()"
                style="padding:9px 12px; border:1px solid var(--border); border-radius:var(--radius-sm); background:var(--surface-alt); color:var(--ink); font-size:0.88rem;">
            <option value="">Semua Status</option>
            <option value="terbit" {{ request('status') === 'terbit' ? 'selected' : '' }}>Terbit</option>
            <option value="draf" {{ request('status') === 'draf' ? 'selected' : '' }}>Draf</option>
        </select>
        <button type="submit" class="btn btn-primary" style="padding:9px 16px;">Cari</button>
        @if(request()->hasAny(['q', 'kategori', 'status']))
            <a href="{{ route('kabar-gerakan.index') }}" class="btn btn-secondary" style="padding:9px 14px;">Reset</a>
        @endif
    </form>

    {{-- Grid Daftar Kabar --}}
    @if($kabarList->count() > 0)
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap:18px;">
            @foreach($kabarList as $kabar)
                @php $fotos = $kabar->semuaFoto(); @endphp
                <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-md); overflow:hidden; display:flex; flex-direction:column; box-shadow:var(--shadow-sm);">
                    <div style="position:relative; height:170px; background:var(--hero2); overflow:hidden;">
                        @if(!empty($fotos))
                            <img src="{{ asset('storage/' . $fotos[0]) }}" alt="{{ $kabar->judul }}" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.45); font-size:0.85rem;">
                                Tidak ada foto
                            </div>
                        @endif
                        <div style="position:absolute; top:10px; left:10px; display:flex; gap:6px;">
                            <span style="padding:3px 9px; border-radius:999px; font-size:0.72rem; font-weight:700; background:rgba(90,14,20,0.9); color:#F5C042;">
                                {{ $kabar->kategori }}
                            </span>
                            @if($kabar->unggulan)
                                <span style="padding:3px 9px; border-radius:999px; font-size:0.72rem; font-weight:700; background:#F5C042; color:#1A0306;">
                                    Unggulan
                                </span>
                            @endif
                        </div>
                        <span style="position:absolute; bottom:10px; right:10px; padding:3px 9px; border-radius:999px; font-size:0.72rem; font-weight:700; background:rgba(0,0,0,0.72); color:#fff;">
                            {{ count($fotos) }} Foto
                        </span>
                    </div>

                    <div style="padding:16px 18px; flex:1; display:flex; flex-direction:column;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:0.76rem; color:var(--ink-muted);">
                            <span>{{ $kabar->tanggal_kegiatan ? $kabar->tanggal_kegiatan->translatedFormat('d M Y') : '-' }}</span>
                            <span style="padding:2px 8px; border-radius:999px; font-weight:700; {{ $kabar->status === 'terbit' ? 'background:rgba(14,155,74,0.12); color:var(--green);' : 'background:rgba(107,114,128,0.15); color:var(--ink-muted);' }}">
                                {{ strtoupper($kabar->status) }}
                            </span>
                        </div>

                        <h3 style="margin:0 0 8px; font-size:1.02rem; font-weight:800; color:var(--ink); line-height:1.35;">
                            {{ $kabar->judul }}
                        </h3>

                        <p style="margin:0 0 14px; font-size:0.84rem; color:var(--ink-muted); line-height:1.5; flex:1;">
                            {{ \Illuminate\Support\Str::limit($kabar->ringkasan ?: strip_tags($kabar->isi), 110) }}
                        </p>

                        <div style="display:flex; gap:8px; padding-top:12px; border-top:1px solid var(--border-light);">
                            @if($kabar->status === 'terbit')
                                <a href="{{ route('kabar.publik.show', $kabar->slug) }}" target="_blank" class="btn btn-secondary" style="padding:6px 10px; font-size:0.8rem;">Lihat</a>
                            @endif
                            <a href="{{ route('kabar-gerakan.edit', $kabar->id) }}" class="btn btn-primary" style="padding:6px 12px; font-size:0.8rem;">Edit</a>
                            <form method="POST" action="{{ route('kabar-gerakan.destroy', $kabar->id) }}" style="margin-left:auto;"
                                  onsubmit="return confirm('Hapus kabar \"{{ addslashes($kabar->judul) }}\"?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-secondary" style="padding:6px 10px; font-size:0.8rem; color:var(--red);">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($kabarList->hasPages())
            <div style="margin-top:20px; display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:0.84rem; color:var(--ink-muted);">
                    Menampilkan {{ $kabarList->firstItem() }}–{{ $kabarList->lastItem() }} dari {{ $kabarList->total() }} kabar
                </span>
                <div style="display:flex; gap:6px;">
                    @if(!$kabarList->onFirstPage())
                        <a href="{{ $kabarList->previousPageUrl() }}" class="btn btn-secondary" style="padding:6px 12px; font-size:0.82rem;">‹ Sebelumnya</a>
                    @endif
                    @if($kabarList->hasMorePages())
                        <a href="{{ $kabarList->nextPageUrl() }}" class="btn btn-secondary" style="padding:6px 12px; font-size:0.82rem;">Berikutnya ›</a>
                    @endif
                </div>
            </div>
        @endif
    @else
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-md); padding:48px 20px; text-align:center;">
            <h3 style="margin:0 0 8px; color:var(--ink);">Belum Ada Kabar Gerakan</h3>
            <p style="margin:0 0 18px; color:var(--ink-muted); font-size:0.9rem;">
                Mulai publikasikan berita kegiatan kebanseran dan galeri foto agar tampil di Landing Page.
            </p>
            <a href="{{ route('kabar-gerakan.create') }}" class="btn btn-primary">Tambah Kabar Pertama</a>
        </div>
    @endif
</div>
@endsection
