<?php

$data = [
    "nama" => "Latif",
    "umur" => 20,
    "pekerjaan" => "Programmer"
];

// Encode array ke JSON
$jsonData = json_encode($data);

// Tampilkan hasil JSON
echo "= Encode Array Ke Json =\n";
echo "Hasil JSON: " . $jsonData . "\n\n";


?>