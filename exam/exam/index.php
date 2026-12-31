<?php
require 'connect.php';


// 1. Save the changes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_hotel SET hotel_id = ?, hotel_name = ?,price = ?,WHERE city_id = ?');

    header('Location: index.php');
    exit;
}

// 2. Get the old values
$stmt = $pdo->prepare('SELECT * FROM exam_hotel WHERE cityid = ?');
$row = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>exam_city</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotels</h1>

    <form method="post"
        hotel_name: <input type="text input" name="hotel_name">
        price : <input type=" number input" name="price" value">
        city_id: <input type="number input" name="for kathmandu ,for pokhera,for chitwan,for dharan for butwal">
        <button type="submit">Update</button>
    </form>
</body>
</html>
