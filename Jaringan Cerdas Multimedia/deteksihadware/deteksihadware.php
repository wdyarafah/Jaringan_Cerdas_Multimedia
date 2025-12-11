<?php
echo "";

echo "=== Sistem Operasi ===\n";
echo php_uname() . "\n\n";

$isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

/* ===============================================
    CPU DETECTION
=============================================== */
echo "=== CPU ===\n";

if ($isWindows) {
    // Gunakan Powershell
    $cpu = shell_exec("powershell -command \"(Get-CimInstance Win32_Processor).Name\"");

    if (trim($cpu) !== "") {
        echo "CPU: " . $cpu . "\n";
    } else {
        // Fallback WMIC untuk Windows lama
        $cpu = shell_exec("wmic cpu get Name");
        echo $cpu ? $cpu : "CPU tidak bisa dibaca. \n";
    }
} else {
    // Linux
    $cpuinfo = file_get_contents("/proc/cpuinfo");
    echo $cpuinfo ?: "CPU tidak terbaca. \n";
}

echo "\n";

/* ===============================================
    RAM DETECTION
=============================================== */
echo "=== RAM ===\n";
if ($isWindows) {
    // PowerShell
    $ram = shell_exec("powershell -command \"(Get-CimInstance Win32_ComputerSystem).TotalPhysicalMemory\"");
    
    if (trim($ram) !== "") {
        $gb = round($ram / 1024 / 1024 / 1024, 2);
        echo "Total RAM: {$gb} GB\n";
    } else {
        // Fallback WMIC
        $ram = shell_exec("wmic computersystem get TotalPhysicalMemory");
        echo $ram ? $ram : "RAM tidak bisa dibaca. \n";
    }
} else {
    // Linux
    $meminfo = file_get_contents("/proc/meminfo");
    echo $meminfo ?: "RAM tidak terbaca. \n";
}

echo "\n";

/* ===============================================
    DISK
=============================================== */
echo "=== DISK ===\n";
echo "Total Disk: " . round(disk_total_space("/") / 1024 / 1024 / 1024, 2) . " GB\n";
echo "Free Disk: " . round(disk_free_space("/") / 1024 / 1024 / 1024, 2) . " GB\n\n";

/* ===============================================
    PHP
=============================================== */
echo "PHP Version: " . phpversion(). "\n";

$hardware_info = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deteksi Hardware</title>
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
            width:100%;
            max-width:600px;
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

        .hardware-info {
            background:#f8f9fa;
            border:1px solid rgba(0,0,0,0.04);
            border-radius:10px;
            padding:16px;
            font-family:'Courier New', monospace;
            font-size:0.9rem;
            color:#2a2540;
            white-space:pre-wrap;
            word-wrap:break-word;
            overflow-x:auto;
            line-height:1.6;
        }

        .hardware-info strong {
            color:var(--soft-purple-2);
        }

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

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(38,30,70,0.10);
        }

        @media (max-width:520px) {
            .card { width:100%; padding:16px; }
            .hardware-info { font-size:0.85rem; padding:12px; }
            button { padding:8px 14px; font-size:0.9rem; }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="card">
            <h1>💻 Deteksi Hardware Server</h1>
            
            <div class="hardware-info">
<?php
// Render ulang hardware info
echo "=== Sistem Operasi ===\n";
echo php_uname() . "\n\n";

$isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

/* ===============================================
    CPU DETECTION
=============================================== */
echo "=== CPU ===\n";

if ($isWindows) {
    // Gunakan Powershell
    $cpu = shell_exec("powershell -command \"(Get-CimInstance Win32_Processor).Name\"");

    if (trim($cpu) !== "") {
        echo "CPU: " . $cpu . "\n";
    } else {
        // Fallback WMIC untuk Windows lama
        $cpu = shell_exec("wmic cpu get Name");
        echo $cpu ? $cpu : "CPU tidak bisa dibaca. \n";
    }
} else {
    // Linux
    $cpuinfo = file_get_contents("/proc/cpuinfo");
    echo $cpuinfo ?: "CPU tidak terbaca. \n";
}

echo "\n";

/* ===============================================
    RAM DETECTION
=============================================== */
echo "=== RAM ===\n";
if ($isWindows) {
    // PowerShell
    $ram = shell_exec("powershell -command \"(Get-CimInstance Win32_ComputerSystem).TotalPhysicalMemory\"");
    
    if (trim($ram) !== "") {
        $gb = round($ram / 1024 / 1024 / 1024, 2);
        echo "Total RAM: {$gb} GB\n";
    } else {
        // Fallback WMIC
        $ram = shell_exec("wmic computersystem get TotalPhysicalMemory");
        echo $ram ? $ram : "RAM tidak bisa dibaca. \n";
    }
} else {
    // Linux
    $meminfo = file_get_contents("/proc/meminfo");
    echo $meminfo ?: "RAM tidak terbaca. \n";
}

echo "\n";

/* ===============================================
    DISK
=============================================== */
echo "=== DISK ===\n";
echo "Total Disk: " . round(disk_total_space("/") / 1024 / 1024 / 1024, 2) . " GB\n";
echo "Free Disk: " . round(disk_free_space("/") / 1024 / 1024 / 1024, 2) . " GB\n\n";

/* ===============================================
    PHP
=============================================== */
echo "PHP Version: " . phpversion(). "\n";
?>
            </div>

            <div class="controls">
                <button onclick="location.reload()">🔄 Refresh</button>
            </div>
        </div>
    </div>
</body>
</html>