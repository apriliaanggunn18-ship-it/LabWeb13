<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<hr>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$m1 = new Mahasiswa("312510111", "Aprilia", "Teknik Informatika");
$m2 = new Mahasiswa("312510112", "Nadia", "Sistem Informasi");
$m3 = new Mahasiswa("312510113", "Rani", "Manajemen Informatika");

$m1->tampilkanData();
$m2->tampilkanData();
$m3->ubahProgramStudi("Teknik Informatika");
$m3->tampilkanData();
