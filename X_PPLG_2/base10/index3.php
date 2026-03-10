<?php include 'system.php'; ?>
<html>
    <head>
        <title>Luas Lingkaran</title>
    </head>
    <body>
        <h1>jari-jari = <?= cek_data("jari"); ?></h1>
        <h1>Hasil = <?= luas_lingkaran("jari"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Jari-jari</label>
            <input type="number" name="jari">
            <input type="submit" value="Hasil">
        </form>
        <a href="http://localhost/X_PPLG_2/base10/index.php">
            <button>Back</button>
        </a>
    </body>
</html>