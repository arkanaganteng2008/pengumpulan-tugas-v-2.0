<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Kubus</title>
    <link rel="stylesheet" type="text/css" href="halaman.css">
</head>
<body>
    <img src="Paris.webp" alt="paris" width="200" height="200">
    <br>
    <br>

    <div class="opsi"><h2>Menu</h2></div>
    <br>
    <br>

    <div class="box-opsi">
        <div class="button0">
        <a href="halaman.php">Home</a></div>
        <br>
        <br>
        <div class="button1">
        <a href="profil.php">Profil</a></div>
        <br>
        <br>
        <div class="button2">
        <a href="media_sosial.php"> Media Sosial</a></div>
        <br>
        <br>
        <div class="button3">
        <a href="hitung_kubus.php">Hitung Kubus</a></div>
        <br>
        <br>
        </div>

    <div class="hitung-kubus"></div>
    <br>
    <br>
    
    <?php 
    if ($_POST) {
        $sisi = $_POST['sisi'];
        $volume = $sisi * $sisi * $sisi;
        echo "volume kubus: $volume cm3";
    }
    ?>
    <form method="post">
        <input type="number" name="sisi" required>
        <input type="submit" value="hitung">
</form>
</body>
</html>