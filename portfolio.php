<?php
require "BD.php";



$userID = (int)($_GET['id']);

if ($userID === 0) {
    header("Location: index.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портфолио</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Шрифты -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&display=swap" rel="stylesheet">
    <!-- Шрифты -->
</head>
<body>
    <section class="hero">
        <div class="avatar">H</div>
        <!-- Имя пользователя -->
        <h1><span>Леха</span></h1>
        <!-- Профессия -->
        <div class="profession">Информационные системы и программирование</div>
        <!-- Город -->
        <div class="location">Салехард</div>
    </section>

    <div class="container">
        <div class="main-content">
            <div class="card">
                <div class="section-label">О себе</div>
                <p class="about-text">Это текст о себе.</p>
                <p class="empty">Раздел "О себе не заполнен."</p>
            </div>
        </div>
        
        <div class="sidebar">

        </div>
    </div>

    <div class="footer">
        Портфолио создано с помошью Portfolio System. При поддержке группы 23ИСиП 
    </div>
</body>
</html>