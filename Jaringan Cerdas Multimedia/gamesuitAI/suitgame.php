<?php
// 1. MEMULAI SESI
session_start();

// Pilihan yang Tersedia
$choices = [
    'batu' => 'Batu',
    'kertas' => 'Kertas',
    'gunting' => 'Gunting'
];

// 2. LOGIKA INISIALISASI & RESET SKOR
if (!isset($_SESSION['player_score']) || isset($_POST['reset'])) {
    $_SESSION['player_score'] = 0;
    $_SESSION['computer_score'] = 0;
    $_SESSION['round_message'] = "Pilih Batu, Kertas, atau Gunting untuk memulai!";
    $_SESSION['player_choice'] = '';
    $_SESSION['computer_choice'] = '';
}

$player_score = $_SESSION['player_score'];
$computer_score = $_SESSION['computer_score'];
$round_message = $_SESSION['round_message'];
$player_choice_display = $_SESSION['player_choice'];
$computer_choice_display = $_SESSION['computer_choice'];

// 3. FUNGSI UNTUK MENENTUKAN PEMENANG
function determine_winner($player, $computer) {
    if ($player === $computer) {
        return 'seri';
    }
    
    // Aturan Suit: Batu > Gunting, Gunting > Kertas, Kertas > Batu
    if (
        ($player === 'batu' && $computer === 'gunting') ||
        ($player === 'gunting' && $computer === 'kertas') ||
        ($player === 'kertas' && $computer === 'batu')
    ) {
        return 'pemain';
    } else {
        return 'komputer';
    }
}

// 4. LOGIKA PEMROSESAN PILIHAN
if (isset($_POST['choice'])) {
    $player_raw_choice = strtolower($_POST['choice']);
    
    // Pastikan pilihan valid
    if (!array_key_exists($player_raw_choice, $choices)) {
        $_SESSION['round_message'] = "Pilihan tidak valid.";
    } else {
        // Pilihan Komputer (acak dari array keys)
        $computer_raw_choice = array_rand($choices);
        
        // Tentukan pemenang
        $winner = determine_winner($player_raw_choice, $computer_raw_choice);
        
        // Simpan tampilan untuk sesi ini
        $_SESSION['player_choice'] = $choices[$player_raw_choice];
        $_SESSION['computer_choice'] = $choices[$computer_raw_choice];
        
        // Perbarui Skor dan Pesan
        if ($winner === 'pemain') {
            $_SESSION['player_score']++;
            $_SESSION['round_message'] = "Anda Menang! {$choices[$player_raw_choice]} mengalahkan {$choices[$computer_raw_choice]}.";
        } elseif ($winner === 'komputer') {
            $_SESSION['computer_score']++;
            $_SESSION['round_message'] = "Anda Kalah. {$choices[$computer_raw_choice]} mengalahkan {$choices[$player_raw_choice]}.";
        } else {
            $_SESSION['round_message'] = "Seri! Anda berdua memilih {$choices[$player_raw_choice]}.";
        }
        
        // Perbarui variabel tampilan
        $player_score = $_SESSION['player_score'];
        $computer_score = $_SESSION['computer_score'];
        $round_message = $_SESSION['round_message'];
        $player_choice_display = $_SESSION['player_choice'];
        $computer_choice_display = $_SESSION['computer_choice'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Cerdas Batu Kertas Gunting</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: Poppins, Arial, sans-serif;
            min-height:100vh;
            background: linear-gradient(180deg, var(--bg) 0%, #FBFAFF 100%);
            display:flex;
            flex-direction:column;
            align-items:center;
            margin:0;
            padding:24px;
        }

        .page-wrap {
            flex:1;
            display:flex;
            justify-content:center;
            width:100%;
            padding:28px 20px;
        }

        .card {
            width:420px;
            max-width:calc(100% - 32px);
            padding:22px;
            border-radius:14px;
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
            box-shadow: 0 12px 30px rgba(36,30,50,0.06);
            border:1px solid rgba(147,129,196,0.06);
            text-align:center;
        }

        h1 {
            font-size:1.25rem;
            color:#2a2540;
            margin:0 0 16px;
        }

        h2 {
            font-size:1rem;
            color:var(--muted);
            margin:12px 0 8px;
        }

        .score-board {
            display:flex;
            justify-content:space-around;
            gap:12px;
            margin-bottom:16px;
            flex-wrap:wrap;
        }

        .score {
            flex:1;
            min-width:110px;
            padding:12px;
            background:rgba(255,255,255,0.6);
            border-radius:10px;
            border:1px solid rgba(0,0,0,0.04);
            font-weight:700;
            color:#2a2540;
        }

        .score strong {
            display:block;
            font-size:1.5rem;
            color:var(--soft-purple-2);
            margin-top:4px;
        }

        .message {
            padding:12px;
            border-radius:10px;
            margin-bottom:16px;
            font-weight:700;
            color:#2a2540;
            background:rgba(255,184,108,0.08);
            border:1px solid rgba(255,184,108,0.2);
        }

        .last-move {
            margin-bottom:16px;
            padding:12px;
            background:rgba(184,156,255,0.08);
            border:1px solid rgba(184,156,255,0.2);
            border-radius:10px;
            color:#2a2540;
            font-size:0.95rem;
        }

        .last-move strong {
            color:var(--soft-purple-2);
        }

        .choices {
            display:flex;
            flex-direction:column;
            gap:10px;
            margin-bottom:14px;
        }

        .choice-btn {
            padding:12px 20px;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-size:1rem;
            font-weight:700;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .choice-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(38,30,70,0.10);
        }

        .reset-btn {
            padding:10px 18px;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-weight:700;
            background:#b33;
            color:#fff;
            box-shadow:none;
            transition:filter 160ms ease;
        }

        .reset-btn:hover {
            filter:brightness(1.1);
        }

        @media (max-width:520px) {
            .card { width:100%; padding:16px; }
            .score-board { gap:8px; }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="card">
            <h1>Batu Kertas Gunting</h1>
            
            <div class="score-board">
                <div class="score">Pemain<strong><?php echo $player_score; ?></strong></div>
                <div class="score">Komputer<strong><?php echo $computer_score; ?></strong></div>
            </div>
            
            <div class="message">
                <?php echo htmlspecialchars($round_message); ?>
            </div>
            
            <?php if ($player_choice_display): ?>
            <div class="last-move">
                Pilihan Anda: <strong><?php echo $player_choice_display; ?></strong>
                <br>
                Pilihan Komputer: <strong><?php echo $computer_choice_display; ?></strong>
            </div>
            <?php endif; ?>
            
            <h2>Pilih:</h2>
            <form method="POST" class="choices">
                <button type="submit" name="choice" value="batu" class="choice-btn">🪨 Batu</button>
                <button type="submit" name="choice" value="kertas" class="choice-btn">📄 Kertas</button>
                <button type="submit" name="choice" value="gunting" class="choice-btn">✂️ Gunting</button>
            </form>
            
            <form method="POST">
                <button type="submit" name="reset" class="reset-btn">Reset Skor</button>
            </form>
        </div>
    </div>
</body>
</html>