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

// Variabel untuk statistik dashboard
$totalReguler = 0;
$totalIMAX = 0;
$totalVelvet = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $obj = null;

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
            $totalReguler++;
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
            $totalIMAX++;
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
            $totalVelvet++;
            break;
    }

    if ($obj !== null) {
        $daftarTiket[] = $obj;
    }
}

$totalTiket = count($daftarTiket);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineTick Dashboard</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Smooth scrolling untuk navigasi sidebar */
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden text-slate-800">

    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0 shadow-xl z-20">
        <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-slate-950">
            <i class="fa-solid fa-film text-indigo-500 text-2xl mr-3"></i>
            <span class="text-white text-lg font-bold tracking-wider">CINETICK</span>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <p class="px-2 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Manajemen Studio</p>
            
            <a href="#dashboard" class="flex items-center px-4 py-3 bg-indigo-600/10 text-indigo-400 rounded-lg transition-colors">
                <i class="fa-solid fa-chart-pie w-6"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="#reguler" class="flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
                <i class="fa-solid fa-ticket w-6"></i>
                <span class="font-medium">Studio Reguler</span>
                <span class="ml-auto bg-slate-800 text-xs py-1 px-2 rounded-full"><?= $totalReguler ?></span>
            </a>
            <a href="#imax" class="flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
                <i class="fa-solid fa-vr-cardboard w-6"></i>
                <span class="font-medium">Studio IMAX</span>
                <span class="ml-auto bg-slate-800 text-xs py-1 px-2 rounded-full"><?= $totalIMAX ?></span>
            </a>
            <a href="#velvet" class="flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
                <i class="fa-solid fa-couch w-6"></i>
                <span class="font-medium">Studio Velvet</span>
                <span class="ml-auto bg-slate-800 text-xs py-1 px-2 rounded-full"><?= $totalVelvet ?></span>
            </a>
        </nav>
        
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm">
                    K
                </div>
                <div>
                    <p class="text-sm font-medium text-white">Kapten</p>
                    <p class="text-xs text-slate-500">TechDesk Indonesia</p>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 z-10 shadow-sm">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-slate-500 hover:text-slate-700">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-bold text-slate-800 hidden sm:block">Sistem Pemesanan Tiket</h1>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="relative hidden md:block">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" placeholder="Cari film..." class="pl-10 pr-4 py-2 border border-slate-200 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent w-64 bg-slate-50">
                </div>
                
                <button class="relative p-2 text-slate-400 hover:text-indigo-500 transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-8" id="dashboard">
            <div class="max-w-7xl mx-auto space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Tiket Terjual</p>
                            <h3 class="text-2xl font-bold text-slate-800"><?= $totalTiket ?></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Tiket Reguler</p>
                            <h3 class="text-2xl font-bold text-slate-800"><?= $totalReguler ?></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-vr-cardboard"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Tiket IMAX</p>
                            <h3 class="text-2xl font-bold text-slate-800"><?= $totalIMAX ?></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-couch"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Tiket Velvet</p>
                            <h3 class="text-2xl font-bold text-slate-800"><?= $totalVelvet ?></h3>
                        </div>
                    </div>
                </div>

                <section id="reguler" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden pt-14 -mt-14">
                    <div class="px-6 py-5 border-b border-slate-200 flex items-center gap-3 bg-slate-50/50">
                        <i class="fa-solid fa-ticket text-blue-500 text-lg"></i>
                        <h2 class="text-lg font-bold text-slate-800">Daftar Tiket: Studio Reguler</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                                    <th class="px-6 py-4">ID Tiket</th>
                                    <th class="px-6 py-4">Nama Film</th>
                                    <th class="px-6 py-4">Jadwal Tayang</th>
                                    <th class="px-6 py-4 text-center">Kursi</th>
                                    <th class="px-6 py-4">Fasilitas Tambahan</th>
                                    <th class="px-6 py-4 text-right">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <?php foreach($daftarTiket as $tiket): if($tiket instanceof TiketReguler): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-slate-900">#<?= $tiket->getIdTiket(); ?></td>
                                    <td class="px-6 py-4 font-semibold"><?= $tiket->getNamaFilm(); ?></td>
                                    <td class="px-6 py-4 text-slate-500"><i class="fa-regular fa-clock mr-1"></i> <?= $tiket->getJadwalTayang(); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-medium"><?= $tiket->getJumlahKursi(); ?> Seat</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full text-xs font-medium border border-blue-100">
                                            <?= $tiket->tampilkanInfoFasilitas(); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">
                                        Rp <?= number_format($tiket->hitungTotalHarga(),0,',','.'); ?>
                                    </td>
                                </tr>
                                <?php endif; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="imax" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden pt-14 -mt-14">
                    <div class="px-6 py-5 border-b border-slate-200 flex items-center gap-3 bg-slate-50/50">
                        <i class="fa-solid fa-vr-cardboard text-amber-500 text-lg"></i>
                        <h2 class="text-lg font-bold text-slate-800">Daftar Tiket: Studio IMAX</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                                    <th class="px-6 py-4">ID Tiket</th>
                                    <th class="px-6 py-4">Nama Film</th>
                                    <th class="px-6 py-4">Jadwal Tayang</th>
                                    <th class="px-6 py-4 text-center">Kursi</th>
                                    <th class="px-6 py-4">Fasilitas Tambahan</th>
                                    <th class="px-6 py-4 text-right">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <?php foreach($daftarTiket as $tiket): if($tiket instanceof TiketIMAX): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-slate-900">#<?= $tiket->getIdTiket(); ?></td>
                                    <td class="px-6 py-4 font-semibold"><?= $tiket->getNamaFilm(); ?></td>
                                    <td class="px-6 py-4 text-slate-500"><i class="fa-regular fa-clock mr-1"></i> <?= $tiket->getJadwalTayang(); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-medium"><?= $tiket->getJumlahKursi(); ?> Seat</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-medium border border-amber-100">
                                            <?= $tiket->tampilkanInfoFasilitas(); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">
                                        Rp <?= number_format($tiket->hitungTotalHarga(),0,',','.'); ?>
                                    </td>
                                </tr>
                                <?php endif; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="velvet" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden pt-14 -mt-14">
                    <div class="px-6 py-5 border-b border-slate-200 flex items-center gap-3 bg-slate-50/50">
                        <i class="fa-solid fa-couch text-rose-500 text-lg"></i>
                        <h2 class="text-lg font-bold text-slate-800">Daftar Tiket: Studio Velvet</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-semibold border-b border-slate-200">
                                    <th class="px-6 py-4">ID Tiket</th>
                                    <th class="px-6 py-4">Nama Film</th>
                                    <th class="px-6 py-4">Jadwal Tayang</th>
                                    <th class="px-6 py-4 text-center">Kursi / Bed</th>
                                    <th class="px-6 py-4">Fasilitas Tambahan</th>
                                    <th class="px-6 py-4 text-right">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <?php foreach($daftarTiket as $tiket): if($tiket instanceof TiketVelvet): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-slate-900">#<?= $tiket->getIdTiket(); ?></td>
                                    <td class="px-6 py-4 font-semibold"><?= $tiket->getNamaFilm(); ?></td>
                                    <td class="px-6 py-4 text-slate-500"><i class="fa-regular fa-clock mr-1"></i> <?= $tiket->getJadwalTayang(); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-medium"><?= $tiket->getJumlahKursi(); ?> Bed</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full text-xs font-medium border border-rose-100">
                                            <?= $tiket->tampilkanInfoFasilitas(); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">
                                        Rp <?= number_format($tiket->hitungTotalHarga(),0,',','.'); ?>
                                    </td>
                                </tr>
                                <?php endif; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <footer class="text-center text-sm text-slate-400 pt-8 pb-4">
                    <p>&copy; <?= date('Y'); ?> CineTick System. All rights reserved.</p>
                </footer>

            </div>
        </main>
    </div>
</body>
</html>