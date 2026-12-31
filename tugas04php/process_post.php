<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: tugas_post.php");
    exit;
}

$username = htmlspecialchars($_POST['username'] ?? '-');
$password = htmlspecialchars($_POST['password'] ?? '-');
$matkul   = htmlspecialchars($_POST['matkul'] ?? '-');
$nilai    = (float) ($_POST['nilai'] ?? 0);

// Tentukan Grade & Status Kelulusan
if ($nilai >= 85) {
    $grade = 'A'; $status = 'Lulus'; $warna = '#059669';
} elseif ($nilai >= 75) {
    $grade = 'B'; $status = 'Lulus'; $warna = '#2563eb';
} elseif ($nilai >= 60) {
    $grade = 'C'; $status = 'Lulus'; $warna = '#d97706';
} else {
    $grade = 'D'; $status = 'Tidak Lulus'; $warna = '#dc2626';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Penilaian</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { width: 100%; max-width: 400px; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h2 { text-align: center; color: #1e293b; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-top: 10px; }
        td { padding: 8px 4px; border-bottom: 1px solid #f1f5f9; }
        td.lbl { font-weight: 600; color: #475569; width: 40%; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; color: #fff; font-weight: bold; font-size: 12px; background: <?= $warna ?>; }
        .btn { display: block; text-align: center; margin-top: 20px; padding: 10px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600; }
        .btn:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hasil Penilaian</h2>
        <table>
            <tr><td class="lbl">Username</td><td>: <?= $username ?></td></tr>
            <tr><td class="lbl">Password</td><td>: <?= str_repeat('*', strlen($password)) ?></td></tr>
            <tr><td class="lbl">Mata Kuliah</td><td>: <?= $matkul ?></td></tr>
            <tr><td class="lbl">Nilai</td><td>: <strong><?= $nilai ?></strong> (Grade <?= $grade ?>)</td></tr>
            <tr><td class="lbl">Status</td><td>: <span class="badge"><?= $status ?></span></td></tr>
        </table>
        <a href="tugas_post.php" class="btn">Kembali</a>
    </div>
</body>
</html>
