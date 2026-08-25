<html>
<head>
    <title>KRS Mahasiswa</title>

    <style>
    body { font-family: Arial, sans-serif; background: #71c8f1ff; }

    /* Kotak utama kontainer halaman */
    .container {
        width: 750px;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
    }

    /* Bagian header kampus */
    .header {
        display: flex;
        align-items: center;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    /* Logo kampus */
    .logo { width: 80px; margin-right: 15px; }

    /* Judul fakultas */
    .text-header h3 {
        margin: 0;
        font-size: 18px;
        font-family: "Times New Roman", serif;
    }

    /* Nama universitas */
    .text-header h2 {
        margin: 0;
        font-size: 20px;
        color: navy;
        font-weight: bold;
    }

    /* Alamat kampus */
    .text-header p { margin: 4px 0 0 0; font-size: 13px; }

    /* Kotak biodata mahasiswa */
    .biodata {
        margin: 15px 0 20px 0;
        padding: 10px;
        border: 1px solid #07bdf9ff;
        border-radius: 8px;
        background: #a4d0eeff;
    }

    .biodata p { margin: 4px 0; }

    /* Tabel daftar mata kuliah */
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }

    /* Gaya untuk sel tabel */
    th, td { border: 1px solid #444; padding: 8px; text-align: center; }

    /* Warna header tabel */
    th { background: #3498db; color: white; }

    /* Tombol simpan */
    .btn {
        background: #3498db;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        margin-top: 10px;
        cursor: pointer;
    }

    .btn:hover { background: #217dbb; }

    /* Tombol kembali */
    .back {
        display:inline-block;
        margin-top:15px;
        text-decoration:none;
        background:#2ecc71;
        color:#fff;
        padding:8px 16px;
        border-radius:8px;
    }

    .back:hover { background:#27ae60; }
</style>
</head>

<body> 
<div class="container"> <!-- Kontainer utama untuk isi halaman -->

    <!-- Header kampus -->
    <div class="header"> <!-- Bagian atas berisi logo dan nama kampus -->
        <img src="https://upload.wikimedia.org/wikipedia/id/1/10/Universitas_Duta_Bangsa_logo.jpeg" 
             alt="Logo UDB" class="logo"> <!-- Logo kampus -->
        <div class="text-header"> <!-- Teks header kampus -->
            <h3>FAKULTAS ILMU KOMPUTER</h3> <!-- Nama fakultas -->
            <h2>UNIVERSITAS DUTA BANGSA SURAKARTA</h2> <!-- Nama universitas -->
            <p>Jl. Bhayangkara No. 55 Surakarta Telp. 0271-719552 web: http://fikom.udb.ac.id</p> <!-- Alamat kampus -->
        </div>
    </div>

    <p style="text-align:center; margin-top:10px;">
        <strong>KARTU RENCANA STUDI</strong> <!-- Judul utama halaman -->
    </p>
    <p style="text-align:center; font-style:italic;">
        Semester Genap Tahun Akademik 2024/2025 <!-- Keterangan semester -->
    </p>

    <!-- Biodata -->
    <div class="biodata"> <!-- Kotak biodata mahasiswa -->
        <p><strong>Nama:</strong> Nayla Putri Salsabila</p> <!-- Nama mahasiswa -->
        <p><strong>NIM:</strong> 240103172</p> <!-- Nomor Induk Mahasiswa -->
        <p><strong>Program Studi:</strong> S1 Teknik Informatika</p> <!-- Program studi -->
        <p><strong>Tahun Akademik:</strong> 2024/2025</p> <!-- Tahun akademik -->
    </div>

    <?php  // Tag pembuka PHP untuk logika pemrosesan form
    // Mengecek apakah form sudah dikirim (POST) atau belum
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {  // tampilan user awal masuk sebelum klik simpan maka akan tampil halaman web biasa
    ?>
        <!-- FORM KRS -->
        <form method="post"> <!-- Formulir untuk memilih mata kuliah, dikirim via POST -->
            <table> <!-- Tabel daftar mata kuliah -->
                <tr><th>Pilih</th><th>Mata Kuliah</th><th>SKS</th></tr> <!-- Header tabel -->
                <!-- Daftar checkbox mata kuliah dengan nilai "nama|sks" -->
                <tr><td><input type="checkbox" name="matkul[]" value="Rekayasa Perangkat Lunak|3"></td><td>Rekayasa Perangkat Lunak</td><td>3</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Pemrograman Berorientasi Objek|3"></td><td>Pemrograman Berorientasi Objek</td><td>3</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Statistika|3"></td><td>Statistika</td><td>3</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Matematika Diskrit|3"></td><td>Matematika Diskrit</td><td>3</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Pemrograman Basis Data|3"></td><td>Pemrograman Basis Data</td><td>3</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Bahasa Inggris 3|2"></td><td>Bahasa Inggris 3</td><td>2</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Pemrograman Web 2|3"></td><td>Pemrograman Web 2</td><td>3</td></tr>
                <tr><td><input type="checkbox" name="matkul[]" value="Kewirausahaan 1|3"></td><td>Kewirausahaan 1</td><td>3</td></tr>
            </table>
            <br>
            <button type="submit" class="btn">Simpan KRS</button> <!-- Tombol untuk kirim form -->
        </form>

    <?php 
    } else { // Jika form sudah dikirim akan menampilkan hasil krs
        if (!empty($_POST['matkul'])) { // Jika ada mata kuliah yang dipilih
            echo "<table>"; // Tampilkan tabel hasil 
            echo "<tr><th>No</th><th>Mata Kuliah</th><th>SKS</th></tr>"; // Header tabel hasil
            $no=1; $total_sks=0; // Inisialisasi nomor dan total SKS
            foreach ($_POST['matkul'] as $mk) { // Loop untuk setiap mata kuliah yang dipilih
                list($nama, $sks) = explode('|', $mk); // Pisahkan nama dan jumlah SKS
                echo "<tr><td>$no</td><td>$nama</td><td>$sks</td></tr>"; // Tampilkan ke tabel
                $no++; $total_sks += $sks; // Tambahkan total SKS
            }
            echo "<tr><td colspan='2'><strong>Total SKS</strong></td><td><strong>$total_sks</strong></td></tr>"; // Baris total SKS
            echo "</table>"; // Tutup tabel
        } else {
            // Jika tidak ada mata kuliah yang dipilih
            echo "<p style='color:red;'>⚠ Belum ada mata kuliah yang dipilih.</p>";
        }
        // Tombol untuk kembali ke halaman awal (reload)
        echo '<a href="" class="back">← Kembali</a>';
    } 
    ?>

</div> <!-- Penutup div container -->
</body> <!-- Penutup body -->
</html> <!-- Penutup dokumen HTML -->
