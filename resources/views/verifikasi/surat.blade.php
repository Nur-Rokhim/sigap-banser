<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keaslian Dokumen - SIGAP BANSER</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=JetBrains+Mono:wght@500;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top, #2B080D 0%, #070305 70%);
            color: #FFFFFF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .verify-card {
            width: 100%;
            max-width: 620px;
            background: rgba(18, 7, 12, 0.88);
            border: 1px solid rgba(201, 162, 74, 0.32);
            border-radius: 22px;
            padding: 32px 28px;
            box-shadow: 0 28px 70px rgba(0,0,0,0.8);
            position: relative;
            overflow: hidden;
        }
        .verify-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #E5232B, #F5C042, #10B981);
        }
        .brand-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .brand-row img { height: 42px; width: auto; }
        .status-banner {
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }
        .status-valid {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #A7F3D0;
        }
        .status-invalid {
            background: rgba(229, 35, 43, 0.14);
            border: 1px solid rgba(229, 35, 43, 0.45);
            color: #FCA5A5;
        }
        .meta-list {
            display: grid;
            gap: 12px;
            background: rgba(10, 4, 7, 0.72);
            border: 1px solid rgba(201, 162, 74, 0.18);
            border-radius: 14px;
            padding: 18px;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 0.92rem;
        }
        .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
        .meta-key {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.76rem;
            color: #A39397;
            text-transform: uppercase;
            flex-shrink: 0;
        }
        .meta-val {
            text-align: right;
            font-weight: 600;
            color: #FFFFFF;
        }
        .footer-bar {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.8rem;
            color: #A39397;
        }
        .btn-back {
            color: #F5C042;
            text-decoration: none;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            padding: 7px 14px;
            border: 1px solid rgba(201, 162, 74, 0.35);
            border-radius: 999px;
        }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="brand-row">
            <img src="{{ asset('images/banser-logo.png') }}" alt="Logo BANSER">
            <div>
                <div style="font-family:'Archivo',sans-serif; font-weight:900; font-size:1.15rem; letter-spacing:0.03em;">
                    SIGAP BANSER
                </div>
                <div style="font-family:'JetBrains Mono',monospace; font-size:0.72rem; color:#F5C042;">
                    {{ $profil->satkorcab ?? 'SATKORCAB BANSER KABUPATEN BLITAR' }}
                </div>
            </div>
        </div>

        @if($surat)
            <div class="status-banner status-valid">
                <svg width="34" height="34" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <div>
                    <div style="font-weight:800; font-size:1.05rem;">DOKUMEN SAH &amp; TERVERIFIKASI</div>
                    <div style="font-size:0.83rem; opacity:0.9;">Terdaftar resmi di sistem administrasi persuratan Satkorcab BANSER Kab. Blitar.</div>
                </div>
            </div>

            <div class="meta-list">
                <div class="meta-row">
                    <span class="meta-key">Nomor Surat</span>
                    <span class="meta-val" style="color:#F5C042; font-family:'JetBrains Mono',monospace;">{{ $surat->nomor_surat }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Jenis Dokumen</span>
                    <span class="meta-val">{{ $surat->jenis->nama ?? '-' }} ({{ $surat->jenis->kode ?? '-' }})</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Perihal / Tentang</span>
                    <span class="meta-val">{{ $surat->detailSk->tentang ?? $surat->perihal }}</span>
                </div>
                @if($surat->tujuan)
                <div class="meta-row">
                    <span class="meta-key">Tujuan</span>
                    <span class="meta-val">{{ $surat->tujuan }}</span>
                </div>
                @endif
                <div class="meta-row">
                    <span class="meta-key">Tanggal Surat</span>
                    <span class="meta-val">{{ $surat->tgl_surat ? \Carbon\Carbon::parse($surat->tgl_surat)->translatedFormat('d F Y') : '-' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Status</span>
                    <span class="meta-val" style="color:#10B981;">{{ strtoupper($surat->status) }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Kode Verifikasi</span>
                    <span class="meta-val" style="font-family:'JetBrains Mono',monospace;">{{ $surat->kode_verifikasi }}</span>
                </div>
                @if($surat->disetujui_pada)
                <div class="meta-row">
                    <span class="meta-key">Disahkan Pada</span>
                    <span class="meta-val">{{ \Carbon\Carbon::parse($surat->disetujui_pada)->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
                @endif
            </div>
        @else
            <div class="status-banner status-invalid">
                <svg width="34" height="34" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <div style="font-weight:800; font-size:1.05rem;">DOKUMEN TIDAK DITEMUKAN</div>
                    <div style="font-size:0.83rem; opacity:0.9;">Kode verifikasi <code style="font-family:'JetBrains Mono',monospace;">{{ $kode }}</code> tidak terdaftar atau dokumen belum disahkan.</div>
                </div>
            </div>
        @endif

        <div class="footer-bar">
            <span>Kode Wilayah: {{ $profil->kode_wilayah ?? 'XII-11' }}</span>
            <a href="{{ url('/') }}" class="btn-back">Beranda SIGAP BANSER</a>
        </div>
    </div>
</body>
</html>
