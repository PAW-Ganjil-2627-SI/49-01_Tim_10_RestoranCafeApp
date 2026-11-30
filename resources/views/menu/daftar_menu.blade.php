@foreach ($grupMenu as $namaKategori => $daftar)
  <div class="table-card-custom mb-4">
    <div class="table-header-control">
      <h5 class="mb-0 fw-semibold">{{ $namaKategori }}</h5>
      <span class="text-muted small">{{ count($daftar) }} item</span>
    </div>

    @if (empty($daftar))
      <div class="p-4 text-center text-muted">
        Belum ada menu {{ strtolower($namaKategori) }}.
      </div>
    @else
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>Menu</th>
              <th>Deskripsi</th>
              <th>Alergen</th>
              <th>Status</th>
              <th>Harga</th>
              @if (auth()->user()->isAdmin())
                <th class="text-center">Aksi</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @foreach ($daftar as $item)
              @php
                $sumberFoto = ! empty($item['foto'])
                    ? asset('uploads/'.basename($item['foto']))
                    : $fotoDefault($item['nama'], $item['kategori']);

                $kelasHalal = $item['halal'] === 'Halal' ? 'badge-table success' : 'badge-table danger';

                $teksAlergen = $item['alergen'] === 'Tanpa alergen utama'
                    ? 'Tanpa alergen utama'
                    : $item['alergen'];
              @endphp
              <tr>
                <td>
                  <div class="table-user-cell">
                    <img src="{{ $sumberFoto }}" alt="{{ $item['nama'] }}" class="table-user-avatar">
                    <div>
                      <div class="table-user-name">{{ $item['nama'] }}</div>
                      <div class="table-user-sub">{{ $item['kategori'] }}</div>
                    </div>
                  </div>
                </td>
                <td>{{ $item['deskripsi'] }}</td>
                <td>{{ $teksAlergen }}</td>
                <td><span class="{{ $kelasHalal }}">{{ $item['halal'] }}</span></td>
                <td class="table-amount">Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
                @if (auth()->user()->isAdmin())
                  <td>
                    <div class="d-flex justify-content-center gap-1">
                      <a class="table-btn-action tombol-ubah" href="{{ route('menu.edit', $item['id']) }}#area-form" title="Ubah">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form method="post" action="{{ route('menu.destroy', $item['id']) }}"
                            onsubmit="return confirm('Yakin hapus menu ini?');">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ (int) $item['id'] }}">
                        <button class="table-btn-action delete border-0 bg-transparent" type="submit" title="Hapus">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                @endif
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endforeach
