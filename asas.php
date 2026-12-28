<?php
const LULUS = 50; // pemalar

$markah = [78, 45, 90]; // array berindeks
$pelajar = ['nama' => 'Aisyah', 'aktif' => true]; // array bersekutu

var_dump('5' == 5); // nilai sahaja
var_dump('5' === 5); // asalnya ===

echo "<h1>Keputusan {$pelajar['nama']}</h1>";

foreach ($markah as $i => $m) {
    $gred = $m >= LULUS ? 'Lulus' : 'Gagal';
    echo 'Ujian ' . ($i + 1) . ": $m ($gred)<br>";
}

// Mengikut nilai: pemboleh ubah asal kekal
function tambah(int $n, int $bonus = 5): int
{
    return $n + $bonus;
}

// & dah dibuang, jadi ni pun hantar salinan je
function naikkan(int &$n, int $bonus = 5): void
{
    $n += $bonus;
}

$a = 70;
echo 'tambah(): ' . tambah($a) . ", a = $a<br>";
naikkan($a);
echo "naikkan(): a = $a<br>";