<!DOCTYPE html>
<html>
<head>
    <title>Form Data Mahasiswa Lengkap</title>
    <style>
        .result-box {
            border: 1px solid #4CAF50;
            padding: 15px;
            background-color: #f9fff9;
            margin-bottom: 20px;
            font-family: Arial, sans-serif;
        }
        form {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

    <h2>Aplikasi Input Data Mahasiswa (Lengkap)</h2>

    <?php
    /* --- BAGIAN PROSES PHP --- */
    
    // Cek apakah tombol kirim sudah ditekan (indikator: ada data NIM)
    if (isset($_GET['nim'])) {
        
        echo "<div class='result-box'>";
        echo "<h3>Hasil Input Data:</h3>";
        
        // 1. Data Dasar
        echo "NIM : " . htmlspecialchars($_GET['nim']) . "<br>";
        echo "Nama : " . htmlspecialchars($_GET['nama']) . "<br>";
        echo "Tempat Lahir : " . htmlspecialchars($_GET['tempat_lahir']) . "<br>";
        echo "Tanggal Lahir : " . htmlspecialchars($_GET['tanggal_lahir']) . "<br>";
        echo "Alamat : " . htmlspecialchars($_GET['alamat']) . "<br>";
        echo "Kota : " . $_GET['kota'] . "<br>";

        // 2. Jenis Kelamin (Radio)
        if (isset($_GET['jk'])) {
            echo "Jenis Kelamin : " . $_GET['jk'] . "<br>";
        } else {
            echo "Jenis Kelamin : - (Belum dipilih)<br>";
        }

        // 3. Data Baru (A & B): No HP & Umur
        echo "No HP : " . htmlspecialchars($_GET['hp']) . "<br>";
        echo "Umur : " . htmlspecialchars($_GET['umur']) . " tahun<br>";

        // 4. Data Baru (C): Status (Radio)
        if (isset($_GET['status'])) {
            echo "Status : " . $_GET['status'] . "<br>";
        } else {
            echo "Status : - (Belum dipilih)<br>";
        }

        // 5. Data Baru (D): Hobi (Checkbox - Array)
        // Karena checkbox dikirim sebagai array, kita perlu mengecek dan menggabungkannya
        if (isset($_GET['hobi'])) {
            $hobi_list = $_GET['hobi']; // Ini berbentuk Array
            
            // Menggabungkan array menjadi string dipisah koma
            echo "Hobi : " . implode(", ", $hobi_list) . "<br>"; 
        } else {
            echo "Hobi : - (Tidak ada yang dipilih)<br>";
        }

        echo "Email : " . htmlspecialchars($_GET['email']) . "<br>";
        echo "</div>";
        echo "<hr>"; 
    }
    ?>

    <form action="" method="GET">
        
        NIM : <input type="text" name="nim" required><br><br>
        Nama : <input type="text" name="nama" required><br><br>
        Tempat Lahir : <input type="text" name="tempat_lahir"><br><br>
        Tanggal Lahir : <input type="date" name="tanggal_lahir"><br><br>
        
        No HP : <input type="text" name="hp"><br><br>

        Umur : <input type="number" name="umur"><br><br>

        Alamat : <br>
        <textarea name="alamat" rows="4" cols="30"></textarea><br><br>
        
        Kota :
        <select name="kota">
            <option>Semarang</option>
            <option>Solo</option>
            <option>Salatiga</option>
            <option>Kudus</option>
            <option>Pekalongan</option>
        </select><br><br>
        
        Jenis Kelamin :
        <input type="radio" name="jk" value="Laki-laki"> Laki-laki
        <input type="radio" name="jk" value="Perempuan"> Perempuan
        <br><br>

        Status : 
        <input type="radio" name="status" value="Kawin"> Kawin
        <input type="radio" name="status" value="Belum Kawin"> Belum Kawin
        <br><br>

        Hobi : <br>
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca <br>
        <input type="checkbox" name="hobi[]" value="Olah Raga"> Olah Raga <br>
        <input type="checkbox" name="hobi[]" value="Musik"> Musik <br>
        <input type="checkbox" name="hobi[]" value="Traveling"> Traveling <br>
        <br>

        Email : <input type="email" name="email"><br><br>
        
        <input type="submit" value="Kirim Data">
        <a href="?"><button type="button">Reset</button></a>
    </form>

</body>
</html>