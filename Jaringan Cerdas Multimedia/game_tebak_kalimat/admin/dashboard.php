<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

include '../koneksi.php';

// CREATE (Tambah)
if (isset($_POST['tambah'])) {
    $teks = mysqli_real_escape_string($conn, $_POST['teks']);
    if (!empty($teks)) {
        mysqli_query($conn, "INSERT INTO kalimat (teks) VALUES ('$teks')");
        $msg = "✅ Kalimat berhasil ditambahkan!";
    }
}

// READ
$data = mysqli_query($conn, "SELECT * FROM kalimat ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../../style.css">
    <style>
        body {
            font-family: Poppins, Arial, sans-serif;
            min-height:100vh;
            background: linear-gradient(180deg, var(--bg) 0%, #FBFAFF 100%);
            margin:0;
            padding:24px;
        }

        .page-wrap {
            max-width:1100px;
            margin: 0 auto;
            padding: 28px 20px;
        }

        .card {
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
            padding:22px;
            border-radius:14px;
            box-shadow: 0 12px 30px rgba(36,30,50,0.06);
            border:1px solid rgba(147,129,196,0.06);
        }

        .card-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:16px;
        }

        h2 {
            color:#2a2540;
            font-size:1.25rem;
            margin:0;
        }

        .logout-btn {
            padding:8px 14px;
            border-radius:10px;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            text-decoration:none;
            font-weight:700;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
        }

        .logout-btn:hover { transform: translateY(-2px); }

        .msg {
            color:#28a745;
            font-weight:700;
            padding:10px;
            background:rgba(40,165,69,0.08);
            border:1px solid rgba(40,165,69,0.2);
            border-radius:8px;
            margin-bottom:12px;
        }

        .form-group {
            margin-bottom:12px;
        }

        textarea {
            width:100%;
            max-width:100%;
            padding:10px 12px;
            font-family: Poppins, Arial, sans-serif;
            border-radius:10px;
            border:1px solid rgba(0,0,0,0.06);
            font-size:1rem;
            resize:vertical;
            min-height:80px;
            outline:none;
        }

        .btn-submit {
            padding:10px 18px;
            border-radius:10px;
            border:none;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
        }

        .btn-submit:hover { transform: translateY(-3px); }

        h3 {
            color:#2a2540;
            margin-top:20px;
            margin-bottom:12px;
            font-size:1.1rem;
        }

        table {
            width:100%;
            border-collapse:collapse;
            background:#f8f9fa;
            border-radius:10px;
            overflow:hidden;
        }

        th, td {
            padding:12px;
            text-align:left;
            border-bottom:1px solid rgba(0,0,0,0.04);
            color:#2a2540;
        }

        th {
            background: rgba(184,156,255,0.08);
            font-weight:700;
            color:var(--soft-purple-2);
        }

        tr:hover { background:rgba(255,255,255,0.8); }

        a {
            text-decoration:none;
            color:var(--soft-purple-2);
            font-weight:700;
        }

        a:hover { text-decoration:underline; }

        .action-links {
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        @media (max-width:520px) {
            .page-wrap { padding:12px; }
            .card { padding:16px; }
            textarea { min-height:60px; }
            table { font-size:0.9rem; }
            th, td { padding:8px; }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="card">
            <div class="card-header">
                <h2>🗒️ Dashboard Admin</h2>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>

            <?php if(isset($msg)): ?>
                <div class="msg"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <textarea name="teks" placeholder="Tulis kalimat baru di sini..." required></textarea>
                </div>
                <button type="submit" name="tambah" class="btn-submit">➕ Tambah Kalimat</button>
            </form>

            <h3>Daftar Kalimat</h3>
            <table role="grid" aria-label="Daftar Kalimat">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kalimat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['teks']) ?></td>
                            <td>
                                <div class="action-links">
                                    <a href="edit.php?id=<?= $row['id'] ?>">✏️ Edit</a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus kalimat ini?')">🗑️ Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>