<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP работает!<br>";
echo "Версия PHP: " . phpversion() . "<br><br>";

// Проверка подключения к БД
require_once 'config.php';

echo "База данных подключена!<br><br>";

// Проверка таблицы users
try {
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Поля в таблице users:<br>";
    foreach ($columns as $col) {
        echo "• " . $col . "<br>";
    }
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>