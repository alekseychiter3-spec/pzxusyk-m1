<?php
// ============================================================
// BD.php - файл подключения к базе данных MySQL
// Файл будем подключать в другие файлы через reauire
// ============================================================

// Настройки
$host = "localhost";
$dbname = "jfyrakez_m1";
$username = "jfyrakez";
$password = "8Ex6Km";

// Пробуем подключится у базе данных через PDO
// PDO - это удобный способ работа с БД в PHP

try {
    // Создаем подключения к PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Включаем режим ошибок - PDO будет кидать исключения при ошибках
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Сообщение об успешном подключении
    // echo '<div class="alert alert-success">Подключение к базе данных успешно установлено</div>';

} catch(PDOException $e) {
    die('<div class="alert alert-danger">Ошибка подключения к БД:'. $e->getMessage() .'</div>');
}



// CREATE TABLE education (
// 	id INT AUTO_INCREMENT PRIMARY KEY,
//     user_id INT NOT NULL,
//     start_date DATE,
//     end_date DATE,
//     faculty VARCHAR(255),
//     specialty VARCHAR(255),
// )


echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';

echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
echo 'Новый релиз';
