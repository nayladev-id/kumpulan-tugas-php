<html>
<head>
    <title>Toko Komputer Nayla - Pembelian Barang</title>
    <!-- import font pacifico dari google fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: cursive;
            background: linear-gradient(135deg, #c7d2fe, #e9d5ff, #fbcfe8); <!-- warna gradasi  -->
            background-size: 300% 300%;
            animation: gradientMove 12s ease infinite;
            color: #374151;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: 80px auto;
            padding: 50px;
            border-radius: 25px;
            background: rgba(183, 200, 247, 0.92);
            backdrop-filter: blur(14px);
            position: relative;
            overflow: hidden;
            border: 3px solid transparent;
            background-clip: padding-box, border-box;
            background-origin: border-box;
            background-image:
                linear-gradient(white, white),
                linear-gradient(120deg, #60a5fa, #a855f7, #f472b6); /* gradasi warna garis kotak */
            box-shadow: 0 0 25px rgba(168,85,247,0.25);
            animation: fadeIn 1s ease forwards;
        }
        .toko-title {   /* judul toko */
            font-family : 'Pacifico', cursive;
            text-align: center;
            font-size: 35px;
            font-weight: 700;
            background: linear-gradient(90deg, #2563eb, #9333ea, #ec4899);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
            text-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .toko-subtitle {   /* sub judul toko */
            font-family: 'Satisfy', cursive;
            font-size: 15px;
            color: #2d2a2a;
            margin-top: -10px;
            text-align: center;
            letter-spacing: 1px;
            opacity: 0.8;
        }
        .title-line { /* garis pemisah judul*/
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #60a5fa, #a855f7, #f472b6);
            margin: 10px auto 25px;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
            color: #1e293b;
        }
        input[type="text"], input[type="number"] {   /*kolom input*/
            width: 96%;
            padding: 10px;
            margin-top: 6px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            background: #f9fafb;
            color: #1e293b;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus, input[type="number"]:focus {   /*efek fokus pada input*/
            border-color: #818cf8;
            outline: none;
            box-shadow: 0 0 8px rgba(129,140,248,0.4);
        }
        input[type="submit"], .btn-kembali {  /*tombol submit dan kembali*/
            display: block;
            margin: 30px auto 0;
            background: linear-gradient(to right, #60a5fa, #a78bfa);
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 12px 40px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(96,165,250,0.35);
        }
        input[type="submit"]:hover, .btn-kembali:hover { /* efek hover tombol*/
            transform: scale(1.05);
            background: linear-gradient(to right, #3b82f6, #8b5cf6);
        }
        h3 {  /* judul kecil */
            text-align: center;
            color: #7493e8;
            margin-top: 5px;
        }
        .hasil {
            text-align: left;
            line-height: 1.8;
            color: #1e293b;
        }
        b { color: #2563eb; } /* warna teks tebal */
        hr {     /* garis pemisah */
            border: 0;
            border-top: 1px solid #cbd5e1;
            margin: 20px 0;
        }
        .nota {   /* tabel nota pembelian */
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom : 15px;
        }
        .nota th {
            text-align: left;
            padding: 6px 0;
            color: #1e293b;
            width: 45%;
            font-weight: 600;
        }
        .nota td {
            padding: 6px 0;
            color: #334155;
        }
        .total-row th,  /* baris total pembayaran */
        .total-row td {
            border-top: 2px solid #94a3b8;
            border-bottom: 2px solid #94a3b8;
            font-size: 17px;
            font-weight: 700;
            color: #1e3a8a;
        }
        .footer {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            color: #475569;
            font-style: italic;
            font-size: 14px;
            background: rgba(255,255,255,0.5);
            backdrop-filter: blur(5px);
        }
        @keyframes fadeIn {  /* animasi muncul lembut */
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<?php // Jika tombol "hitung" belum ditekan, tampilkan form pembelian
if (!isset($_POST['hitung'])) {
?>
    <div class="container">
        <div class="toko-title">Toko Komputer Naysa</div>
        <p class="toko-subtitle">Melayani dengan Teknologi, Menginspirasi dengan Kualitas</p>
        <div class="title-line"></div>
        <h3>Form Pembelian Produk</h3>

        <!-- form input data pembelian -->
        <form method="post" action="">
            <label>Nama Pembeli:</label>
            <input type="text" name="nama" required>

            <label>Nama Barang:</label>
            <input type="text" name="barang" required>

            <label>Harga Satuan (Rp):</label>
            <input type="number" name="harga" min="1000" required>

            <label>Jumlah Barang:</label>
            <input type="number" name="jumlah" min="1" required>

            <input type="submit" name="hitung" value="Hitung Total Pembelian">
        </form>
    </div>

<?php  // jika tombol "hitung" di klik akan memproses data
} else {
    // mengambil data dari form //
    $nama = $_POST['nama'];
    $barang = $_POST['barang'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    
    // hitung total harga //
    $total = $harga * $jumlah;

    // menentukan diskon berdasarkan jumlah //
    if ($jumlah >= 10) {
        $diskon = 0.20;
    } elseif ($jumlah >= 5) {
        $diskon = 0.10;
    } elseif ($jumlah >= 3) {
        $diskon = 0.05;
    } else {
        $diskon = 0;
    }

    // hitung potongan dan total bayar
    $potongan = $total * $diskon;
    $bayar = $total - $potongan;
?>
    <div class="container">
        <div class="toko-title">Toko Komputer Naysa</div>
        <p class="toko-subtitle">Melayani dengan Teknologi, Menginspirasi dengan Kualitas</p>
        <div class="title-line"></div>
        <h3>Rincian Pembelian</h3>

        <!-- menampilkan hasil perhitungan dalam tabel-->
        <div class="hasil">
            <table class="nota">
                <tr><th>Nama Pembeli :</th><td><?= htmlspecialchars($nama); ?></td></tr>
                <tr><th>Nama Barang :</th><td><?= htmlspecialchars($barang); ?></td></tr>
                <tr><th>Harga Satuan :</th><td>Rp <?= number_format($harga, 0, ',', '.'); ?></td></tr>
                <tr><th>Jumlah Barang :</th><td><?= $jumlah; ?></td></tr>
                <tr><th>Total Harga :</th><td>Rp <?= number_format($total, 0, ',', '.'); ?></td></tr>
                <tr><th>Diskon :</th><td><?= ($diskon * 100); ?>%</td></tr>
                <tr><th>Potongan Harga :</th><td>Rp <?= number_format($potongan, 0, ',', '.'); ?></td></tr>
                <tr class="total-row"><th>TOTAL BAYAR :</th><td><b>Rp <?= number_format($bayar, 0, ',', '.'); ?></b></td></tr>
            </table>
        </div>

        <a href="" class="btn-kembali">← Kembali ke Form Pembelian</a>
    </div>
<?php
}
?>

<div class="footer">
    &copy; 2025 - Toko Komputer Naysa | Sistem Diskon Otomatis 💻
</div>
</body>
</html>
