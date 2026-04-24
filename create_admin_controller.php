<?php
$path = 'app/Http/Controllers/PetugasController.php';
$content = file_get_contents($path);

// Ubah nama class
$content = str_replace('class PetugasController', 'class AdminTransactionController', $content);

// Ubah route / view petugas -> admin
$content = str_replace("'petugas.", "'admin.", $content);
$content = str_replace('route(\'petugas.', 'route(\'admin.', $content);
$content = str_replace('view(\'petugas.', 'view(\'admin.', $content);
$content = str_replace('/petugas/', '/admin/', $content);

file_put_contents('app/Http/Controllers/AdminTransactionController.php', $content);
echo "Created AdminTransactionController.php\n";
