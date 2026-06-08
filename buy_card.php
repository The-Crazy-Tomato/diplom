<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('success' => false, 'error' => 'Необходимо войти в аккаунт', 'redirect' => 'login.php'));
    exit;
}

// Если это тренер/админ — не может покупать
if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], array('teacher', 'admin'))) {
    echo json_encode(array('success' => false, 'error' => 'Тренеры не могут покупать карты'));
    exit;
}

// Получаем данные из запроса
$card_name = isset($_POST['card_name']) ? trim($_POST['card_name']) : '';
$card_price = isset($_POST['card_price']) ? (int)$_POST['card_price'] : 0;
$duration = isset($_POST['duration']) ? (int)$_POST['duration'] : 9;

// Валидация
if (empty($card_name) || $card_price <= 0) {
    echo json_encode(array('success' => false, 'error' => 'Некорректные данные карты'));
    exit;
}

// Проверяем, что цена соответствует каталогу (защита от подделки)
$allowed_cards = array(
    'Карта ПРЕМИУМ' => 96750,
    'Карта полного дня (суша)' => 41350,
    'Дневная карта (суша)' => 31013,
    'Карта выходного дня (суша)' => 22500,
    'Карта полного дня (суша+бассейн)' => 53635,
    'Дневная карта (суша+бассейн)' => 40404,
    'Карта утро (суша)' => 20200,
    'Карта утро (суша+бассейн)' => 26100,
    'Карта вечер (суша)' => 28000,
    'Карта выходного дня (суша+бассейн)' => 35000,
);

if (!isset($allowed_cards[$card_name]) || $allowed_cards[$card_name] !== $card_price) {
    echo json_encode(array('success' => false, 'error' => 'Неверная цена карты'));
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Получаем текущий баланс
    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
    $stmt->execute(array($_SESSION['user_id']));
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        throw new Exception('Пользователь не найден');
    }
    
    $current_balance = (int)$user['balance'];
    
    // Проверяем баланс
    if ($current_balance < $card_price) {
        $pdo->rollBack();
        echo json_encode(array(
            'success' => false, 
            'error' => 'Недостаточно средств. На счету: ' . number_format($current_balance, 0, ',', ' ') . ' ₽, требуется: ' . number_format($card_price, 0, ',', ' ') . ' ₽'
        ));
        exit;
    }
    
    // Списываем деньги
    $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt->execute(array($card_price, $_SESSION['user_id']));
    
    // Вычисляем дату окончания
    $expire_date = date('Y-m-d', strtotime("+{$duration} months"));
    
    // Добавляем карту
    $stmt = $pdo->prepare("INSERT INTO user_cards (user_id, card_name, card_price, duration_months, expire_date, status) VALUES (?, ?, ?, ?, ?, 'active')");
    $stmt->execute(array($_SESSION['user_id'], $card_name, $card_price, $duration, $expire_date));
    
    $pdo->commit();
    
    // Обновляем баланс в сессии
    $_SESSION['user_balance'] = $current_balance - $card_price;
    
    echo json_encode(array(
        'success' => true, 
        'message' => 'Карта «' . $card_name . '» успешно куплена! Действует до ' . date('d.m.Y', strtotime($expire_date)),
        'new_balance' => $_SESSION['user_balance'],
        'expire_date' => date('d.m.Y', strtotime($expire_date))
    ));
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(array('success' => false, 'error' => 'Ошибка: ' . $e->getMessage()));
}
?>