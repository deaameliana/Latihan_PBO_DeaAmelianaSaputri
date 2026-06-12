<?php

require_once "Koneksi.php";
require_once "Tiket.php";
require_once "TiketReguler.php";
require_once "TiketIMAX.php";
require_once "TiketVelvet.php";

$db = new Koneksi();
$conn = $db->getConnection();

$sql = "SELECT * FROM tabel_tiket ORDER BY jenis_studio";
$result = mysqli_query($conn, $sql);

$daftarTiket = [];

while ($row = mysqli_fetch_assoc($result)) {

    switch ($row['jenis_studio']) {

        case 'Reguler':
            $obj = new TiketReguler(
                $row['id_tiket'],
                $row['nama_film'],
                $row['jadwal_tayang'],
                $row['jumlah_kursi'],
                $row['harga_dasar_tiket'],
                $row['tipe_audio'],
                $row['lokasi_baris']
            );
            break;

        case 'IMAX':
            $obj = new TiketIMAX(
                $row['id_tiket'],
                $row['nama_film'],
                $row['jadwal_tayang'],
                $row['jumlah_kursi'],
                $row['harga_dasar_tiket'],
                $row['kacamata_3d_id'],
                $row['efek_gerak_fitur']
            );
            break;

        case 'Velvet':
            $obj = new TiketVelvet(
                $row['id_tiket'],
                $row['nama_film'],
                $row['jadwal_tayang'],
                $row['jumlah_kursi'],
                $row['harga_dasar_tiket'],
                $row['bantal_selimut_pack'],
                $row['layanan_butler']
            );
            break;
    }

    $daftarTiket[] = $obj;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tiket Bioskop</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            margin:20px;
        }

        h1{
            text-align:center;
            color:#333;
        }

        h2{
            background:#007bff;
            color:white;
            padding:10px;
            border-radius:5px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:30px;
            background:white;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:left;
        }

        th{
            background:#343a40;
            color:white;
        }

        tr:nth-child(even){
            background:#f8f9fa;
        }

        .harga{
            color:green;
            font-weight:bold;
        }

    </style>

</head>
<body>

<h1>🎬 Sistem Pemesanan Tiket Bioskop</h1>

<!-- STUDIO REGULER -->
<h2>Studio Reguler</h2>

<table>
<tr>
    <th>ID</th>
    <th>Film</th>
    <th>Jadwal</th>
    <th>Jumlah Kursi</th>
    <th>Harga Dasar</th>
    <th>Fasilitas</th>
    <th>Total Harga</th>
</tr>

<?php
foreach($daftarTiket as $tiket){

    if($tiket instanceof TiketReguler){
?>
<tr>
    <td><?= $tiket->getIdTiket(); ?></td>
    <td><?= $tiket->getNamaFilm(); ?></td>
    <td><?= $tiket->getJadwalTayang(); ?></td>
    <td><?= $tiket->getJumlahKursi(); ?></td>
    <td>Rp <?= number_format($tiket->getHargaDasarTiket(),0,',','.'); ?></td>
    <td><?= $tiket->tampilkanInfoFasilitas(); ?></td>
    <td class="harga">
        Rp <?= number_format($tiket->hitungTotalHarga(),0,',','.'); ?>
    </td>
</tr>
<?php
    }
}
?>
</table>


<!-- STUDIO IMAX -->
<h2>Studio IMAX</h2>

<table>
<tr>
    <th>ID</th>
    <th>Film</th>
    <th>Jadwal</th>
    <th>Jumlah Kursi</th>
    <th>Harga Dasar</th>
    <th>Fasilitas</th>
    <th>Total Harga</th>
</tr>

<?php
foreach($daftarTiket as $tiket){

    if($tiket instanceof TiketIMAX){
?>
<tr>
    <td><?= $tiket->getIdTiket(); ?></td>
    <td><?= $tiket->getNamaFilm(); ?></td>
    <td><?= $tiket->getJadwalTayang(); ?></td>
    <td><?= $tiket->getJumlahKursi(); ?></td>
    <td>Rp <?= number_format($tiket->getHargaDasarTiket(),0,',','.'); ?></td>
    <td><?= $tiket->tampilkanInfoFasilitas(); ?></td>
    <td class="harga">
        Rp <?= number_format($tiket->hitungTotalHarga(),0,',','.'); ?>
    </td>
</tr>
<?php
    }
}
?>
</table>


<!-- STUDIO VELVET -->
<h2>Studio Velvet</h2>

<table>
<tr>
    <th>ID</th>
    <th>Film</th>
    <th>Jadwal</th>
    <th>Jumlah Kursi</th>
    <th>Harga Dasar</th>
    <th>Fasilitas</th>
    <th>Total Harga</th>
</tr>

<?php
foreach($daftarTiket as $tiket){

    if($tiket instanceof TiketVelvet){
?>
<tr>
    <td><?= $tiket->getIdTiket(); ?></td>
    <td><?= $tiket->getNamaFilm(); ?></td>
    <td><?= $tiket->getJadwalTayang(); ?></td>
    <td><?= $tiket->getJumlahKursi(); ?></td>
    <td>Rp <?= number_format($tiket->getHargaDasarTiket(),0,',','.'); ?></td>
    <td><?= $tiket->tampilkanInfoFasilitas(); ?></td>
    <td class="harga">
        Rp <?= number_format($tiket->hitungTotalHarga(),0,',','.'); ?>
    </td>
</tr>
<?php
    }
}
?>
</table>

</body>
</html>