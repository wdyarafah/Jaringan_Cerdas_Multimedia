<?php
include 'koneksi.php';

// Ambil kalimat acak dari database
$query = "SELECT * FROM kalimat ORDER BY RAND() LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
$kalimat_asli = strtoupper($data['teks']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Game Tebak Kalimat (3 Kesempatan)</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        :root { --card-width: 720px; }

        body {
            font-family: Poppins, Arial, sans-serif;
            min-height:100vh;
            background: linear-gradient(180deg, var(--bg) 0%, #FBFAFF 100%);
            margin:0;
            padding:24px;
            display:flex;
            flex-direction:column;
            align-items:center;
        }

        .page-wrap {
            width:100%;
            max-width:1100px;
            margin: 18px auto;
            padding: 18px;
        }

        .card {
            width:var(--card-width);
            max-width:calc(100% - 32px);
            margin: 0 auto;
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
            padding:22px;
            border-radius:14px;
            box-shadow: 0 12px 30px rgba(36,30,50,0.06);
            border:1px solid rgba(147,129,196,0.06);
            position:relative;
            text-align:center;
        }

        .card-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:8px;
        }

        .brand { font-weight:700; color:var(--soft-purple-2); text-decoration:none; }

        .admin-btn {
            padding:8px 12px;
            border-radius:10px;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            text-decoration:none;
            font-weight:700;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
        }

        .title {
            font-size:1.1rem;
            color:#2a2540;
            margin:6px 0 10px;
        }

        .lead { color:var(--muted); margin-bottom:12px; font-weight:600; }

        .kalimat {
            font-size:28px;
            letter-spacing: 8px;
            margin-bottom: 18px;
            color:#2a2540;
            word-break:break-word;
        }

        #keyboard { display:flex; flex-wrap:wrap; gap:8px; justify-content:center; margin:12px 0; }
        #keyboard button {
            padding:10px 12px;
            border:none;
            border-radius:8px;
            background:#f3f3f3;
            cursor:pointer;
            font-weight:700;
            min-width:40px;
        }
        #keyboard button.correct { background:linear-gradient(90deg, #6ee7b7, #28a745); color:#fff; }
        #keyboard button.wrong { background:linear-gradient(90deg, #ff9999, #dc3545); color:#fff; }

        #nyawa { font-size:20px; margin-bottom: 12px; color:#2a2540; }
        #hasil { font-size:18px; margin-top:14px; font-weight:700; color:#2a2540; }

        .controls { display:flex; gap:10px; justify-content:center; margin-top:14px; }
        .btn-primary {
            padding:10px 16px;
            border-radius:10px;
            border:none;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
        }

        @media (max-width:520px){
            .card { width:100%; padding:16px; border-radius:12px; }
            .kalimat { font-size:20px; letter-spacing:6px; }
            #keyboard button { padding:8px 10px; min-width:34px; }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="card" role="main">
            <div class="card-header">
                <a class="brand" href="../index.html">Jaringan Cerdas Multimedia</a>
                <a class="admin-btn" href="../game_tebak_kalimat/admin/index.php" aria-label="Login Admin">Login Admin</a>
            </div>

            <div class="title">🎯 Tebak Kalimat Per Huruf</div>
            <div class="lead">Tebak huruf satu per satu. Kamu hanya punya <b>3 kesempatan</b> untuk salah.</div>

            <div id="nyawa"> ❤️❤️❤️ </div>
            <div id="kalimat" class="kalimat"></div>
            <div id="keyboard" aria-label="Keyboard huruf"></div>
            <div id="hasil" role="status"></div>

            <div class="controls">
                <button class="btn-primary" onclick="location.reload()">🔁 Main Lagi</button>
            </div>
        </div>
    </div>

<script>
// INISIALISASI
const kalimatAsli = <?= json_encode($kalimat_asli) ?>; // aman untuk string JS
let tampil = kalimatAsli.replace(/[A-Z]/g, '_'); // sembunyikan huruf
let salah = 0;
let nyawaMaks = 3;
document.getElementById('kalimat').textContent = tampil;
updateNyawa();

// BUAT KEYBOARD
const keyboard = document.getElementById('keyboard');
const huruf = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
for (let i = 0; i < huruf.length; i++) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = huruf[i];
    btn.onclick = () => tebakHuruf(btn, huruf[i]);
    keyboard.appendChild(btn);
}

// FUNGSI UPDATE NYAWA
function updateNyawa() {
    let hearts = '';
    for (let i = 0; i < Math.max(0, nyawaMaks - salah); i++) hearts += '❤️';
    for (let i = 0; i < Math.max(0, salah); i++) hearts += '🖤';
    document.getElementById('nyawa').innerHTML = hearts;
}

// FUNGSI TEBAK HURUF
function tebakHuruf(btn, huruf) {
    btn.disabled = true;
    let benar = false;
    let tampilBaru = '';

    for (let i = 0; i < kalimatAsli.length; i++) {
        if (kalimatAsli[i] === huruf) {
            tampilBaru += huruf;
            benar = true;
        } else {
            // ambil karakter sebelumnya dari 'tampil' (underscore, spasi, atau huruf yang sudah ditebak)
            tampilBaru += tampil[i];
        }
    }

    tampil = tampilBaru;
    document.getElementById('kalimat').textContent = tampil;

    if (benar) {
        btn.classList.add('correct');
    } else {
        btn.classList.add('wrong');
        salah++;
        updateNyawa();
    }

    // CEK KEMENANGAN
    if (tampil.indexOf('_') === -1) {
        document.getElementById('hasil').innerHTML =
            "🎉 <span style='color:green;'>Selamat! Kamu berhasil menebak kalimatnya!</span><br><br><b>" +
            kalimatAsli + "</b>";
        nonaktifkanKeyboard();
    }

    // CEK KEKALAHAN
    if (salah >= nyawaMaks) {
        document.getElementById('hasil').innerHTML =
            "💀 <span style='color:red;'>Kamu kehabisan kesempatan!</span><br><br>Kalimat yang benar adalah:<br><b>" +
            kalimatAsli + "</b>";
        nonaktifkanKeyboard();
    }
}

// NONAKTIFKAN SEMUA TOMBOL
function nonaktifkanKeyboard() {
    const allBtns = document.querySelectorAll('#keyboard button'); // perbaikan selector
    allBtns.forEach(b => b.disabled = true);
}
</script>
</body>
</html>