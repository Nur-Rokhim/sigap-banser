@extends('layouts.app')

@section('title', 'Detail Anggota: ' . $anggota->nama . ' - SIGAP BANSER')

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 860px) { .detail-grid { grid-template-columns: 1fr; } }
    .profile-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
        text-align: center;
        box-shadow: var(--shadow-sm);
    }
    .profile-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 14px;
        border: 3px solid var(--gold);
        box-shadow: var(--shadow-md);
    }
    .profile-initial {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--hero1), var(--accent));
        color: #fff;
        font-family: 'Archivo', sans-serif;
        font-size: 2.6rem;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border: 3px solid var(--gold);
    }
    .info-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px 28px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .info-card-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--ink);
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--border-light);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .kv-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px 24px;
    }
    @media (max-width: 600px) { .kv-grid { grid-template-columns: 1fr; } }
    .kv-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--ink-muted);
        letter-spacing: 0.04em;
    }
    .kv-val {
        font-size: 0.94rem;
        font-weight: 600;
        color: var(--ink);
        margin-top: 2px;
    }
</style>
@endpush

@section('content')
<div class="page-container">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
        <a href="{{ route('anggota.index') }}"
           style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--ink-muted); text-decoration:none;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Anggota
        </a>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                Edit Data
            </a>
        </div>
    </div>

    <div class="detail-grid">
        {{-- Left Card: Profile Summary --}}
        <div class="profile-card">
            @if($anggota->foto)
                <img src="{{ asset('storage/' . $anggota->foto) }}" alt="Foto {{ $anggota->nama }}" class="profile-photo">
            @else
                <div class="profile-initial">{{ strtoupper(substr($anggota->nama, 0, 1)) }}</div>
            @endif

            <h3 style="margin:0 0 4px; font-size:1.2rem; font-weight:800; color:var(--ink);">{{ $anggota->nama }}</h3>
            <div style="font-size:0.85rem; color:var(--ink-muted); margin-bottom:12px;">
                NIA: <strong>{{ $anggota->nia ?: '-' }}</strong>
            </div>

            <div style="display:flex; justify-content:center; gap:6px; flex-wrap:wrap; margin-bottom:16px;">
                @php
                    $st = $anggota->status_keanggotaan ?? 'Aktif';
                    $badgeColor = $st === 'Aktif' ? 'background:rgba(14,155,74,0.12); color:var(--green);' : ($st === 'Kaderisasi' ? 'background:rgba(201,162,74,0.16); color:var(--gold);' : 'background:rgba(229,35,43,0.12); color:var(--red);');
                @endphp
                <span style="padding:4px 10px; border-radius:999px; font-size:0.76rem; font-weight:700; {{ $badgeColor }}">
                    {{ $st }}
                </span>
                @if($anggota->satsus)
                    <span class="badge badge-gray">{{ $anggota->satsus }}</span>
                @endif
            </div>

            <div style="text-align:left; border-top:1px solid var(--border-light); padding-top:14px; font-size:0.86rem;">
                <div style="margin-bottom:8px;">
                    <span style="color:var(--ink-muted);">Satuan:</span><br>
                    <strong>{{ $anggota->satuan?->nama ?? '-' }}</strong>
                </div>
                <div style="margin-bottom:8px;">
                    <span style="color:var(--ink-muted);">Jabatan:</span><br>
                    <strong>{{ $anggota->jabatan ?? '-' }}</strong>
                </div>
                <div>
                    <span style="color:var(--ink-muted);">Diklat Terakhir:</span><br>
                    <strong>{{ $anggota->diklat_terakhir ?? '-' }} {{ $anggota->tahun_diklat ? '(' . $anggota->tahun_diklat . ')' : '' }}</strong>
                </div>
            </div>

            @if($anggota->dokumen_pendukung)
                <div style="margin-top:18px; padding-top:14px; border-top:1px solid var(--border-light);">
                    <a href="{{ asset('storage/' . $anggota->dokumen_pendukung) }}" target="_blank" class="btn btn-secondary" style="width:100%; justify-content:center;">
                        Unduh / Lihat Dokumen
                    </a>
                </div>
            @endif
        </div>

        {{-- Right Column: Biodata & Riwayat Penugasan --}}
        <div>
            <div class="info-card">
                <div class="info-card-title">Biodata &amp; Kaderisasi Lengkap</div>
                <div class="kv-grid">
                    <div>
                        <div class="kv-label">NIK (KTP)</div>
                        <div class="kv-val">{{ $anggota->nik ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="kv-label">Jenis Kelamin</div>
                        <div class="kv-val">{{ ($anggota->jenis_kelamin ?? 'L') === 'P' ? 'Perempuan' : 'Laki-laki' }}</div>
                    </div>
                    <div>
                        <div class="kv-label">Tempat, Tanggal Lahir</div>
                        <div class="kv-val">
                            {{ $anggota->tempat_lahir ?? '-' }}{{ $anggota->tanggal_lahir ? ', ' . $anggota->tanggal_lahir->translatedFormat('d F Y') : '' }}
                        </div>
                    </div>
                    <div>
                        <div class="kv-label">Golongan Darah</div>
                        <div class="kv-val">{{ $anggota->golongan_darah ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="kv-label">No. HP / WhatsApp</div>
                        <div class="kv-val">{{ $anggota->no_hp ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="kv-label">Pendidikan / Pekerjaan</div>
                        <div class="kv-val">{{ $anggota->pendidikan ?? '-' }} / {{ $anggota->pekerjaan ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="kv-label">Pangkat / Kualifikasi</div>
                        <div class="kv-val">{{ $anggota->pangkat ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="kv-label">Satuan Khusus</div>
                        <div class="kv-val">{{ $anggota->satsus ?? '-' }}</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div class="kv-label">Alamat Lengkap</div>
                        <div class="kv-val">{{ $anggota->alamat ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-title">Riwayat Penugasan (Surat Tugas)</div>
                @if($anggota->penerimaTugas->count() > 0)
                    <div style="overflow-x:auto;">
                        <table class="anggota-table" style="width:100%; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid var(--border); text-align:left; font-size:0.78rem; color:var(--ink-muted);">
                                    <th style="padding:8px 10px;">Nomor Surat</th>
                                    <th style="padding:8px 10px;">Perihal</th>
                                    <th style="padding:8px 10px;">Peran</th>
                                    <th style="padding:8px 10px;">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($anggota->penerimaTugas as $pt)
                                    <tr style="border-bottom:1px solid var(--border-light); font-size:0.88rem;">
                                        <td style="padding:10px;">
                                            @if($pt->suratKeluar)
                                                <a href="{{ route('surat-keluar.show', $pt->suratKeluar->id) }}" style="color:var(--accent); font-weight:700; text-decoration:none;">
                                                    {{ $pt->suratKeluar->nomor_surat ?? 'Draf' }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="padding:10px;">{{ $pt->suratKeluar?->perihal ?? '-' }}</td>
                                        <td style="padding:10px;">{{ $pt->peran ?? 'Personel' }}</td>
                                        <td style="padding:10px; color:var(--ink-muted);">
                                            {{ $pt->suratKeluar?->tgl_surat ? \Carbon\Carbon::parse($pt->suratKeluar->tgl_surat)->format('d/m/Y') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="margin:0; font-size:0.88rem; color:var(--ink-muted);">Belum ada riwayat penugasan tercatat pada Surat Tugas.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
