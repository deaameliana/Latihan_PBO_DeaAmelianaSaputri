<?php

require_once "Tiket.php";

class TiketReguler extends Tiket
{
    private $tipeAudio;
    private $lokasiBaris;

    public function __construct(
        $id_tiket,
        $nama_film,
        $jadwal_tayang,
        $jumlah_kursi,
        $hargaDasarTiket,
        $tipeAudio,
        $lokasiBaris
    ) {
        parent::__construct(
            $id_tiket,
            $nama_film,
            $jadwal_tayang,
            $jumlah_kursi,
            $hargaDasarTiket
        );

        $this->tipeAudio = $tipeAudio;
        $this->lokasiBaris = $lokasiBaris;
    }

    public function hitungTotalHarga()
    {
        return $this->hargaDasarTiket;
    }

    public function tampilkanInfoFasilitas()
    {
        return "Tipe Audio: {$this->tipeAudio}, Lokasi Baris: {$this->lokasiBaris}";
    }
}
?>