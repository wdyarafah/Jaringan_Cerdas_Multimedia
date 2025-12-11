<?php
function ps($cmd) {
    return trim(shell_exec("powershell -NoProfile -Command \"$cmd\""));
}

// ================ OS ===================
$os = ps("(Get-CimInstance Win32_OperatingSystem).Caption");

// ================ CPU ===================
$cpu = ps("(Get-CimInstance Win32_Processor).Name");

// ================ RAM ===================
// dalam bytes -> konversi ke GB
$ramBytes = ps("(Get-CimInstance Win32_ComputerSystem).TotalPhysicalMemory");
$ramGB = is_numeric($ramBytes) ? round($ramBytes / 1073741824, 2) : $ramBytes;

// ================GPU===================
$gpu = ps("(Get-CimInstance Win32_VideoController)[0].Name");

// ================ Motherboard ===================
$mb = ps("(Get-CimInstance Win32_BaseBoard).Product");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Deteksi Hardware - PowerShell</title>
    <link rel="stylesheet" href="../style.css" />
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
            width:100%;
            max-width:720px;
            padding:22px;
            border-radius:14px;
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
            box-shadow: 0 12px 30px rgba(36,30,50,0.06);
            border:1px solid rgba(147,129,196,0.06);
        }

        h1 {
            font-size:1.25rem;
            color:#2a2540;
            margin:0 0 16px;
            text-align:center;
        }

        .hardware-list {
            display:grid;
            gap:10px;
            background: rgba(255,255,255,0.9);
            padding:16px;
            border-radius:10px;
            border:1px solid rgba(0,0,0,0.04);
            font-family: 'Courier New', monospace;
            font-size:0.95rem;
            color:#2a2540;
            white-space:pre-wrap;
            word-break:break-word;
            line-height:1.6;
        }

        .row { display:flex; gap:12px; align-items:flex-start; }
        .label { width:140px; font-weight:700; color:var(--muted); }
        .value { flex:1; color:#2a2540; }

        .controls {
            display:flex;
            gap:10px;
            justify-content:center;
            margin-top:16px;
            flex-wrap:wrap;
        }

        button {
            padding:10px 18px;
            border-radius:10px;
            border:none;
            cursor:pointer;
            font-weight:700;
            background: linear-gradient(90deg, var(--soft-orange) 0%, var(--soft-purple-2) 100%);
            color:#fff;
            box-shadow:0 8px 18px rgba(140,110,200,0.08);
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        button.secondary {
            background:#eee;
            color:#222;
            box-shadow:none;
        }

        button:hover { transform: translateY(-3px); }

        @media (max-width:520px) {
            .card { width:100%; padding:16px; }
            .label { width:110px; font-size:0.9rem; }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="card">
            <h1>Deteksi Hardware (PowerShell)</h1>

            <div class="hardware-list" role="region" aria-label="Informasi Hardware">
                <div class="row"><div class="label">Operating System</div><div class="value"><?= htmlspecialchars($os) ?></div></div>
                <div class="row"><div class="label">CPU</div><div class="value"><?= htmlspecialchars($cpu) ?></div></div>
                <div class="row"><div class="label">RAM</div><div class="value"><?= is_numeric($ramGB) ? "{$ramGB} GB" : htmlspecialchars($ramGB) ?></div></div>
                <div class="row"><div class="label">GPU</div><div class="value"><?= htmlspecialchars($gpu) ?></div></div>
                <div class="row"><div class="label">Motherboard</div><div class="value"><?= htmlspecialchars($mb) ?></div></div>
                <div class="row"><div class="label">PHP</div><div class="value"><?= htmlspecialchars(phpversion()) ?></div></div>
            </div>

            <div class="controls">
                <button type="button" onclick="location.reload()">🔄 Refresh</button>
            </div>
        </div>
    </div>
</body>
</html>