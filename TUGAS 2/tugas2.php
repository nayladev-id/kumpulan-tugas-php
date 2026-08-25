<html>
<head>
    <title>Toko Sparepart & Aksesoris Motor</title>
    <style>
        /*  Background */
        body {
            margin: 0;
            padding: 0;
            height: 150vh;
            background-image: url('gambar/bg.png'); /* gambar background */
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Great Vibes';
            font-style : italic;
        }

        /* Overlay transparan */
        body::before {
            content: "";
            position: fixed;
            top: 0%;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.10);
            z-index: -1;
        }

        /* 🧾 Container utama */
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }

        /*  Logo */
        .logo-container {
            text-align: center;
            margin-bottom: 10px;
        }
        .logo-container img {
            max-width: 120px;   
            height: auto;
        }

        h2, h3 {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            width: 95%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 20px; 
            outline: none;
            transition: 0.3s;
        }
        input[type="submit"], .btn-kembali {
            margin-top: 20px;
            width: 100%;
            background-color: #0b1563ff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-weight: bold;
            font-family:'great vibes';
            font-style: italic;
        }
        .struk p {
            margin: 5px 0;
        }
        .center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Logo -->
    <div class="logo-container">
        <img src="gambar/lg.png" alt="Logo Toko">
    </div>

<?php
// Jika form belum dikirim => tampilkan FORM
if (!isset($_POST['hitung'])) {
?>
    <h2>TOKO SPAREPART & AKSESORIS MOTOR</h2>
    <h3> Nayla Speed Shop</h3>

    <form action="" method="POST">
        <label>Nama Pembeli:</label>
        <input type="text" name="nama_pembeli" required>

        <label>ID Barang:</label>
        <input type="text" name="id_barang" required>

        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" required>

        <label>Harga Satuan (Rp):</label>
        <input type="number" name="harga_satuan" required>

        <label>Jumlah Beli:</label>
        <input type="number" name="jumlah_beli" required>

        <input type="submit" name="hitung" value="Hitung Total">
    </form>

<?php
// Jika form dikirim => tampilkan STRUK
} else {
    $nama_pembeli = $_POST['nama_pembeli'];
    $id_barang = $_POST['id_barang'];
    $nama_barang = $_POST['nama_barang'];
    $harga_satuan = $_POST['harga_satuan'];
    $jumlah_beli = $_POST['jumlah_beli'];
    $total_bayar = $harga_satuan * $jumlah_beli;    // hitungan aritmatika
?>
    <div class="struk">  
        <h3>STRUK PEMBELIAN</h3>
        <p>Toko Sparepart & Aksesoris Motor</p>
        <p>Nayla Speed Shop</p>
        <hr>
        <strong><p>Nama Pembeli : <?php echo htmlspecialchars($nama_pembeli); ?></p>
        <p>ID Barang : <?php echo htmlspecialchars($id_barang); ?></p>
        <p>Nama Barang : <?php echo htmlspecialchars($nama_barang); ?></p>
        <p>Harga Satuan : Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></p>
        <p>Jumlah Beli : <?php echo htmlspecialchars($jumlah_beli); ?></p></strong>
        <hr>
        <p><strong>Total Bayar : Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></strong></p>
        <p>Kasir : Putri</p>
        <p>Shift : Pagi</p>
        <p class="center" style="margin-top:15px;">Terima Kasih Sudah Membeli🙏</p>

        <a href="" class="btn-kembali">Kembali ke Form</a>
    </div>
<?php
}
?>
</div>
</body>
</html>
