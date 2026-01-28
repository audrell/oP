<?php
echo "<h4>5.	Buat sebuah program PHP untuk menentukan sisa hasil bagi dari bilangan 19 dibagi 4?</h4>";
$a = 19;
$b = 4;
$c = $a % $b;
echo "$a % $b = $c";
echo "<br/>";
echo "<hr/>";

echo "<h4>6.	Diketahui tiga buah variabel:
a bernilai 10
b bernilai 5
c bernilai 2
Buat program PHP untuk menghitung hasil dari operasi:
a + b × c </h4>";
$l = 10;
$o = 5;
$v = 2;
$e = $l + $o * $v;
echo "$l + $o x $v = $e";
echo "<br/>";
echo "<hr/>";

echo "<h4>7.	Buat sebuah program PHP untuk menghitung nilai rata-rata dari tiga bilangan, yaitu 8, 12, dan 16.</h4>";
$a = 8;
$b = 12; 
$c = 16;
$d = $a + $b + $c;
$e = $d / 3;
echo "$a + $b + $c = $d <br/>";
echo "$d / 3 = $e";
echo "<br/>";
echo "<hr/>";


echo "<h4>8.	Buat sebuah program PHP untuk menentukan apakah bilangan 20 termasuk bilangan genap atau ganjil menggunakan operator aritmatika.</h4>";

$hasil = 20;
if ($hasil %2 ==0) {
    echo " jawabannya adalah genap";
 }else {
    echo " jawabannya adalah ganjil";
 }


