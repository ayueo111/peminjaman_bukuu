<?php
$path = 'routes/web.php';
$content = file_get_contents($path);

// Ubah penggunaan PetugasController menjadi AdminTransactionController
$content = str_replace('use App\Http\Controllers\PetugasController;', 'use App\Http\Controllers\AdminTransactionController;', $content);
$content = str_replace('PetugasController::class', 'AdminTransactionController::class', $content);

// Ubah URL /petugas/ menjadi /admin/
$content = str_replace("'/petugas/", "'/admin/", $content);

// Ubah route names petugas. menjadi admin.
$content = str_replace("name('petugas.", "name('admin.", $content);

file_put_contents($path, $content);
echo "Updated routes/web.php\n";
