<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | BEM Aspirasi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(15,23,42,0.9);
            border-radius: 24px;
            overflow: hidden;
        }
        .admin-table th, .admin-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #334155;
        }
        .admin-table th {
            background: #4f46e5;
        }
        .delete-btn {
            background: #dc2626;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            text-decoration: none;
            color: white;
            font-size: 0.8rem;
        }
        .detail-card {
            background: #1e293b;
            padding: 1rem;
            border-radius: 16px;
            margin-top: 0.5rem;
        }
        h2 { margin: 1rem 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>📋 Dashboard Admin BEM</h1>
    <p>Semua aspirasi mahasiswa tersimpan di database MySQL</p>
    
    <?php
    $result = $conn->query("SELECT * FROM aspirasi ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
        echo '<table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Nama</th><th>Fakultas</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead><tbody>';
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['nama']) . "</td>
                    <td>" . htmlspecialchars($row['fakultas']) . "</td>
                    <td>" . htmlspecialchars($row['judul']) . "</td>
                    <td>{$row['kategori']}</td>
                    <td>{$row['created_at']}</td>
                    <td>
                        <button onclick='showDetail({$row['id']}, \"" . addslashes($row['isi']) . "\")' style='background:#4f46e5; border:none; padding:5px 10px; border-radius:8px; color:white; cursor:pointer;'>Detail</button>
                        <a href='hapus_aspirasi.php?id={$row['id']}' class='delete-btn' onclick=\"return confirm('Hapus aspirasi?')\">Hapus</a>
                    </td>
                  </tr>";
        }
        echo '</tbody></table>';
    } else {
        echo "<p style='padding:2rem; text-align:center'>✨ Belum ada aspirasi yang masuk.</p>";
    }
    $conn->close();
    ?>
    <div id="detailModal" style="display:none; position:fixed; top:20%; left:10%; right:10%; background:#0f172a; border-radius:24px; padding:2rem; z-index:1000; border:1px solid #818cf8;">
        <h3>Detail Aspirasi</h3>
        <p id="detailText"></p>
        <button onclick="document.getElementById('detailModal').style.display='none'" style="margin-top:1rem; background:#ef4444; padding:0.5rem 1rem; border:none; border-radius:12px; color:white;">Tutup</button>
    </div>
    <div style="margin-top:2rem; text-align:center"><a href="index.html" style="color:#818cf8">← Kembali ke Halaman Aspirasi</a></div>
</div>
<script>
function showDetail(id, isi) {
    document.getElementById('detailText').innerHTML = "<strong>ID Aspirasi:</strong> " + id + "<br><strong>Isi:</strong><br>" + isi;
    document.getElementById('detailModal').style.display = 'block';
}
</script>
</body>
</html>