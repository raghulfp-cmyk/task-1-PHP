<?php
require 'config.php';
$city = htmlspecialchars(trim($_GET['city'] ?? ''));
if ($city !== '') {
$url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&units=metric&appid=" . $apiKey;
$json = @file_get_contents($url);
if ($json === false) {
    $error = "City not found";
} else {
    $data = json_decode($json, true);
}
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>
            weather app
        </title>
        <style>
    body {
        font-family: Arial, sans-serif;
        background: #1e1e2f;
        color: white;
        text-align: center;
        padding-top: 60px;
    }
    .card {
    background: #2c2c44;
    width: 300px;
    margin: 30px auto;
    padding: 20px;
    border-radius: 16px;
}
    img {
     margin-bottom: 40px;
     border-radius: 20px;
    }
    input {
        padding: 10px;
        font-size: 16px;
        border-radius: 6px;
        border: 2px solid #f4a261;
    }
    button {
        padding: 10px 20px;
        font-size: 16px;
        border-radius: 6px;
        border: none;
        background: #f4a261;
        cursor: pointer;
    }
    h2 {
        font-size: 36px;
    }
</style>
    </head>
    <body>
    <h1>Task 1</h1>
    <img src="image.png" width="600">
    <form method="get">
    <input type="text" name="city">
    <button type="submit">Search</button>
</form>
    <?php
if (!empty($error)) {
    echo "<p>" . $error . "</p>";
}
if (!empty($data)) 
    {
    echo "<div class='card'>";
    echo "<h2>" . $data['name'] . "</h2>";
    echo "<p>" . $data['main']['temp'] . " °C</p>";
    echo "<p>" . $data['weather'][0]['description'] . "</p>";
    echo "<p>Humidity: " . $data['main']['humidity'] . "%</p>";
    echo "<p>Wind: " . $data['wind']['speed'] . " m/s</p>";
    echo "</div>";
    }
?>
</body>
</html>