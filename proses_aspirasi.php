<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = !empty($_POST['nama']) ? $_POST['nama'] : 'Anonim';
    $fakultas = $_POST['fakultas'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'];

    $stmt = $conn->prepare("INSERT INTO aspirasi (nama, fakultas, judul, isi, kategori) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $fakultas, $judul, $isi, $kategori);

    if ($stmt->execute()) {
        header("Location: index.html?status=success");
    } else {
        header("Location: index.html?status=error");
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: index.html");
}
?>