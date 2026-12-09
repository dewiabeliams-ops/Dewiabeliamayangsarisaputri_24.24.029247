<?php
// LAB 10 — Dari class diagram ke kode (agregasi)
// Diagram: Kelas "1" ◇—— "0..*" Siswa
// Spesifikasi:
//  - Siswa(string $nis, string $nama), getNama(): string
//  - Kelas(string $nama): tambahSiswa(Siswa $s): void, jumlahSiswa(): int, daftarNama(): array
// Kirim juga tautan file diagram (.png/.drawio) kelompok di kolom tautan.

class Siswa
{
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

}

class Kelas
{
    private string $nama;
    /** @var Siswa[] */
    private array $daftarSiswa = [];

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    public function daftarNama(): array
    {
        $hasil = [];
        foreach ($this->daftarSiswa as $siswa) {
            $hasil[] = $siswa->getNama();
        }
        return $hasil;
    }
}
