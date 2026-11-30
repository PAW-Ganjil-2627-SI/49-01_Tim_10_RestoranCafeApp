@if ($errors->any())
  <div class="pesan-gagal" role="alert">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="kotak-form" id="area-form">
  <h3 class="judul-form">
    @if ($menuEdit)
      Ubah Menu: {{ $menuEdit['nama'] }}
    @else
      Tambah Menu Baru
    @endif
  </h3>

  <form method="post" action="{{ $menuEdit ? route('menu.update', $menuEdit['id']) : route('menu.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($menuEdit)
      @method('PUT')
    @endif
    <input type="hidden" name="id" value="{{ (int) $isiForm['id'] }}">

    <div class="baris-input">
      <div class="grup-input">
        <label for="input-nama">Nama Menu *</label>
        <input type="text" id="input-nama" name="nama" maxlength="100"
               placeholder="Contoh: Nasi Goreng Spesial"
               value="{{ old('nama', $isiForm['nama']) }}" required>
      </div>

      <div class="grup-input">
        <label for="input-kategori">Kategori *</label>
        <select id="input-kategori" name="kategori">
          @foreach ($kategoriValid as $k)
            <option value="{{ $k }}" {{ old('kategori', $isiForm['kategori']) === $k ? 'selected' : '' }}>
              {{ $k }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="grup-input">
        <label for="input-harga">Harga (Rp) *</label>
        <input type="number" id="input-harga" name="harga" min="0"
               placeholder="Contoh: 25000"
               value="{{ old('harga', $isiForm['harga']) }}" required>
      </div>
    </div>

    <div class="baris-input">
      <div class="grup-input">
        <label for="input-alergen">Indikator Alergen</label>
        <input type="text" id="input-alergen" name="alergen" maxlength="150"
               placeholder="Contoh: telur, kedelai (kosongkan jika tidak ada)"
               value="{{ old('alergen', $isiForm['alergen']) }}">
      </div>

      <div class="grup-input">
        <label for="input-halal">Status Halal *</label>
        <select id="input-halal" name="halal">
          @foreach ($halalValid as $h)
            <option value="{{ $h }}" {{ old('halal', $isiForm['halal']) === $h ? 'selected' : '' }}>
              {{ $h }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="grup-input">
        <label for="input-foto">Foto Menu (Opsional)</label>
        <input type="file" id="input-foto" name="foto" accept="image/*">
      </div>
    </div>

    <div class="baris-input">
      <div class="grup-input">
        <label for="input-deskripsi">Deskripsi Menu *</label>
        <textarea id="input-deskripsi" name="deskripsi"
                  placeholder="Tulis penjelasan singkat mengenai menu ini..."
                  required>{{ old('deskripsi', $isiForm['deskripsi']) }}</textarea>
      </div>
    </div>

    <div class="aksi-form">
      <button type="submit" class="tombol-simpan">
        {{ $menuEdit ? 'Simpan Perubahan' : '+ Tambah Menu' }}
      </button>

      @if ($menuEdit)
        <a href="{{ route('menu.index') }}" class="tombol-batal">Batal Ubah</a>
      @endif

      @if ($pesan)
        <span id="pesan-status" class="pesan-status {{ $pesan['tipe'] === 'gagal' ? 'pesan-gagal' : '' }}">
          {{ $pesan['teks'] }}
        </span>
      @endif
    </div>
  </form>
</div>
