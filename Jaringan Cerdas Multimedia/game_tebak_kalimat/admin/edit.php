<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kalimat WHERE id=$id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}

// UPDATE
if (isset($_POST['update'])) {
    $teks = mysqli_real_escape_string($conn, $_POST['teks']);
    mysqli_query($conn, "UPDATE kalimat SET teks='$teks' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kalimat</title>
    <link rel="stylesheet" href="../../style.css">
    <style>
        :root { --card-width: 600px; }

        body {
            font-family: Poppins, Arial, sans-serif;
            min-height:100vh;
            background: linear-gradient(180deg, var(--bg) 0%, #FBFAFF 100%);
            margin:0;
            padding:24px;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .card {
            width:var(--card-width);
            max-width:calc(100% - 32px);
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
            padding:22px;
            border-radius:14px;
            box-shadow: 0 12px 30px rgba(36,30,50,0.06);
            border:1px solid rgba(147,129,196,0.06);
            text-align:center;
        }

        h2 {
            color:#2a2540;
            font-size:1.1rem;
            margin:0 0 16px;
        }

        form {
            display:flex;
            flex-direction:column;
            gap:10px;
        }

        textarea {
            width:100%;
            padding:10px 12px;
            font-family: Poppins, Arial, sans-serif;
            border-radius:10px;
            border:1px solid rgba(0,0,0,0.06);
            font-size:1rem;
            resize:vertical;
            min-height:100px;
            outline:none;
        }

        .form-actions {
            display:flex;
            gap:10px;
            justify-content:center;
            flex-wrap:wrap;
            margin-top:8px;
        }

        button {
            padding:10px 18px;
            border-radius:10px;
            border:none;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        button:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(38,30,70,0.10); }

        .link-back {
            padding:10px 14px;
            border-radius:10px;
            background:#eee;
            color:#222;
            text-decoration:none;
            font-weight:700;
        }

        .link-back:hover { background:#ddd; text-decoration:underline; }

        @media (max-width:520px) {
            .card { width:100%; padding:16px; border-radius:12px; }
            textarea { min-height:80px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>✏️ Edit Kalimat</h2>

        <form method="post" aria-label="Form edit kalimat">
            <textarea name="teks" placeholder="Edit kalimat di sini..." required><?= htmlspecialchars($data['teks']) ?></textarea>

            <div class="form-actions">
                <button type="submit" name="update">💾 Simpan Perubahan</button>
                <a class="link-back" href="dashboard.php">⟵ Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>