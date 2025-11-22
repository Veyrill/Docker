<?php
$host = getenv('DB_HOST');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Nie udało się połączyć z bazą: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Prosta strona</title>
</head>
<body>
    <h1>Połączenie z bazą działa!</h1>
    <p>Baza: <?php echo $db; ?></p>
    <p>Host: <?php echo $host; ?></p>
</body>
</html>
