<!DOCTYPE html>
<html>
<head>
    <title>Form Input Data (NIM Genap)</title>
</head>
<body>
    <h2>Form Input Data</h2>
    <form method="post" action="">
        Nama: <input type="text" name="nama" value="rasyiid nur rizqi"><br><br>
        Nim: <input type="text" name="nim" value="19250637"><br><br>
        Kelas: <input type="text" name="kelas" value="19.2A.12"><br><br>
        Jenis Kelamin: <input type="text" name="jk" value="laki laki"><br><br>
        Matakuliah: <input type="text" name="matakuliah"><br><br>
        Jurusan: 
        <select name="jurusan">
            <option value="SI">SI</option>
            <option value="TI">TI</option>
        </select><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h3>Data yang diinput:</h3>";
        echo "Nama: " . $_POST['nama'] . "<br>";
        echo "NIM: " . $_POST['nim'] . "<br>";
        echo "Kelas: " . $_POST['kelas'] . "<br>";
        echo "Jenis Kelamin: " . $_POST['jk'] . "<br>";
        echo "Matakuliah: " . $_POST['matakuliah'] . "<br>";
        echo "Jurusan: " . $_POST['jurusan'] . "<br>";
    }
    ?>
</body>
</html>