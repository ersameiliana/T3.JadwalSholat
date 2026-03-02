<?php
$city = "Surabaya";
$country = "Indonesia";
$date = date("d-m-Y");
$bulanIndo = array(
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
);
$tanggalTampil = date('d') . ' ' . $bulanIndo[(int)date('m')] . ' ' . date('Y');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "tugas_web2";

$conn = @mysqli_connect($host, $user, $pass, $db);
$db_timings = null;

if ($conn) {
    $result = mysqli_query($conn, "SELECT Nama_Sholat, Jadwal_Sholat FROM jadwal");

    if ($result && mysqli_num_rows($result) > 0) {
        $db_timings = [
            "Fajr"    => "--:--",
            "Dhuhr"   => "--:--",
            "Asr"     => "--:--",
            "Maghrib" => "--:--",
            "Isha"    => "--:--"
        ];

        while ($row = mysqli_fetch_assoc($result)) {
            switch (strtolower($row['Nama_Sholat'])) {
                case "subuh":   $db_timings["Fajr"]    = $row['Jadwal_Sholat']; break;
                case "dzuhur":  $db_timings["Dhuhr"]   = $row['Jadwal_Sholat']; break;
                case "ashar":   $db_timings["Asr"]     = $row['Jadwal_Sholat']; break;
                case "maghrib": $db_timings["Maghrib"] = $row['Jadwal_Sholat']; break;
                case "isya":    $db_timings["Isha"]    = $row['Jadwal_Sholat']; break;
            }
        }
    }
}

$api_url = "https://api.aladhan.com/v1/timingsByCity?city=$city&country=$country&method=11&date=$date";
$response = @file_get_contents($api_url);

