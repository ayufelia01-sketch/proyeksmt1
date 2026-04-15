<?php
// Interface
interface Operasi {
    public function jalan();
    public function berhenti();
}

// Astact Class
abstract class Kendaraan {
    protected $nama;
    protected $kapasitas;
    protected $penumpang = 0;

    public function __construct($nama, $kapasitas) {
        if ($kapasitas <= 0) {
            throw new Exception("Kapasitas tidak valid!");
        }
        $this->nama = $nama;
        $this->kapasitas = $kapasitas;
    }

    abstract public function info();

    public function tambahPenumpang($jumlah) {
        try {
            if ($jumlah <= 0) {
                throw new Exception("Jumlah penumpang harus lebih dari 0!");
            }

            if ($this->penumpang + $jumlah > $this->kapasitas) {
                throw new Exception("Kapasitas melebihi batas!");
            }

            $this->penumpang += $jumlah;
            echo "Penumpang naik sebanyak $jumlah orang<br>";

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "<br>";
        }
    }
}

// Clas Bus
class Bus extends Kendaraan implements Operasi {

    public function info() {
        return "Bus: $this->nama | Kapasitas: $this->kapasitas | Penumpang: $this->penumpang";
    }

    public function jalan() {
        return "Bus $this->nama sedang berjalan...";
    }

    public function berhenti() {
        return "Bus $this->nama berhenti.";
    }
}

// Class Angkot
class Angkot extends Kendaraan implements Operasi {

    public function info() {
        return "Angkot: $this->nama | Kapasitas: $this->kapasitas | Penumpang: $this->penumpang";
    }

    public function jalan() {
        return "Angkot $this->nama jalan pelan sambil ngetem...";
    }

    public function berhenti() {
        return "Angkot $this->nama berhenti nunggu penumpang.";
    }
}

try {
    // Bus
    $bus = new Bus("Trans Kota", 30);
    echo $bus->info() . "<br>";
    echo $bus->jalan() . "<br>";
    $bus->tambahPenumpang(20);
    echo $bus->info() . "<br>";
    $bus->tambahPenumpang(15); // error
    echo $bus->berhenti() . "<br><br>";

    // Angkot
    $angkot = new Angkot("Angkot 07", 10);
    echo $angkot->info() . "<br>";
    echo $angkot->jalan() . "<br>";
    $angkot->tambahPenumpang(8);
    echo $angkot->info() . "<br>";
    $angkot->tambahPenumpang(5); // error
    echo $angkot->berhenti() . "<br>";

} catch (Exception $e) {
    echo "Kesalahan: " . $e->getMessage();
}
?>