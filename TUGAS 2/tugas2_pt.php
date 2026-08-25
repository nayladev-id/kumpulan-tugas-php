<html>
<head>
    <title>Hitung Gaji - PT NAYSA STUDIO</title>
    <style>
        /* ====== BACKGROUND ====== */
        body {
            font-family: 'times new roman';
            font-style: italic;
            background: url('https://media.istockphoto.com/id/2197885290/id/foto/aliran-data-mengalir-futuristik.jpg?s=612x612&w=0&k=20&c=F72VE1csdhguXCD5BKw_ip3Rkf0z8wyt0tJ17HTcsq0=') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ====== CARD ====== */
        .card {
            background: rgba(255, 255, 255, 0.5); /* lebih transparan */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.3);
            width: 400px;
            animation: fadeIn 0.5s ease;
            text-align: center;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            margin-bottom: 5px;
            color: #333;
        }

        h4 {
            color: #444;
            font-weight: normal;
            margin-bottom: 20px;
        }

        /* ====== FORM ====== */
        label {
            display: block;
            text-align: left;
            margin-top: 12px;
            color: #333;
            font-size: 14px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        input[type="submit"], .back-btn {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #1b2e8fff;
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'times new roman';
            font-style: italic;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover, .back-btn:hover {
            background: #3947a3;
        }

        /* ====== HASIL ====== */
        .result-box {
            background: rgba(255, 255, 255, 0.3);
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            line-height: 1.8;
            font-size: 14px;
            text-align: left;
        }

        .highlight {
            font-weight: bold;
            color: #000312ff;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <!-- HALAMAN INPUT -->
    <?php if (!isset($_POST['hitung'])): ?>
    <div class="card">
        <h2>PT NAYSA STUDIO</h2>
        <h4>Jl. Hydrangea  No.21, Yogyakarta</h4>

        <form method="post">
            <strong>
            <label>ID Karyawan</label>
            <input type="text" name="id" required>

            <label>Nama Karyawan</label>
            <input type="text" name="nama" required>

            <label>Gaji Pokok (Rp)</label>
            <input type="number" name="gapok" required>

            <label>Jam Kerja</label>
            <input type="number" name="jamkerja" required>

            <input type="submit" name="hitung" value="Hitung Gaji">
            </strong>
        </form>
    </div>
    <?php endif; ?>

<?php
// PROSES PHP jika sudah klik hitung gaji
if (isset($_POST['hitung'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $gapok = $_POST['gapok'];
    $jamkerja = $_POST['jamkerja'];
    $gajiKotor = $gapok * $jamkerja;      // hitungan aritmatika
    $potongan = $gajiKotor * 0.10;
    $gajiBersih = $gajiKotor - $potongan;
    ?>
    <!-- HALAMAN HASIL -->
    <div class="card">
        <h2>Slip Gaji</h2>
        <h4>PT NAYSA STUDIO</h4>

        <div class="result-box">
            ID Karyawan: <span class="highlight"><?= htmlspecialchars($id) ?></span><br>
            Nama Karyawan: <span class="highlight"><?= htmlspecialchars($nama) ?></span><br>
            Gaji Pokok: Rp <span class="highlight"><?= number_format($gapok, 0, ',', '.') ?></span><br>
            Jam Kerja: <span class="highlight"><?= $jamkerja ?> jam</span><br>
            Gaji Kotor: Rp <span class="highlight"><?= number_format($gajiKotor, 0, ',', '.') ?></span><br>
            Potongan (10%): Rp <span class="highlight"><?= number_format($potongan, 0, ',', '.') ?></span><br>
            Total Gaji Bersih: Rp <span class="highlight"><?= number_format($gajiBersih, 0, ',', '.') ?></span>
        </div>

        <form method="post">
            <button class="back-btn" type="submit">Kembali</button>
        </form>
    </div>
<?php } ?>
</body>
</html>
