<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Penilaian Mahasantri</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { width: 100%; max-width: 400px; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h2 { text-align: center; color: #2563eb; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
        label { display: block; margin-top: 14px; font-weight: 600; font-size: 14px; color: #334155; }
        input[type="text"], input[type="password"], input[type="number"], select {
            width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px;
        }
        button { width: 100%; margin-top: 22px; padding: 12px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Penilaian Mahasantri</h2>
        <form action="proses_post.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>

            <label for="matkul">Mata Kuliah</label>
            <select id="matkul" name="matkul" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <option value="Digital Marketing">Digital Marketing</option>
                <option value="Pengembangan Perangkat Lunak">Pengembangan Perangkat Lunak</option>
            </select>

            <label for="nilai">Nilai</label>
            <input type="number" id="nilai" name="nilai" min="0" max="100" placeholder="0 - 100" required>

            <button type="submit">Proses</button>
        </form>
    </div>
</body>
</html>