if ($response) {
    $data = json_decode($response, true);
    $timings = $data["data"]["timings"];
} else {
    $timings = ["Fajr"=>"--:--", "Dhuhr"=>"--:--", "Asr"=>"--:--", "Maghrib"=>"--:--", "Isha"=>"--:--"];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jadwal Sholat | <?= $city ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

.card {
    position: relative;
}

.card-clock {
    position: absolute;
    top: 25px;
    right: 30px;
    padding: 10px 18px;
    border-radius: 40px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(20px) saturate(150%);
    border: 1px solid rgba(255,255,255,0.15);
    box-shadow:
        0 10px 30px rgba(0,0,0,0.5),
        inset 0 0 20px rgba(255,255,255,0.08);
    display: flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s ease;
}

.card-clock:hover {
    transform: translateY(-3px);
}

.card-clock i {
    font-size: 14px;
    color: rgba(248,250,252,0.7);
}

.card-clock .clock-time {
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 2px;
    background: linear-gradient(135deg, #facc15, #38bdf8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at 20% 20%, #1e293b, #0f172a 60%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #f8fafc;
}

body::before {
    content: "";
    position: fixed;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(250,204,21,0.15), transparent 70%);
    top: -150px;
    right: -150px;
    filter: blur(80px);
    z-index: 0;
}

.container {
    width: 100%;
    max-width: 1000px;
    padding: 25px;
    position: relative;
    z-index: 1;
}

.card {
    border-radius: 30px;
    padding: 60px;
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(30px) saturate(140%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow:
        0 40px 80px rgba(0,0,0,0.6),
        inset 0 0 60px rgba(255,255,255,0.05);
    text-align: center;
}

.header-icon {
    font-size: 42px;
    background: linear-gradient(135deg, #facc15, #38bdf8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 15px;
}

.title {
    font-size: 36px;
    font-weight: 700;
    letter-spacing: 2px;
}

.subtitle {
    font-size: 14px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: rgba(248,250,252,0.6);
    margin-top: 8px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.time-box {
    padding: 35px 20px;
    border-radius: 24px;
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.time-box:hover {
    transform: translateY(-8px);
}

.icon-prayer {
    font-size: 24px;
    margin-bottom: 12px;
    color: rgba(248,250,252,0.7);
}

.prayer {
    font-size: 13px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(248,250,252,0.5);
}

.time {
    font-size: 34px;
    font-weight: 700;
    margin-top: 10px;
    color: #ffffff;
}

.highlight {
    background: linear-gradient(135deg, rgba(250,204,21,0.25), rgba(56,189,248,0.25));
    border: 1px solid rgba(250,204,21,0.6);
    box-shadow:
        0 0 40px rgba(250,204,21,0.35),
        inset 0 0 30px rgba(255,255,255,0.15);
}

.highlight .time {
    color: #facc15;
}

.footer {
    margin-top: 50px;
    font-size: 12px;
    letter-spacing: 2px;
    color: rgba(248,250,252,0.4);
}

@media (max-width: 600px) {
    .card { padding: 40px 25px; }
    .card-clock { top: 20px; right: 20px; }
    .grid { gap: 20px; grid-template-columns: repeat(2, 1fr); }
    #isha { grid-column: span 2; }
}
</style>
</head>

<body>

<div class="container">
    <div class="card">

        <div class="card-clock">
            <div class="subtitle"
            style="font: Arial, sans-serif; font-size: 15px; letter-spacing: 1px; color: rgb(255, 255, 255); center; margin: 0;">
                Waktu Saat Ini
        </div>
            <i class="fa-regular fa-clock"></i>
            <div class="clock-time" id="liveClock"></div>
        </div>

        <i class="fa-solid fa-mosque header-icon"></i>
        <div class="title">Jadwal Sholat</div>
        <div class="subtitle">
            <i class="fa-solid fa-location-dot"></i> <?= $city ?>, <?= $tanggalTampil ?>
        </div>

        <div class="grid">
            <div class="time-box" id="fajr">
                <i class="fa-solid fa-cloud-moon icon-prayer"></i>
                <div class="prayer">Subuh</div>
                <div class="time"><?= $timings["Fajr"] ?></div>
            </div>

            <div class="time-box" id="dhuhr">
                <i class="fa-solid fa-sun icon-prayer"></i>
                <div class="prayer">Dzuhur</div>
                <div class="time"><?= $timings["Dhuhr"] ?></div>
            </div>

            <div class="time-box" id="asr">
                <i class="fa-solid fa-cloud-sun icon-prayer"></i>
                <div class="prayer">Ashar</div>
                <div class="time"><?= $timings["Asr"] ?></div>
            </div>

            <div class="time-box" id="maghrib">
                <i class="fa-solid fa-cloud-sun-rain icon-prayer"></i>
                <div class="prayer">Maghrib</div>
                <div class="time"><?= $timings["Maghrib"] ?></div>
            </div>

            <div class="time-box" id="isha">
                <i class="fa-solid fa-moon icon-prayer"></i>
                <div class="prayer">Isya</div>
                <div class="time"><?= $timings["Isha"] ?></div>
            </div>
        </div>

        <div class="footer">
            <i class="fa-solid fa-clock-rotate-left"></i> Waktu otomatis diperbarui setiap hari
        </div>
    </div>
</div>

<script>
function highlightCurrentPrayer() {
    const now = new Date();
    const currentTime = now.getHours() * 60 + now.getMinutes();

    const schedule = {
        fajr: "<?= $timings['Fajr'] ?>",
        dhuhr: "<?= $timings['Dhuhr'] ?>",
        asr: "<?= $timings['Asr'] ?>",
        maghrib: "<?= $timings['Maghrib'] ?>",
        isha: "<?= $timings['Isha'] ?>"
    };

    let nextPrayer = null;
    let minDiff = Infinity;

    for (const key in schedule) {
        if(schedule[key] === "--:--") continue;

        const [h, m] = schedule[key].split(":");
        const time = parseInt(h) * 60 + parseInt(m);
        const diff = time - currentTime;

        if (diff > 0 && diff < minDiff) {
            minDiff = diff;
            nextPrayer = key;
        }
    }

    if (!nextPrayer && schedule['fajr'] !== "--:--") {
        nextPrayer = 'fajr';
    }

    if (nextPrayer) {
        document.getElementById(nextPrayer).classList.add("highlight");
    }
}
highlightCurrentPrayer();
setInterval(highlightCurrentPrayer, 60000);

function updateClock() {
    const now = new Date();
    const time = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    document.getElementById('liveClock').innerHTML = time;
}
setInterval(updateClock, 1000);
updateClock();
</script>

</body>
</html>