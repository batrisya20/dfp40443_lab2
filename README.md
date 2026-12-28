# DFP40443 MK02: Bahagian 3 (Latihan Formatif)

## Soalan 1: include dan require

Jika fail `config.php` terpadam, `include` hanya memaparkan amaran (Warning) dan skrip diteruskan. Namun, pemalar `APP_NAME` dan `APP_VERSION` tidak wujud, jadi skrip akhirnya terhenti dengan ralat "Undefined constant". Sebaliknya, `require` terus menghentikan skrip dengan ralat maut (Fatal error). Oleh itu, `require` lebih sesuai untuk fail penting seperti `config.php`.

## Soalan 2: Purata markah

```php
<?php
$pelajar = [
    ['nama' => 'Ali', 'markah' => 70],
    ['nama' => 'Mei', 'markah' => 85],
    ['nama' => 'Devi', 'markah' => 91],
];

$jumlah = 0;
foreach ($pelajar as $p) {
    $jumlah += $p['markah'];
}
$purata = $jumlah / count($pelajar);

echo "Purata markah: " . number_format($purata, 2);
```

Output: Purata markah: 82.00

## Soalan 3: Langkah Git yang tertinggal

Pelajar tersebut tertinggal langkah `git commit -m "mesej"`. Arahan `git add .` hanya memilih fail untuk dirakam, manakala `git push` hanya menghantar perubahan yang telah di-commit ke GitHub.