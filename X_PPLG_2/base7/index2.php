<?php
function cek_data($umur){
    //jika isset sudah benar maka kembalikan nilainya lainnya, kembalikan "belum ada umurnya"
    if (isset($_GET[$umur]) == true){
        if ($_GET[$umur] >= 17){
            echo "Dewasa";
        }
        else{
            echo "Kecil";
        }
    }
    else{
        echo "Belum ada umurnya!";
    }
}
?>
<html>
    <head>
        <title>Cek</title>
    </head>
    <body>
        <h1>
            <?php
            cek_data('umur');
            ?>
        </h1>
        <form action="" method="get">
            <label>Masukkan umurnya ➡️</label>
            <input type="text" name="umur">
            <input type="submit" value="cek umur">
        </form>
        <br>
        <button>
            <a href="http://localhost/X_PPLG_2/base7/index2.php">restart</a>
        </button>
    </body>
</html>