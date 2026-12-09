@php
    $isEdit = isset($anggota);
@endphp

<div class="form-grid-2">
    {{-- A. Identitas & Biodata --}}
    <div class="form-section-subtitle" style="grid-column: 1 / -1;">
        A. Identitas &amp; Biodata Pribadi
    </div>

    <div class="form-group">
        <label for="nama" class="form-label">Nama Lengkap <span class="required">*</span></label>
        <input type="text" name="nama" id="nama"
               class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
               value="{{ old('nama', $anggota->nama ?? '') }}"
               placeholder="Nama lengkap anggota" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="nia" class="form-label">Nomor Induk Anggota (NIA)</label>
        <input type="text" name="nia" id="nia"
               class="form-control {{ $errors->has('nia') ? 'is-invalid' : '' }}"
               value="{{ old('nia', $anggota->nia ?? '') }}"
               placeholder="Contoh: 3505010001">
        @error('nia') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="nik" class="form-label">NIK (KTP)</label>
        <input type="text" name="nik" id="nik" maxlength="20"
               class="form-control {{ $errors->has('nik') ? 'is-invalid' : '' }}"
               value="{{ old('nik', $anggota->nik ?? '') }}"
               placeholder="16 digit NIK">
        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
            <option value="L" {{ old('jenis_kelamin', $anggota->jenis_kelamin ?? 'L') === 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $anggota->jenis_kelamin ?? 'L') === 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="form-group">
        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" id="tempat_lahir"
               class="form-control {{ $errors->has('tempat_lahir') ? 'is-invalid' : '' }}"
               value="{{ old('tempat_lahir', $anggota->tempat_lahir ?? '') }}"
               placeholder="Contoh: Blitar">
        @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
               class="form-control {{ $errors->has('tanggal_lahir') ? 'is-invalid' : '' }}"
               value="{{ old('tanggal_lahir', isset($anggota->tanggal_lahir) ? $anggota->tanggal_lahir->format('Y-m-d') : '') }}">
        @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="golongan_darah" class="form-label">Golongan Darah</label>
        <select name="golongan_darah" id="golongan_darah" class="form-control">
            <option value="">-- Pilih Gol. Darah --</option>
            @foreach(\App\Models\Anggota::GOLONGAN_DARAH_OPTIONS as $gd)
                <option value="{{ $gd }}" {{ old('golongan_darah', $anggota->golongan_darah ?? '') === $gd ? 'selected' : '' }}>{{ $gd }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
        <input type="text" name="no_hp" id="no_hp"
               class="form-control {{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
               value="{{ old('no_hp', $anggota->no_hp ?? '') }}"
               placeholder="Contoh: 081234567890">
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
        <input type="text" name="pendidikan" id="pendidikan"
               class="form-control"
               value="{{ old('pendidikan', $anggota->pendidikan ?? '') }}"
               placeholder="Contoh: SMA/SMK, S1, Ponpes">
    </div>

    <div class="form-group">
        <label for="pekerjaan" class="form-label">Pekerjaan</label>
        <input type="text" name="pekerjaan" id="pekerjaan"
               class="form-control"
               value="{{ old('pekerjaan', $anggota->pekerjaan ?? '') }}"
               placeholder="Contoh: Wiraswasta, Guru, Petani">
    </div>

    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="alamat" class="form-label">Alamat Lengkap</label>
        <textarea name="alamat" id="alamat" rows="2"
                  class="form-control {{ $errors->has('alamat') ? 'is-invalid' : '' }}"
                  placeholder="Alamat domisili lengkap (RT/RW, Desa, Kecamatan)">{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- B. Keorganisasian & Diklat --}}
    <div class="form-section-subtitle" style="grid-column: 1 / -1; margin-top: 8px;">
        B. Keorganisasian, Satuan &amp; Kaderisasi
    </div>

    <div class="form-group">
        <label for="satuan_id" class="form-label">Satuan Wilayah</label>
        <select name="satuan_id" id="satuan_id" class="form-control {{ $errors->has('satuan_id') ? 'is-invalid' : '' }}">
            <option value="">-- Pilih Satuan (opsional) --</option>
            @foreach($satuanList as $sat)
                <option value="{{ $sat->id }}" {{ old('satuan_id', $anggota->satuan_id ?? '') == $sat->id ? 'selected' : '' }}>
                    {{ $sat->nama }} ({{ $sat->tingkat }})
                </option>
            @endforeach
        </select>
        @error('satuan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="jabatan" class="form-label">Jabatan / Fungsi</label>
        <input type="text" name="jabatan" id="jabatan"
               class="form-control"
               value="{{ old('jabatan', $anggota->jabatan ?? '') }}"
               placeholder="Contoh: Anggota, Danru, Ka. Satsus, Staf Biro">
    </div>

    <div class="form-group">
        <label for="satsus" class="form-label">Satuan Khusus (Satsus)</label>
        <select name="satsus" id="satsus" class="form-control">
            <option value="">-- Pilih Satsus --</option>
            @foreach(\App\Models\Anggota::SATSUS_OPTIONS as $s)
                <option value="{{ $s }}" {{ old('satsus', $anggota->satsus ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="status_keanggotaan" class="form-label">Status Keanggotaan</label>
        <select name="status_keanggotaan" id="status_keanggotaan" class="form-control">
            @foreach(\App\Models\Anggota::STATUS_OPTIONS as $st)
                <option value="{{ $st }}" {{ old('status_keanggotaan', $anggota->status_keanggotaan ?? 'Aktif') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="diklat_terakhir" class="form-label">Diklat Terakhir</label>
        <select name="diklat_terakhir" id="diklat_terakhir" class="form-control">
            <option value="">-- Pilih Jenjang Diklat --</option>
            @foreach(\App\Models\Anggota::DIKLAT_OPTIONS as $dk)
                <option value="{{ $dk }}" {{ old('diklat_terakhir', $anggota->diklat_terakhir ?? '') === $dk ? 'selected' : '' }}>{{ $dk }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="tahun_diklat" class="form-label">Tahun Diklat</label>
        <input type="text" name="tahun_diklat" id="tahun_diklat" maxlength="10"
               class="form-control"
               value="{{ old('tahun_diklat', $anggota->tahun_diklat ?? '') }}"
               placeholder="Contoh: 2024">
    </div>

    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="pangkat" class="form-label">Pangkat / Kualifikasi</label>
        <input type="text" name="pangkat" id="pangkat"
               class="form-control"
               value="{{ old('pangkat', $anggota->pangkat ?? '') }}"
               placeholder="Contoh: Banser Pratama, Banser Madya, Banser Utama">
    </div>

    {{-- C. Foto & Dokumen --}}
    <div class="form-section-subtitle" style="grid-column: 1 / -1; margin-top: 8px;">
        C. Foto Profil &amp; Dokumen Pendukung
    </div>

    <div class="form-group">
        <label for="foto" class="form-label">Foto Anggota (JPG/PNG, maks. 2 MB)</label>
        @if($isEdit && !empty($anggota->foto))
            <div style="margin-bottom: 8px; display:flex; align-items:center; gap:10px;">
                <img src="{{ asset('storage/' . $anggota->foto) }}" alt="Foto {{ $anggota->nama }}"
                     style="width:52px; height:52px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                <span class="form-hint" style="margin:0;">Foto saat ini terpasang. Unggah baru untuk mengganti.</span>
            </div>
        @endif
        <input type="file" name="foto" id="foto" accept="image/*"
               class="form-control {{ $errors->has('foto') ? 'is-invalid' : '' }}">
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="dokumen_pendukung" class="form-label">Dokumen Pendukung (Sertifikat Diklat / KTP, PDF/JPG/PNG maks. 5 MB)</label>
        @if($isEdit && !empty($anggota->dokumen_pendukung))
            <div style="margin-bottom: 8px;">
                <a href="{{ asset('storage/' . $anggota->dokumen_pendukung) }}" target="_blank"
                   class="btn btn-secondary" style="padding:4px 10px; font-size:0.78rem;">
                    Lihat Dokumen Saat Ini
                </a>
            </div>
        @endif
        <input type="file" name="dokumen_pendukung" id="dokumen_pendukung" accept=".pdf,image/*"
               class="form-control {{ $errors->has('dokumen_pendukung') ? 'is-invalid' : '' }}">
        @error('dokumen_pendukung') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
