<?php
require_once 'mobil.php';
require_once 'mobilSport.php';

//objek mobil 
$brio = new mobil("Brio", "Honda", 2021);
echo $brio->infoMobil();

//objek mobil sport
$mustang = new mobilSport("Mustang", "Ford", 2022);
echo $mustang->infoMobil();
echo $mustang->aktifkanTurbo();







// $mobil1 = new Mobil("Avanza", "Toyota", 2020);

// //menampilkan data mobil1
// echo "Nama:  $mobil1->nama  <br>";
// echo "Merk:  $mobil1->merk  <br>";
// echo "Warna:  $mobil1->warna  <br>";
// $mobil1->tambahKecepatan();
// echo "<br><br>";


// $mobil2 = new Mobil("Civic", "Honda", 2019);

// //menampilkan data mobil2
// echo "Nama:  $mobil2->nama  <br>";
// echo "Merk:  $mobil2->merk  <br>";
// echo "Warna:  $mobil2->warna  <br>";

// //menampilkan struktur data objek
// //var_dump($mobil1);
// //var_dump($mobil2);

?>