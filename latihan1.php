<?php

// Interface (Parent)
interface BangunDatar {
    public function hitungLuas();
}

// Class Persegi
class Persegi implements BangunDatar {
    private $sisi;

    public function __construct($sisi){
        $this->sisi = $sisi;
    }

    public function hitungLuas(){
        return $this->sisi * $this->sisi;
    }
}

// Class Lingkaran
class Lingkaran implements BangunDatar {
    private $jari;

    public function __construct($jari){
        $this->jari = $jari;
    }

    public function hitungLuas(){
        return 3.14 * $this->jari * $this->jari;
    }
}

// Class Segitiga
class Segitiga implements BangunDatar {
    private $alas;
    private $tinggi;

    public function __construct($alas, $tinggi){
        $this->alas = $alas;
        $this->tinggi = $tinggi;
    }

    public function hitungLuas(){
        return 0.5 * $this->alas * $this->tinggi;
    }
}

// Pemanggilan Object
$persegi = new Persegi(4);
$lingkaran = new Lingkaran(7);
$segitiga = new Segitiga(6,8);

// Output
echo "Luas Persegi : " . $persegi->hitungLuas();
echo "<br>";

echo "Luas Lingkaran : " . $lingkaran->hitungLuas();
echo "<br>";

echo "Luas Segitiga : " . $segitiga->hitungLuas();

?>