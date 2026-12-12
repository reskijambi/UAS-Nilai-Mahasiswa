
<?php

class Mahasiswa {
    private $nama;
    private $nim;
    private $tugas;
    private $uts;
    private $uas;

    // CONSTRUCTOR
    public function __construct($nama, $nim, $tugas, $uts, $uas) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->tugas = $tugas;
        $this->uts = $uts;
        $this->uas = $uas;
    }

    // METHOD 1: Menghitung nilai akhir
    public function hitungNilai() {
        return ($this->tugas * 0.30) +
               ($this->uts * 0.30) +
               ($this->uas * 0.40);
    }

    // METHOD 2: Menentukan grade menggunakan switch-case
    public function getGrade() {
        $nilai = $this->hitungNilai();

        switch (true) {
            case ($nilai >= 85):
                return "A";

            case ($nilai >= 75):
                return "B";

            case ($nilai >= 65):
                return "C";

            case ($nilai >= 50):
                return "D";

            default:
                return "E";
        }
    }

    // METHOD 3: Menentukan status kelulusan
    public function getStatus() {
        if ($this->hitungNilai() >= 65) {
            return "Lulus";
        } else {
            return "Tidak Lulus";
        }
    }

    // METHOD 4: Mengambil seluruh data mahasiswa
    public function getData() {
        return [
            "nama" => $this->nama,
            "nim" => $this->nim,
            "tugas" => $this->tugas,
            "uts" => $this->uts,
            "uas" => $this->uas,
            "nilai" => $this->hitungNilai(),
            "grade" => $this->getGrade(),
            "status" => $this->getStatus()
        ];
    }
}
