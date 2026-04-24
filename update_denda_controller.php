<?php
$path = 'app/Http/Controllers/DendaPaymentController.php';
$content = file_get_contents($path);

// Ubah auth()->user()->role === 'petugas' menjadi 'admin'
$content = str_replace("role !== 'petugas'", "role !== 'admin'", $content);
$content = str_replace("role === 'petugas'", "role === 'admin'", $content);

// Ubah redirect dan route
$content = str_replace("route('petugas.", "route('admin.", $content);
$content = str_replace("view('petugas.", "view('admin.", $content);

// Ubah pencatatan log
$content = str_replace("'Petugas memverifikasi", "'Admin memverifikasi", $content);
$content = str_replace("'Petugas menolak", "'Admin menolak", $content);

file_put_contents($path, $content);
echo "Updated DendaPaymentController.php\n";
