<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kabar->judul }} - Kabar Gerakan SIGAP BANSER</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=JetBrains+Mono:wght@500;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top, #2B080D 0%, #070305 70%);
            color: #FFFFFF;
            min-height: 100vh;
            line-height: 1.7;
        }
        .container { max-width: 920px; margin: 0 auto; padding: 28px 20px 60px; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;
            margin-bottom: 28px; padding-bottom: 16px; border-bottom: 1px solid rgba(201,162,74,0.2);
        }
        .back-pill {
            color: #F5C042; text-decoration: none; font-family: 'JetBrains Mono', monospace; font-size: 0.82rem;
            padding: 7px 15px; border: 1px solid rgba(201,162,74,0.35); border-radius: 999px;
            background: rgba(18,7,12,0.8);
        }
        .article-card {
            background: rgba(18, 7, 12, 0.84);
            border: 1px solid rgba(201, 162, 74, 0.25);
            border-radius: 22px;
            padding: 32px;
            box-shadow: 0 24px 70px rgba(0,0,0,0.75);
        }
        .meta-strip {
            display: flex; gap: 12px; flex-wrap: wrap; align-items: center;
            font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; color: #F5C042; margin-bottom: 14px;
        }
        .badge-kat {
            padding: 4px 12px; border-radius: 999px; background: rgba(142,27,34,0.85); color: #fff; font-weight: 700;
        }
        h1 {
            font-family: 'Archivo', sans-serif; font-size: 2rem; font-weight: 900; line-height: 1.25; margin-bottom: 22px;
        }
        .slider-box {
            position: relative; border-radius: 16px; overflow: hidden; margin-bottom: 26px;
            border: 1px solid rgba(201,162,74,0.25); background: #0a0407;
        }
        .slider-track { display: flex; transition: transform 0.55s ease; }
        .slider-item { min-width: 100%; height: 420px; }
        .slider-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .slider-nav {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(245,192,66,0.45);
            background: rgba(10,4,7,0.75); color: #fff; font-size: 1.3rem; cursor: pointer;
        }
        .slider-nav.prev { left: 12px; }
        .slider-nav.next { right: 12px; }
        .article-body {
            font-size: 1.04rem; color: #E5DBDE; line-height: 1.85; white-space: pre-line;
        }
        @media (max-width: 640px) {
            .article-card { padding: 20px; }
            h1 { font-size: 1.45rem; }
            .slider-item { height: 240px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <a href="{{ url('/#kabar-gerakan') }}" class="back-pill">&larr; Kembali ke Kabar Gerakan</a>
            <span style="font-family:'JetBrains Mono',monospace; font-size:0.78rem; color:#A39397;">
                {{ $profil->satkorcab ?? 'SATKORCAB BANSER KAB. BLITAR' }}
            </span>
        </div>

        <article class="article-card">
            <div class="meta-strip">
                <span class="badge-kat">{{ $kabar->kategori }}</span>
                <span>{{ $kabar->tanggal_kegiatan ? $kabar->tanggal_kegiatan->translatedFormat('d F Y') : $kabar->created_at?->translatedFormat('d F Y') }}</span>
                @if($kabar->lokasi)
                    <span>• {{ $kabar->lokasi }}</span>
                @endif
                @if($kabar->penulis)
                    <span>• Oleh: {{ $kabar->penulis->name }}</span>
                @endif
            </div>

            <h1>{{ $kabar->judul }}</h1>

            @php $fotos = $kabar->semuaFoto(); @endphp
            @if(count($fotos) > 0)
                <div class="slider-box">
                    <div class="slider-track" id="detailTrack">
                        @foreach($fotos as $foto)
                            <div class="slider-item">
                                <img src="{{ asset('storage/' . $foto) }}" alt="{{ $kabar->judul }}">
                            </div>
                        @endforeach
                    </div>
                    @if(count($fotos) > 1)
                        <button type="button" class="slider-nav prev" onclick="moveDetailSlide(-1)">&#8249;</button>
                        <button type="button" class="slider-nav next" onclick="moveDetailSlide(1)">&#8250;</button>
                    @endif
                </div>
            @endif

            <div class="article-body">{!! nl2br(e($kabar->isi)) !!}</div>
        </article>

        @if($beritaLain->count() > 0)
            <div style="margin-top: 34px;">
                <h3 style="font-family:'Archivo',sans-serif; font-size:1.15rem; margin-bottom:14px; color:#F5C042;">Kabar Gerakan Lainnya</h3>
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:14px;">
                    @foreach($beritaLain as $lain)
                        <a href="{{ route('kabar.publik.show', $lain->slug) }}"
                           style="display:block; text-decoration:none; background:rgba(18,7,12,0.8); border:1px solid rgba(201,162,74,0.2); border-radius:14px; padding:16px; color:#fff;">
                            <div style="font-family:'JetBrains Mono',monospace; font-size:0.72rem; color:#F5C042; margin-bottom:6px;">
                                {{ $lain->kategori }} • {{ $lain->tanggal_kegiatan ? $lain->tanggal_kegiatan->translatedFormat('d M Y') : '-' }}
                            </div>
                            <div style="font-weight:700; font-size:0.96rem; line-height:1.35;">{{ $lain->judul }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if(count($fotos) > 1)
    <script>
        let detailIdx = 0;
        const detailTotal = {{ count($fotos) }};
        function moveDetailSlide(step) {
            detailIdx = (detailIdx + step + detailTotal) % detailTotal;
            document.getElementById('detailTrack').style.transform = `translateX(-${detailIdx * 100}%)`;
        }
        setInterval(() => moveDetailSlide(1), 4500);
    </script>
    @endif
</body>
</html>
