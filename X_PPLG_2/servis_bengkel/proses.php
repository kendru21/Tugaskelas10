<?php
function db(){
    return mysqli_connect(
        "localhost",
        "root",
        "root",
        "servis_bengkel"
    );
}

function Rubah($id, $data_baru){
    $query = "UPDATE catatan_bengkel SET nama = '$data_baru' WHERE id_servis = $id";
    mysqli_query(db(),$query);
    ?>
    <script>
        alert("Data telah dirubah!");
        location.href="index.php";
    </script>
    <?php
}

function tambah($nama,$jenis,$id_servis,$keluhan){
    $query = "INSERT INTO catatan_bengkel (Nama, Kendaraan, `Plat Nomor`, Keluhan) VALUES ('$nama','$jenis','$id_servis','$keluhan')";
    mysqli_query(db(), $query);
}

function cek_data($data){
    if(isset($_GET[$data]) && $_GET[$data] != ""){
        return $_GET[$data];
    }else{
        return 0;
    }
}

function tampil(){
    $query = "SELECT * FROM catatan_bengkel";
    $source = mysqli_query(db(), $query);
    return $source;
}

if (cek_data("dor") == "simpan"){
    tambah(cek_data("nama"),cek_data("jenis"),cek_data("no"),cek_data("keluhan"));
}else if(cek_data("dor") == "Simpan Perubahan"){
    rubah(cek_data("id"), cek_data("nama"), cek_data("keluha"));
}
?>