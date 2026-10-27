<?php
require 'connect.php';

if (!function_exists('e')) {
    function e($teks) {
        return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
    }
}

$total  = $conn->query("SELECT COUNT(*) AS n FROM kendaraan")->fetch_assoc()['n'];
$aktif  = $conn->query("SELECT COUNT(*) AS n FROM kendaraan WHERE status='Aktif'")->fetch_assoc()['n'];
$servis = $conn->query("SELECT COUNT(*) AS n FROM kendaraan WHERE status='Servis'")->fetch_assoc()['n'];

$daftar = $conn->query("SELECT * FROM kendaraan ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$seri_dipilih = $_GET['seri'] ?? '';
$dipilih = $daftar[0] ?? null;
foreach ($daftar as $k) {
    if ($k['nomor_seri'] === $seri_dipilih) {
        $dipilih = $k;
        break;
    }
}

$riwayat = [];
if ($dipilih) {
    $stmt = $conn->prepare("SELECT tanggal, jenis_perawatan, keterangan FROM perawatan WHERE nomor_seri = ? ORDER BY tanggal DESC, id DESC");
    $stmt->bind_param("s", $dipilih['nomor_seri']);
    $stmt->execute();
    $riwayat = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Armada Operasional</title>
    <link rel="stylesheet" href="proyekpaw.css">
</head>

<body>

    <header>
        <h1>Sistem Informasi Inventaris Gudang</h1>
        <nav>
            <a href="proyekpaw.php">Dashboard</a>
        </nav>
    </header>

    <main>

        <h2>Armada Operasional</h2>
        <p>Data kendaraan operasional gudang.</p>

        <div class="ringkasan">
            <div class="box">
                <h3>Total Armada</h3>
                <h2><?= $total ?></h2>
                <p>Unit kendaraan</p>
            </div>

            <div class="box">
                <h3>Armada Aktif</h3>
                <h2><?= $aktif ?></h2>
                <p>Siap digunakan</p>
            </div>

            <div class="box">
                <h3>Sedang Servis</h3>
                <h2><?= $servis ?></h2>
                <p>Dalam perawatan</p>
            </div>
        </div>

        <h3>Data Kendaraan</h3>

        <table border="1">
            <tr>
                <th>No</th>
                <th>Nama Kendaraan</th>
                <th>Jenis</th>
                <th>Nomor Seri</th>
                <th>Status</th>
            </tr>

            <?php if (count($daftar) === 0): ?>
                <tr><td colspan="5">Belum ada data kendaraan.</td></tr>
            <?php endif; ?>

            <?php $no = 1; foreach ($daftar as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($k['nama_kendaraan']) ?></td>
                    <td><?= e($k['jenis']) ?></td>
                    <td><?= urlencode($k['nomor_seri']) ?></td>

                    <td>
                        <span class="status <?= $k['status'] === 'Aktif' ? 'status-aktif' : 'status-servis' ?>">
                            <?= e($k['status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <button type="button" onclick="bukaModal('modalKendaraan')">+ Tambah Kendaraan</button>

        <hr>

        <h2>Riwayat Perawatan</h2>

        <?php if ($dipilih): ?>
            <p>Kendaraan: <strong><?= e($dipilih['nama_kendaraan']) ?></strong></p>
            <p>Nomor Seri: <strong><?= e($dipilih['nomor_seri']) ?></strong></p>

            <table border="1">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis Perawatan</th>
                    <th>Keterangan</th>
                </tr>

                <?php if (count($riwayat) === 0): ?>
                    <tr><td colspan="3">Belum ada riwayat perawatan.</td></tr>
                <?php endif; ?>

                <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                        <td><?= e($r['jenis_perawatan']) ?></td>
                        <td><?= e($r['keterangan']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <br>
            <button type="button" onclick="bukaModal('modalPerawatan')">+ Tambah Perawatan</button>
        <?php else: ?>
            <p>Tambahkan kendaraan terlebih dahulu untuk melihat riwayat perawatan.</p>
        <?php endif; ?>

    </main>

    <!-- ===== POP-UP TAMBAH KENDARAAN ===== -->
    <dialog id="modalKendaraan">
        <form method="post" action="simpan_kendaraan.php" class="form-modal">
            <div class="judul-modal">
                <h3>Tambah Kendaraan</h3>
            </div>

            <div class="baris-2">
                <div>
                    <label for="nama_kendaraan">Nama Kendaraan</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" maxlength="100" required>
                </div>
                <div>
                    <label for="jenis_kendaraan">Jenis Kendaraan</label>
                    <select id="jenis_kendaraan" name="jenis_kendaraan" required>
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
                <button type="submit" name="create">Simpan</button>
            </div>
        </form>
    </dialog>

    <!-- ===== POP-UP TAMBAH PERAWATAN (dropdown dari tabel kendaraan) ===== -->
    <?php if (count($daftar) > 0): ?>
    <dialog id="modalPerawatan">
        <form method="post" action="simpan_perawatan.php" class="form-modal">
            <div class="judul-modal">
                <h3>Tambah Perawatan</h3>
            </div>

            <label for="pilih_kendaraan">Kendaraan</label>
            <select id="pilih_kendaraan" name="nomor_seri" required>
                <option value="" disabled selected hidden>Pilih kendaraan</option>
                <?php foreach ($daftar as $k): ?>
                    <option value="<?= e($k['nomor_seri']) ?>">
                        <?= e($k['nama_kendaraan']) ?> (<?= e($k['nomor_seri']) ?>)
                    </option>
                <?php endforeach; ?>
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
                <button type="submit" name="create">Simpan</button>
            </div>
        </form>
    </dialog>
    <?php endif; ?>

    <script>
        function bukaModal(id) {
            document.getElementById(id).showModal();
        }

        function tutupModal(id) {
            document.getElementById(id).close();
        }

        // Tampilkan kolom ketik sendiri jika memilih "Lainnya"
        function cekLainnya(select, idInput) {
            var input = document.getElementById(idInput);
            var tampil = select.value === 'Lainnya';
            input.classList.toggle('hidden', !tampil);
            input.required = tampil;
            if (!tampil) input.value = '';
        }

        document.querySelectorAll('dialog').forEach(function (d) {
            // Klik di luar kotak = tutup (Esc sudah otomatis menutup)
            d.addEventListener('click', function (e) {
                if (e.target === d) d.close();
            });
            // Setiap pop-up ditutup, form dikosongkan lagi
            d.addEventListener('close', function () {
                d.querySelector('form').reset();
                d.querySelectorAll('.input-lainnya').forEach(function (el) {
                    el.classList.add('hidden');
                    el.required = false;
                });
            });
        });
    </script>

</body>

</html>