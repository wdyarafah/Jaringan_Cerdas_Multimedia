<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "1234") {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../../style.css">
    <style>
        :root { --card-width: 420px; }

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
            margin: 0 0 12px;
            color:#2a2540;
            font-size:1.1rem;
        }

        form { display:flex; flex-direction:column; gap:10px; align-items:center; margin-top:8px; }

        input[type="text"], input[type="password"] {
            width:100%;
            max-width:320px;
            padding:10px 12px;
            border-radius:10px;
            border:1px solid rgba(0,0,0,0.06);
            font-size:1rem;
            outline:none;
        }

        button[type="submit"] {
            padding:10px 18px;
            border-radius:10px;
            border:none;
            cursor:pointer;
            font-weight:700;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
        }

        .error {
            color:#b33;
            margin-top:8px;
            font-weight:700;
        }

        .links {
            margin-top:12px;
            display:flex;
            gap:10px;
            justify-content:center;
            flex-wrap:wrap;
        }

        .link-btn {
            background:#eee;
            color:#222;
            padding:8px 12px;
            border-radius:8px;
            text-decoration:none;
            font-weight:700;
        }

        @media (max-width:520px) {
            .card { padding:16px; border-radius:12px; width:100%; }
            input[type="text"], input[type="password"] { max-width:100%; }
        }
    </style>
</head>
<body>
    <div class="card" role="main" aria-labelledby="login-title">
        <h2 id="login-title">🔑 Login Admin</h2>

        <form method="post" aria-describedby="login-desc">
            <input type="text" name="username" placeholder="Username" required aria-label="Username">
            <input type="password" name="password" placeholder="Password" required aria-label="Password">
            <button type="submit" name="login">Masuk</button>
        </form>

        <?php if(isset($error)): ?>
            <div class="error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="links">
            <a class="link-btn" href="../index.php">← Kembali ke Player</a>
        </div>
    </div>
</body>
</html>