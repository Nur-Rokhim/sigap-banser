@php
    $isEdit = isset($kabar);
@endphp

<div style="display:grid; grid-template-columns: repeat(2, 1fr); gap:16px 20px;">
    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="judul" class="form-label">Judul Kabar / Berita Kegiatan <span class="required">*</span></label>
        <input type="text" name="judul" id="judul"
               class="form-control {{ $errors->has('judul') ? 'is-invalid' : '' }}"
               value="{{ old('judul', $kabar->judul ?? '') }}"
               placeholder="Contoh: Satkorcab Banser Blitar Gelar Apel Siaga Pengamanan Harlah NU"
               required>
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="kategori" class="form-label">Kategori <span class="required">*</span></label>
        <select name="kategori" id="kategori" class="form-control" required>
            @foreach(\App\Models\KabarGerakan::KATEGORI_OPTIONS as $kat)
                <option value="{{ $kat }}" {{ old('kategori', $kabar->kategori ?? 'Kegiatan') === $kat ? 'selected' : '' }}>
                    {{ $kat }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="tanggal_kegiatan" class="form-label">Tanggal Kegiatan</label>
        <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan"
               class="form-control"
               value="{{ old('tanggal_kegiatan', isset($kabar->tanggal_kegiatan) ? $kabar->tanggal_kegiatan->format('Y-m-d') : date('Y-m-d')) }}">
    </div>

    <div class="form-group">
        <label for="lokasi" class="form-label">Lokasi Kegiatan</label>
        <input type="text" name="lokasi" id="lokasi"
               class="form-control"
               value="{{ old('lokasi', $kabar->lokasi ?? '') }}"
               placeholder="Contoh: Alun-alun Kanigoro, Kab. Blitar">
    </div>

    <div class="form-group">
        <label for="status" class="form-label">Status Publikasi <span class="required">*</span></label>
        <select name="status" id="status" class="form-control" required>
            <option value="terbit" {{ old('status', $kabar->status ?? 'terbit') === 'terbit' ? 'selected' : '' }}>Terbit (Tampil di Landing Page)</option>
            <option value="draf" {{ old('status', $kabar->status ?? 'terbit') === 'draf' ? 'selected' : '' }}>Draf (Simpan Internal)</option>
        </select>
    </div>

    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="ringkasan" class="form-label">Ringkasan Singkat <span style="font-weight:400; color:var(--ink-muted);">(Opsional — otomatis diambil dari isi jika kosong)</span></label>
        <textarea name="ringkasan" id="ringkasan" rows="2" class="form-control"
                  placeholder="Ringkasan singkat berita yang muncul di kartu Landing Page...">{{ old('ringkasan', $kabar->ringkasan ?? '') }}</textarea>
    </div>

    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="isi" class="form-label">Isi Berita / Laporan Kegiatan <span class="required">*</span></label>
        <textarea name="isi" id="isi" rows="7"
                  class="form-control {{ $errors->has('isi') ? 'is-invalid' : '' }}"
                  placeholder="Tuliskan kronologi, informasi penting, dan dokumentasi kegiatan Banser di sini..."
                  required>{{ old('isi', $kabar->isi ?? '') }}</textarea>
        @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="foto_utama" class="form-label">Foto Utama / Sampul (JPG/PNG/WEBP, maks. 4 MB)</label>
        @if($isEdit && !empty($kabar->foto_utama))
            <div style="margin-bottom: 8px;">
                <img src="{{ asset('storage/' . $kabar->foto_utama) }}" alt="Foto Utama"
                     style="width:140px; height:90px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
            </div>
        @endif
        <input type="file" name="foto_utama" id="foto_utama" accept="image/*"
               class="form-control {{ $errors->has('foto_utama') ? 'is-invalid' : '' }}">
        @error('foto_utama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="galeri_foto" class="form-label">Galeri Foto Kegiatan Bergulir (Bisa pilih banyak foto)</label>
        <input type="file" name="galeri_foto[]" id="galeri_foto" accept="image/*" multiple
               class="form-control {{ $errors->has('galeri_foto.*') ? 'is-invalid' : '' }}">
        <div class="form-hint" style="margin-top:4px;">Pilih lebih dari 1 foto untuk ditampilkan bergulir di Landing Page. Maks. 4 MB per foto.</div>
        @error('galeri_foto.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if($isEdit && is_array($kabar->galeri_foto) && count($kabar->galeri_foto) > 0)
        <div class="form-group" style="grid-column: 1 / -1;">
            <label class="form-label">Galeri Foto Tersimpan (Centang untuk menghapus)</label>
            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:6px;">
                @foreach($kabar->galeri_foto as $gFoto)
                    <label style="display:flex; flex-direction:column; align-items:center; gap:6px; padding:8px; border:1px solid var(--border); border-radius:8px; background:var(--surface-alt); cursor:pointer;">
                        <img src="{{ asset('storage/' . $gFoto) }}" alt="Galeri" style="width:110px; height:76px; object-fit:cover; border-radius:6px;">
                        <span style="font-size:0.76rem; color:var(--red); font-weight:600;">
                            <input type="checkbox" name="hapus_galeri[]" value="{{ $gFoto }}"> Hapus
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div class="form-group" style="grid-column: 1 / -1;">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-size:0.9rem; font-weight:600; color:var(--ink);">
            <input type="checkbox" name="unggulan" value="1" {{ old('unggulan', $kabar->unggulan ?? false) ? 'checked' : '' }}>
            <span>Jadikan Kabar Unggulan (Tampil paling atas di Landing Page)</span>
        </label>
    </div>
</div>
