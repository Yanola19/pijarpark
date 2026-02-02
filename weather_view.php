<?php include "weather_data.php"; ?>

<div class="weather-box">
    <h4>🌤️ Cuaca Terkini</h4>

    <p>Suhu: <b><?= $temperature ?> °C</b></p>
    <p>Cuaca: <b><?= $weatherCondition ?></b></p>
    <p>Kelembaban: <b><?= $humidity ?> %</b></p>
    <p>Angin: <b><?= $windSpeed ?> m/s</b></p>

    <small>Sumber: <?= $weatherSource ?></small>
</div>
