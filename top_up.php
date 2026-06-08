<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array('success' => false, 'error' => 'Необходимо войти'));
    exit;
}

$amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;

if ($amount <= 0 || $amount > 1000000) {
    echo json_encode(array('success' => false, 'error' => 'Некорректная сумма'));
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt->execute(array($amount, $_SESSION['user_id']));
    
    $_SESSION['user_balance'] = (isset($_SESSION['user_balance']) ? $_SESSION['user_balance'] : 0) + $amount;
    
    echo json_encode(array('success' => true, 'new_balance' => $_SESSION['user_balance']));
} catch (Exception $e) {
    echo json_encode(array('success' => false, 'error' => $e->getMessage()));
}
?>