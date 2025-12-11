<?php
session_start () ;

// Inisialisasi permainan jika belum dimulai
if (!isset ($_SESSION ['target'])) {
    $_SESSION['target'] = rand(1, 100);
    $_SESSION['attempts'] = 0;
    $_SESSION['difficulty'] = 'normal';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Game Cerdas - Tebak Angka</title>
    <link rel="stylesheet" href="../style.css">
<style>
/* Overrides for Tebak Angka page to match main site */
:root{
  --card-width: 420px;
}

body {
  display:flex;
  align-items:center;
  justify-content:center;
  min-height:100vh;
  background: linear-gradient(180deg, var(--bg) 0%, #FBFAFF 100%);
  padding:40px;
  font-family: Poppins, Arial, sans-serif;
}

.card {
  width:var(--card-width);
  max-width:calc(100% - 48px);
  background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
  padding:22px;
  border-radius:14px;
  box-shadow: 0 12px 30px rgba(36,30,50,0.08);
  border:1px solid rgba(147,129,196,0.06);
  text-align:center;
}

.card h1{
  font-size:1.25rem;
  color:#2a2540;
  margin-bottom:6px;
}

.card p{ color:var(--muted); font-weight:600; margin-bottom:14px; }

input[type="number"] {
  padding:10px 12px;
  font-size:16px;
  width:160px;
  text-align:center;
  border-radius:10px;
  border:1px solid rgba(0,0,0,0.06);
  background:#fff;
  outline:none;
}

form { margin:0 auto; }

button {
  padding:10px 22px;
  font-size:16px;
  margin-top:12px;
  background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
  color:#fff;
  border:none;
  border-radius:10px;
  cursor:pointer;
  box-shadow: 0 8px 18px rgba(140,110,200,0.08);
  transition: transform 160ms ease, box-shadow 160ms ease;
}

button:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(38,30,70,0.10); }

button.reset {
  background: #b33 !important;
  box-shadow:none;
  transform:none;
}

.result {
  margin-top:16px;
  font-size:18px;
  color:#2a2540;
  font-weight:700;
}

/* small screens */
@media (max-width:520px){
  body { padding:18px; }
  .card { padding:16px; border-radius:12px; }
  input[type="number"] { width:120px; }
}
</style>
</head>
<body>
    <div class="card">
        <h1>Game Cerdas - Tebak Angka</h1>
        <p>Tebak angka antara <b>1 - 100</b></p>

        <form action="process.php" method="post">
            <input type="number" name="guess" min="1" max="100" required autofocus>
            <br>
            <button type="submit">Tebak!</button>
        </form>

        <form action="reset.php" method="post">
            <button type="submit" style="background:#b33; margin-top:10px;">Reset Game</button>
        </form>

        <?php if (isset ($_SESSION ['message'])): ?>
            <div class="result"><?= $_SESSION ['message']?></div>
        <?php endif; ?>
    </div>
</body>
</html>