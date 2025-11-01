<!DOCTYPE html>
<html>
<head>
    <title>Tugas PHP</title>
</head>
<body>
    <h2>1. Tugas Dasar PHP</h2>
    <?php
    // Belajar deklarasi variabel, operator, dan if-else
    $angka1 = 10;
    $angka2 = 5;
    $hasil = $angka1 + $angka2;

    echo "Hasil dari $angka1 + $angka2 = $hasil <br>";

    if ($hasil > 10) {
        echo "Nilai lebih besar dari 10<br>";
    } else {
        echo "Nilai kurang atau sama dengan 10<br>";
    }
    ?>

    <hr>

    <h2>2. Tugas Form Input</h2>
    <form action="" method="post">
        Nama Produk: <input type="text" name="nama"><br><br>
        Harga: <input type="number" name="harga"><br><br>
        Deskripsi: <textarea name="deskripsi"></textarea><br><br>
        <input type="submit" name="submit" value="Simpan">
    </form>

    <hr>

    <h2>3. Tugas Validasi</h2>
    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];

        // Validasi sederhana: pastikan tidak kosong
        if (empty($nama) || empty($harga) || empty($deskripsi)) {
            echo "<p style='color:red;'> Semua data harus diisi sebelum disimpan!</p>";
        } else {
            echo "<h3> Data Produk Berhasil Disimpan:</h3>";
            echo "Nama Produk: $nama <br>";
            echo "Harga: Rp $harga <br>";
            echo "Deskripsi: $deskripsi <br>";
        }
    }
    ?>
</body>
</html>