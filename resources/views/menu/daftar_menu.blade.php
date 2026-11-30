<main>
  @foreach ($grupMenu as $namaKategori => $daftar)
    <section>
      <h2>{{ $namaKategori }}</h2>

      @if (empty($daftar))
        <p class="kosong">Belum ada menu {{ strtolower($namaKategori) }}.</p>
      @endif

      @foreach ($daftar as $item)
        @php
          $sumberFoto = ! empty($item['foto'])
              ? asset('uploads/'.basename($item['foto']))
              : $fotoDefault($item['nama'], $item['kategori']);

          $kelasHalal = $item['halal'] === 'Halal' ? 'badge-halal' : 'badge-nonhalal';

          $teksAlergen = $item['alergen'] === 'Tanpa alergen utama'
              ? 'Tanpa alergen utama'
              : 'Alergen: '.$item['alergen'];
        @endphp
        <article>
          <img class="foto-menu" src="{{ $sumberFoto }}" alt="{{ $item['nama'] }}">

          <div class="detail-menu">
            <div class="baris-menu">
              <div class="kiri-menu">
                <h3 class="nama-menu">{{ $item['nama'] }}</h3>
                <span class="{{ $kelasHalal }}">{{ $item['halal'] }}</span>
              </div>
              <span class="harga">Rp{{ number_format($item['harga'], 0, ',', '.') }}</span>
            </div>

            <p class="deskripsi">{{ $item['deskripsi'] }}</p>

            <div class="baris-bawah">
              <small>{{ $teksAlergen }}</small>

              @if (auth()->user()->isAdmin())
                <div class="grup-tombol">
                  <a class="tombol-ubah" href="{{ route('menu.edit', $item['id']) }}#area-form">Ubah</a>

                  <form method="post" action="{{ route('menu.destroy', $item['id']) }}"
                        onsubmit="return confirm('Yakin hapus menu ini?');">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ (int) $item['id'] }}">
                    <button class="tombol-hapus" type="submit">Hapus</button>
                  </form>
                </div>
              @endif
            </div>
          </div>
        </article>
      @endforeach
    </section>
  @endforeach
</main>
