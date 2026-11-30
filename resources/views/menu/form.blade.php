@if ($errors->any())
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0 ps-3">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card border-light shadow-sm p-4 mb-4" id="area-form">
  <h5 class="card-title mb-3">
    @if ($menuEdit)
      Ubah Menu: {{ $menuEdit['nama'] }}
    @else
      Tambah Menu Baru
    @endif
  </h5>

  <form method="post" action="{{ $menuEdit ? route('menu.update', $menuEdit['id']) : route('menu.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($menuEdit)
      @method('PUT')
    @endif
    <input type="hidden" name="id" value="{{ (int) $isiForm['id'] }}">

    <div class="row g-3">
      <div class="col-12 col-md-4">
        <label for="input-nama" class="form-label-custom">Nama Menu *</label>
        <input type="text" id="input-nama" name="nama" maxlength="100" class="form-control-custom"
               placeholder="Contoh: Nasi Goreng Spesial"
               value="{{ old('nama', $isiForm['nama']) }}" required>
      </div>

      <div class="col-12 col-md-4">
        <label for="input-kategori" class="form-label-custom">Kategori *</label>
        <select id="input-kategori" name="kategori" class="form-select">
          @foreach ($kategoriValid as $k)
            <option value="{{ $k }}" {{ old('kategori', $isiForm['kategori']) === $k ? 'selected' : '' }}>
              {{ $k }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-md-4">
        <label for="input-harga" class="form-label-custom">Harga (Rp) *</label>
        <input type="number" id="input-harga" name="harga" min="0" class="form-control-custom"
               placeholder="Contoh: 25000"
               value="{{ old('harga', $isiForm['harga']) }}" required>
      </div>

      <div class="col-12 col-md-4">
        <label for="input-alergen" class="form-label-custom">Indikator Alergen</label>
        <input type="text" id="input-alergen" name="alergen" maxlength="150" class="form-control-custom"
               placeholder="Contoh: telur, kedelai"
               value="{{ old('alergen', $isiForm['alergen']) }}">
      </div>

      <div class="col-12 col-md-4">
        <label for="input-halal" class="form-label-custom">Status Halal *</label>
        <select id="input-halal" name="halal" class="form-select">
          @foreach ($halalValid as $h)
            <option value="{{ $h }}" {{ old('halal', $isiForm['halal']) === $h ? 'selected' : '' }}>
              {{ $h }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-md-4">
        <label for="input-foto" class="form-label-custom">Foto Menu (Opsional)</label>
        <input type="file" id="input-foto" name="foto" accept="image/*" class="form-control">
      </div>

      <div class="col-12">
        <label for="input-deskripsi" class="form-label-custom">Deskripsi Menu *</label>
        <textarea id="input-deskripsi" name="deskripsi" rows="2" class="form-control-custom"
                  placeholder="Tulis penjelasan singkat mengenai menu ini..."
                  required>{{ old('deskripsi', $isiForm['deskripsi']) }}</textarea>
      </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-3 justify-content-end">
      @if ($menuEdit)
        <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Batal Ubah</a>
      @endif
      <button type="submit" class="btn-custom btn-custom-primary">
        {{ $menuEdit ? 'Simpan Perubahan' : '+ Tambah Menu' }}
      </button>
    </div>
  </form>
</div>
