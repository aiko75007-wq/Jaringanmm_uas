<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $namaFileAsli = $_FILES['gambar']['name'];
    $tmpName      = $_FILES['gambar']['tmp_name'];
    $namaFileBaru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($namaFileAsli));

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    if (move_uploaded_file($tmpName, 'uploads/' . $namaFileBaru)) {
        $query = "INSERT INTO items (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$namaFileBaru')";
        if (mysqli_query($conn, $query)) {
            header("Location: list.php?msg=uploaded");
            exit;
        } else {
            echo "Error database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal mengupload file. Cek ukuran file (default XAMPP maks 40MB) atau folder uploads.";
    }
}
?>