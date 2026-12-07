
<?php
// Memulai session untuk menyimpan data siswa.
session_start();

// Membuat array siswa jika belum tersedia.
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}

// Mengecek apakah tombol tambah data ditekan.
if (isset($_POST['tambah'])) {

    // Mengambil nama siswa dari form.
    $nama = trim($_POST['nama']);

    // Mengambil nilai Matematika.
    $mtk = (int) $_POST['matematika'];

    // Mengambil nilai Bahasa.
    $bahasa = (int) $_POST['bahasa'];

    // Mengambil nilai IPA.
    $ipa = (int) $_POST['ipa'];

    // Memastikan nama tidak kosong dan nilai berada di antara 0 sampai 100.
    if ($nama != "" && $mtk >= 0 && $mtk <= 100 &&
        $bahasa >= 0 && $bahasa <= 100 &&
        $ipa >= 0 && $ipa <= 100) {

        // Menghitung total nilai siswa.
        $total = $mtk + $bahasa + $ipa;

        // Menghitung rata-rata nilai siswa.
        $rata = $total / 3;

        // Menentukan keterangan kelulusan siswa.
        $keterangan = ($rata >= 70) ? "Lulus" : "Tidak Lulus";

        // Menyimpan seluruh data siswa ke dalam session.
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => $mtk,
            'bahasa' => $bahasa,
            'ipa' => $ipa,
            'total' => $total,
            'rata' => $rata,
            'keterangan' => $keterangan
        ];

        // Mengarahkan kembali ke halaman utama.
        header("Location: index.php");
        exit;
    } else {
        // Menyimpan pesan kesalahan input.
        $error = "Nama dan nilai harus diisi dengan benar!";
    }
}

// Mengambil seluruh data siswa.
$siswa = $_SESSION['siswa'];

// Menyiapkan variabel nilai tertinggi.
$tertinggi = null;

// Menyiapkan variabel nilai terendah.
$terendah = null;

// Mengulang data siswa untuk mencari nilai tertinggi dan terendah.
foreach ($siswa as $data) {

    // Mengumpulkan nilai dari tiga mata pelajaran.
    $nilai = [
        $data['matematika'],
        $data['bahasa'],
        $data['ipa']
    ];

    // Mencari nilai tertinggi.
    $tertinggi = $tertinggi === null ? max($nilai) : max($tertinggi, max($nilai));

    // Mencari nilai terendah.
    $terendah = $terendah === null ? min($nilai) : min($terendah, min($nilai));
}

// Mengecek apakah pengguna membuka halaman detail.
$detail = isset($_GET['detail']) ? (int) $_GET['detail'] : -1;

