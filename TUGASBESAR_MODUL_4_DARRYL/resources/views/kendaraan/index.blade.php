@extends('layouts.app')

@section('content')
    <h2>Armada Operasional</h2>
    <p>Data kendaraan operasional gudang.</p>

    <div class="ringkasan">
        <div class="box"><h3>Total Armada</h3><h2>{{ $total }}</h2><p>Unit kendaraan</p></div>
        <div class="box"><h3>Armada Aktif</h3><h2>{{ $aktif }}</h2><p>Siap digunakan</p></div>
        <div class="box"><h3>Sedang Servis</h3><h2>{{ $servis }}</h2><p>Dalam perawatan</p></div>
    </div>

    <h3>Data Kendaraan</h3>

    <table border="1">
        <tr>
            <th>No</th><th>Nama Kendaraan</th><th>Jenis</th><th>Nomor Seri</th><th>Status</th>
            @if (auth()->user()->isAdmin()) <th>Aksi</th> @endif
        </tr>

        @forelse ($daftar as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $k->nama_kendaraan }}</td>
                <td>{{ $k->jenis }}</td>
                <td><a>{{ $k->nomor_seri }}</a></td>
                <td>
                    <span class="status {{ $k->status === 'Aktif' ? 'status-aktif' : 'status-servis' }}">{{ $k->status }}</span>
                @if (auth()->user()->isAdmin())
                <td>
                    <div class="aksi-tombol">
                        <a href="{{ route('kendaraan.edit', $k) }}" class="btn-edit">Edit</a>
                        <form method="post" action="{{ route('kendaraan.destroy', $k) }}"
                         onsubmit="return confirm('Hapus kendaraan ini dan beserta riwayat perawatannya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                      </form>
                    </div>
                </td>
                @endif
        @empty
            <tr><td colspan="6">Belum ada data kendaraan.</td></tr>
        @endforelse
    </table>

    <br>
    <button type="button" onclick="bukaModal('modalKendaraan')">+ Tambah Kendaraan</button>

    <hr>

    <h2>Riwayat Perawatan</h2>

    @if ($dipilih)
        <table border="1">
            <tr>
                <th>Tanggal</th><th>Jenis Perawatan</th><th>Keterangan</th>
                @if (auth()->user()->isAdmin()) <th>Aksi</th> @endif
            </tr>

            @forelse ($riwayat as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $r->jenis_perawatan }}</td>
                    <td>{{ $r->keterangan }}</td>
                    @if (auth()->user()->isAdmin())
                        <td>
                            <form method="post" action="{{ route('perawatan.destroy', $r) }}" style="display:inline"
                                  onsubmit="return confirm('Hapus riwayat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="4">Belum ada riwayat perawatan.</td></tr>
            @endforelse
        </table>

        <br>
        @if (auth()->user()->isAdmin())
        <button type="button" onclick="bukaModal('modalPerawatan')">+ Tambah Perawatan</button>
        @endif
    @else
        <p>Tambahkan kendaraan terlebih dahulu untuk melihat riwayat perawatan.</p>
    @endif

    <dialog id="modalKendaraan">
        <form method="post" action="{{ route('kendaraan.store') }}" class="form-modal">
            @csrf
            <div class="judul-modal"><h3>Tambah Kendaraan</h3></div>

            <div class="baris-2">
                <div>
                    <label for="nama_kendaraan">Nama Kendaraan</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" maxlength="100" required>
                </div>
                <div>
                    <label for="jenis">Jenis Kendaraan</label>
                    <select id="jenis" name="jenis" required>
                        <option value="" disabled selected hidden>Pilih</option>
                        <option value="Truck">Truck</option>
                        <option value="Forklift">Forklift</option>
                        <option value="Pick-up">Pick-up</option>
                        <option value="Troli">Troli</option>
                    </select>
                </div>
            </div>

            <div class="baris-2">
                <div>
                    <label for="nomor_seri">Nomor Seri</label>
                    <input type="text" id="nomor_seri" name="nomor_seri" maxlength="50" required>
                </div>
                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Servis">Servis</option>
                    </select>
                </div>
            </div>

            <div class="aksi-form">
                <button type="button" class="btn-batal" onclick="tutupModal('modalKendaraan')">Batal</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </dialog>

    @if ($daftar->count() > 0 && auth()->user()->isAdmin())
    <dialog id="modalPerawatan">
        <form method="post" action="{{ route('perawatan.store') }}" class="form-modal">
            @csrf
            <div class="judul-modal"><h3>Tambah Perawatan</h3></div>

            <label for="pilih_kendaraan">Kendaraan</label>
            <select id="pilih_kendaraan" name="kendaraan_id" required>
                @foreach ($daftar as $k)
                    <option value="{{ $k->id }}" @selected($dipilih && $dipilih->id === $k->id)>
                        {{ $k->nama_kendaraan }} ({{ $k->nomor_seri }})
                    </option>
                @endforeach
            </select>

            <div class="baris-2">
                <div>
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div>
                    <label for="jenis_perawatan">Jenis Perawatan</label>
                    <select id="jenis_perawatan" name="jenis_perawatan" onchange="cekLainnya(this, 'perawatan_lainnya')" required>
                        <option value="" disabled selected hidden>Pilih</option>
                        <option value="Ganti Oli">Ganti Oli</option>
                        <option value="Pemeriksaan">Pemeriksaan</option>
                        <option value="Servis Berkala">Servis Berkala</option>
                        <option value="Perbaikan">Perbaikan</option>
                        <option value="Lainnya">Lainnya (ketik sendiri)</option>
                    </select>
                </div>
            </div>

            <input type="text" id="perawatan_lainnya" name="perawatan_lainnya" class="input-lainnya hidden" maxlength="100" placeholder="Ketik jenis perawatan">

            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="2" required></textarea>

            <div class="aksi-form">
                <button type="button" class="btn-batal" onclick="tutupModal('modalPerawatan')">Batal</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </dialog>
    @endif

    <script>
        function bukaModal(id) { document.getElementById(id).showModal(); }
        function tutupModal(id) { document.getElementById(id).close(); }

        function cekLainnya(select, idInput) {
            var input = document.getElementById(idInput);
            var tampil = select.value === 'Lainnya';
            input.classList.toggle('hidden', !tampil);
            input.required = tampil;
            if (!tampil) input.value = '';
        }

        document.querySelectorAll('dialog').forEach(function (d) {
            d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
            d.addEventListener('close', function () {
                d.querySelector('form').reset();
                d.querySelectorAll('.input-lainnya').forEach(function (el) {
                    el.classList.add('hidden');
                    el.required = false;
                });
            });
        });
    </script>
@endsection