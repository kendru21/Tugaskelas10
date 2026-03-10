<?php
//function
function box($a){
    echo $a;
}

// $data = parameter mengambil data dari luar
function tampil($data){
    // isset = berguna untuk memastikan
    // apakah sudah ada datanya atau belum
    // $_GET[$data] = manggil data         
    // dari form dengan method GET
    if (isset($_GET[$data]) == true){
        echo $_GET[$data];
    }else{
        echo "kata lom ada";
    }
}
            
?>
<html>
    <head>
        <title>Function</title>
    </head>
    <body>
        <h1>
            <?php tampil('kata'); ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>Masukan Kata</label>
            <input type="text" name="kata">
            <input type="submit" value="kirim">
        </form>
    </body>
</html>