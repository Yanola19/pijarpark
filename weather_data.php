<?php
/**
 * weather_data.php
 * - Admin HANYA input kondisi cuaca
 * - Suhu, kelembapan, angin SELALU dari API
 * - Aman walau DB / API gagal
 */

// =========================
// KONEKSI DATABASE
// =========================
include 'db_admin.php';

// =========================
// DEFAULT VALUE (ANTI ERROR)
// =========================
$temperature      = "-";
$humidity         = "-";
$windSpeed        = "-";
$weatherCondition = "-";
$weatherSource    = "Tidak ada data";

// =========================
// 1️⃣ AMBIL DATA TERAKHIR DARI ADMIN
// =========================
$data = null;

$q = mysqli_query($conn, "
    SELECT kondisi, updated_at
    FROM cuaca
    ORDER BY updated_at DESC
    LIMIT 1
");

if ($q && mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
}

// =========================
// 2️⃣ VALIDASI WAKTU ADMIN (10 MENIT)
// =========================
$now        = time();
$lastUpdate = isset($data['updated_at']) ? strtotime($data['updated_at']) : 0;
$limit      = 600;

if ($data && ($now - $lastUpdate) <= $limit) {
    // ✔️ kondisi dari admin
    $weatherCondition = ucfirst($data['kondisi']);
    $weatherSource    = "Input Admin";
}

// =========================
// 3️⃣ AMBIL DATA NUMERIK DARI API (SELALU)
// =========================
$apiKey = "2635fdd257cadffd0053723179e995a2"; // ⚠️ WAJIB DIISI
$city   = "Kudus";
$url    = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=metric&appid=$apiKey";

$json = @file_get_contents($url);

if ($json !== false) {
    $res = json_decode($json, true);

    if (isset($res['main'])) {
        $temperature = $res['main']['temp'] ?? "-";
        $humidity    = $res['main']['humidity'] ?? "-";
    }

    if (isset($res['wind'])) {
        $windSpeed = $res['wind']['speed'] ?? "-";
    }

    // fallback kondisi kalau admin kosong / kadaluarsa
    if ($weatherCondition === "-" && isset($res['weather'][0]['description'])) {
        $weatherCondition = ucfirst($res['weather'][0]['description']);
        $weatherSource    = "API OpenWeather";
    }
}

// END FILE (TIDAK ADA ECHO / HTML)
