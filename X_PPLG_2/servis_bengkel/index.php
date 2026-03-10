      <?php include 'proses.php'; ?>
    <html>
    <head>
        <title>Pencatatan Servis Bengkel</title>
    </head>
    <style>
      body{
        background-image: url(bengkel.jpg);
        background-size: 50%;      
        background-position: center; 
        background-repeat: no-repeat; 
        height: 100px;              
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #ffffff;
        margin: 20px;
        text-align:center;
    }

    h1{
        background-image: url(paper.jpg);
        display: inline-block;
        background: url('paper.jpg');
        padding: 10px 25px;
        font-size: 32px;
        color: #78d2b3;
        text-align: center;
        padding-bottom: 10px;
        font-weight: bold;
    }

    form{
        background-image: url(hahgua.jpg);
        background-size: 50%;
        align-items: center;
        padding: 20px;
        width: 400px;
        margin: 0 auto 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    input, select{
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px  #ffffff;
        border-radius: 4px;
    }

    input{
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }

    #sim{
        background-color:  #39e4bf;
    }
    table{
        width: 100%;
        max-width: 800px;
        margin: 20px auto;
        background: white;
        border-collapse: collapse;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    th{
        background:  #39e4bf;
        color: white;
        padding: 12px;
        text-align: left;
    }

    td{
        padding: 10px;
        border-bottom: 1px solid #ffffff;
    }

    tr{
        background-image: url(bunga.jpg);
    }

    tr{ 
        background-image: url(bunga.jpg);
    }

    hr{
        border: 1px #ddd;
        max-width: 800px;
        margin: 30px auto;
    }

    button{
        background-image: url(bunga.jpg);
        border-radius:4px; 
        width:60px;
        height:30px;
        margin-left:48%;
        border:none;
        color:white;
    }
    </style>
    <body>
        <h1>Catatan Servis Bengkel</h1>
        <form method="GET">
            <input type="text" name="nama" placeholder="Nama Pelanggan" required>
            <br>
            <select name="jenis" required>
                <option value="">Jenis Kendaraan</option>
                <option value="Motor">Motor</option>
                <option value="Mobil">Mobil</option>
            </select>
            <br>
            <input type="text" name="no" placeholder="Plat Nomor" required>
            <br>
            <input type="text" name="keluhan" placeholder="Keluhan" required>
            <br>
            <input type="submit" name="dor" value="simpan">
        </form>
        
        <hr>
        <h1>Riwayat Servis</h1>
        <table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kendaraan</th>
        <th>Plat Nomor</th>
        <th>Keluhan</th>
        <th>Tanggal</th>
        <th>Aksi</th> </tr>
        <?php
        $num = 1;
        $data = tampil();
        while($row = mysqli_fetch_assoc($data)){
        ?>
        <tr>
            <td><?= $num; ?></td>
            <td><?= $row['Nama']; ?></td>
            <td><?= $row['Kendaraan']; ?></td>
            <td><?= $row['Plat Nomor']; ?></td>
            <td><?= $row['Keluhan']; ?></td>
            <td><?= $row['Tanggal']; ?></td>
            <td>
                <a href="rubah.php?id=<?= $row['id_servis']; ?>">Rubah</a> 
                <a href="hapus.php?id=<?= $row['id_servis']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
            </tr>
        <?php
        $num++;
        }
        ?>
        </table>
    </body>
</html>