// Membuat fungsi untuk mengamankan teks.
function aman($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur karakter halaman. -->
    <meta charset="UTF-8">

    <!-- Membuat halaman responsif. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Memberikan judul halaman. -->
    <title>Pengelolaan Nilai Siswa</title>

    <!-- Mengatur desain halaman menggunakan CSS. -->
    <style>
        /* Mengatur tampilan seluruh halaman. */
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Mengatur latar belakang halaman. */
        body {
            margin: 0;
            padding: 30px;
            background: #f3f6fb;
            color: #1e293b;
        }

        /* Mengatur lebar konten utama. */
        .container {
            max-width: 1100px;
            margin: auto;
        }

        /* Mengatur bagian judul aplikasi. */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        /* Mengatur judul utama. */
        .header h1 {
            color: #1d4ed8;
            margin-bottom: 8px;
        }

        /* Mengatur teks deskripsi. */
        .header p {
            color: #64748b;
        }

        /* Mengatur kartu statistik. */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        /* Mengatur setiap kartu statistik. */
        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
        }

        /* Mengatur teks kartu. */
        .card p {
            color: #64748b;
            margin: 0 0 10px;
        }

        /* Mengatur angka statistik. */
        .card h2 {
            color: #2563eb;
            margin: 0;
        }

        /* Mengatur kotak form dan tabel. */
        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px #00000008;
        }

        /* Mengatur judul panel. */
        .panel h2 {
            margin-top: 0;
        }

        /* Mengatur susunan form. */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        /* Mengatur label form. */
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        /* Mengatur input form. */
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe2ea;
            border-radius: 7px;
            outline: none;
        }

        /* Mengatur input ketika dipilih. */
        input:focus {
            border-color: #2563eb;
        }

        /* Membuat elemen memenuhi satu baris. */
        .full {
            grid-column: 1 / -1;
        }

        /* Mengatur tombol tambah data. */
        button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        /* Mengatur efek tombol. */
        button:hover {
            background: #1d4ed8;
        }

        /* Mengatur tabel agar bisa digeser. */
        .table-wrap {
            overflow-x: auto;
        }

        /* Mengatur tabel. */
        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        /* Mengatur sel tabel. */
        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        /* Mengatur kepala tabel. */
        th {
            background: #eff4ff;
            color: #334155;
        }

        /* Mengatur status kelulusan. */
        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* Mengatur warna status lulus. */
        .lulus {
            background: #dcfce7;
            color: #15803d;
        }

        /* Mengatur warna status tidak lulus. */
        .tidak {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Mengatur tautan detail. */
        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        /* Mengatur notifikasi kesalahan. */
        .error {
            color: #dc2626;
            margin-bottom: 15px;
        }

        /* Mengatur bagian footer. */
        footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            padding: 15px;
        }

        /* Mengatur tampilan pada layar kecil. */
        @media(max-width: 650px) {
            body {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: 1;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <?php if ($detail >= 0): ?>

        <!-- Menampilkan halaman detail siswa. -->
        <?php if (isset($siswa[$detail])): ?>

            <div class="header">
                <h1>Detail Nilai Siswa</h1>
                <p>Informasi lengkap nilai siswa</p>
            </div>

            <div class="panel">
                <h2><?= aman($siswa[$detail]['nama']) ?></h2>

                <!-- Menampilkan rincian nilai siswa. -->
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Nilai</th>
                        </tr>
                        <tr>
                            <td>Matematika</td>
                            <td><?= aman($siswa[$detail]['matematika']) ?></td>
                        </tr>
                        <tr>
                            <td>Bahasa</td>
                            <td><?= aman($siswa[$detail]['bahasa']) ?></td>
                        </tr>
                        <tr>
                            <td>IPA</td>
                            <td><?= aman($siswa[$detail]['ipa']) ?></td>
                        </tr>
                        <tr>
                            <td>Nilai Total</td>
                            <td><?= aman($siswa[$detail]['total']) ?></td>
                        </tr>
                        <tr>
                            <td>Rata-rata</td>
                            <td><?= number_format($siswa[$detail]['rata'], 2) ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td>
                                <span class="status <?= $siswa[$detail]['keterangan'] == 'Lulus' ? 'lulus' : 'tidak' ?>">
                                    <?= aman($siswa[$detail]['keterangan']) ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Tombol kembali ke halaman utama. -->
                <br>
                <a href="index.php">← Kembali</a>
            </div>

        <?php else: ?>

            <!-- Menampilkan pesan jika data detail tidak ditemukan. -->
            <div class="panel">
                <h2>Data siswa tidak ditemukan.</h2>
                <a href="index.php">Kembali ke halaman utama</a>
            </div>

        <?php endif; ?>

    <?php else: ?>

        <!-- Menampilkan bagian header aplikasi. -->
        <div class="header">
            <h1>📚 Pengelolaan Nilai Siswa</h1>
            <p>Aplikasi Pengelolaan Data Nilai Siswa</p>
        </div>

        <!-- Menampilkan statistik nilai. -->
        <div class="stats">

            <div class="card">
                <p>Nilai Tertinggi</p>
                <h2><?= $tertinggi === null ? '-' : $tertinggi ?></h2>
            </div>

            <div class="card">
                <p>Nilai Terendah</p>
                <h2><?= $terendah === null ? '-' : $terendah ?></h2>
            </div>

            <div class="card">
                <p>Jumlah Siswa</p>
                <h2><?= count($siswa) ?></h2>
            </div>

        </div>

        <!-- Menampilkan form tambah siswa. -->
        <div class="panel">

            <h2>Tambah Data Siswa</h2>

            <!-- Menampilkan pesan kesalahan jika ada. -->
            <?php if (isset($error)): ?>
                <p class="error"><?= aman($error) ?></p>
            <?php endif; ?>

            <!-- Form mengirim data menggunakan metode POST. -->
            <form method="POST" action="index.php">

                <div class="form-grid">

                    <div class="full">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama" placeholder="Masukkan nama siswa" required>
                    </div>

                    <div>
                        <label>Nilai Matematika</label>
                        <input type="number" name="matematika" min="0" max="100" required>
                    </div>

                    <div>
                        <label>Nilai Bahasa</label>
                        <input type="number" name="bahasa" min="0" max="100" required>
                    </div>

                    <div>
                        <label>Nilai IPA</label>
                        <input type="number" name="ipa" min="0" max="100" required>
                    </div>

                    <div class="full">
                        <button type="submit" name="tambah">+ Tambah Data</button>
                    </div>

                </div>

            </form>

        </div>

        <!-- Menampilkan tabel daftar nilai siswa. -->
        <div class="panel">

            <h2>Daftar Nilai Siswa</h2>

            <div class="table-wrap">

                <table>

                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Matematika</th>
                        <th>Bahasa</th>
                        <th>IPA</th>
                        <th>Total</th>
                        <th>Rata-rata</th>
                        <th>Keterangan</th>
                        <th>Detail</th>
                    </tr>

                    <?php if (count($siswa) > 0): ?>

                        <!-- Mengulang data siswa untuk ditampilkan. -->
                        <?php foreach ($siswa as $i => $data): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= aman($data['nama']) ?></td>
                                <td><?= aman($data['matematika']) ?></td>
                                <td><?= aman($data['bahasa']) ?></td>
                                <td><?= aman($data['ipa']) ?></td>
                                <td><?= aman($data['total']) ?></td>
                                <td><?= number_format($data['rata'], 2) ?></td>

                                <td>
                                    <span class="status <?= $data['keterangan'] == 'Lulus' ? 'lulus' : 'tidak' ?>">
                                        <?= aman($data['keterangan']) ?>
                                    </span>
                                </td>

                                <td>
                                    <a href="index.php?detail=<?= $i ?>">Detail</a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- Menampilkan pesan jika belum ada data siswa. -->
                        <tr>
                            <td colspan="9" style="text-align:center">
                                Belum ada data siswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                </table>

            </div>

        </div>

    <?php endif; ?>

    <!-- Menampilkan footer aplikasi. -->
    <footer>
        Aplikasi Pengelolaan Nilai Siswa © 2026
    </footer>

</div>

</body>
</html>
