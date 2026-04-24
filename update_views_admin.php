<?php

$dirs = ['resources/views/admin', 'resources/views/siswa'];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            $origContent = $content;

            // Update route & extends
            $content = str_replace("layouts.petugas", "layouts.admin", $content);
            $content = str_replace("route('petugas.", "route('admin.", $content);
            $content = str_replace("/petugas/", "/admin/", $content);
            
            // Text changes
            $content = str_replace("petugas", "admin", $content);
            $content = str_replace("Petugas", "Admin", $content);
            
            if ($content !== $origContent) {
                file_put_contents($file->getPathname(), $content);
                echo "Updated: " . $file->getPathname() . "\n";
            }
        }
    }
}

// Update PDF views just in case
$pdfDirs = ['resources/views/pdf'];
foreach ($pdfDirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            $origContent = $content;
            $content = str_replace("petugas", "admin", $content);
            $content = str_replace("Petugas", "Admin", $content);
            if ($content !== $origContent) {
                file_put_contents($file->getPathname(), $content);
                echo "Updated: " . $file->getPathname() . "\n";
            }
        }
    }
}

echo "Done updating views.\n";
