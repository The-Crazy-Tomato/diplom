<?php
session_start();
require_once 'config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Если это тренер/админ — перенаправляем в trainer.php
if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], array('teacher', 'admin'))) {
    header('Location: trainer.php');
    exit;
}

// Обработка редактирования профиля
$edit_success = '';
$edit_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_profile'])) {
    $new_full_name = trim($_POST['full_name']);
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone']);
    $new_password = trim($_POST['new_password']);
    
    if (empty($new_full_name)) {
        $edit_error = 'ФИО не может быть пустым';
    } else {
        try {
            if (!empty($new_password)) {
                if (strlen($new_password) < 6) {
                    throw new Exception('Пароль должен быть минимум 6 символов');
                }
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
                $stmt->execute(array($new_full_name, $new_email, $new_phone, md5($new_password), $_SESSION['user_id']));
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
                $stmt->execute(array($new_full_name, $new_email, $new_phone, $_SESSION['user_id']));
            }
            
            $_SESSION['user_name'] = $new_full_name;
            $edit_success = 'Профиль успешно обновлён!';
        } catch (Exception $e) {
            $edit_error = 'Ошибка: ' . $e->getMessage();
        }
    }
}

// Получаем актуальные данные пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute(array($_SESSION['user_id']));
$current_user = $stmt->fetch(PDO::FETCH_ASSOC);

$user_name = $current_user['full_name'];
$user_email = $current_user['email'];
$user_phone = $current_user['phone'];
$user_balance = isset($current_user['balance']) && $current_user['balance'] !== null ? (int)$current_user['balance'] : 0;
$user_first_name = explode(' ', $user_name)[0];

// Обновляем баланс в сессии
$_SESSION['user_balance'] = $user_balance;

// Получаем активную карту
$stmt = $pdo->prepare("SELECT * FROM user_cards WHERE user_id = ? AND status = 'active' AND expire_date >= CURDATE() ORDER BY expire_date DESC LIMIT 1");
$stmt->execute(array($_SESSION['user_id']));
$active_card = $stmt->fetch(PDO::FETCH_ASSOC);

// Получаем историю покупок (все карты)
$stmt = $pdo->prepare("SELECT * FROM user_cards WHERE user_id = ? ORDER BY purchase_date DESC LIMIT 10");
$stmt->execute(array($_SESSION['user_id']));
$cards_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Считаем статистику
$total_purchases = count($cards_history);
$total_spent = 0;
foreach ($cards_history as $card) {
    $total_spent += (int)$card['card_price'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | Lili</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #FDF6E5;
            color: #2d2d2d;
            line-height: 1.5;
        }

        :root {
            --green-primary: #7AFD68;
            --green-secondary: #89CAC7;
            --blue: #0066FF;
            --black: #1a1a1a;
            --border-radius: 32px;
        }

        h1, h2, h3, h4 { font-family: 'Montserrat', sans-serif; }

        /* ===== ШАПКА ===== */
        .header {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .back-btn {
            background: transparent;
            border: 2px solid var(--black);
            color: var(--black);
            padding: 0.7rem 1.5rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .back-btn:hover {
            background: var(--black);
            color: white;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            background: white;
            padding: 0.5rem 1.2rem 0.5rem 0.5rem;
            border-radius: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-primary), var(--green-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--black);
            font-family: 'Montserrat', sans-serif;
        }

        .user-name {
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.95rem;
        }

        .logout-btn {
            background: var(--black);
            color: white;
            padding: 0.7rem 1.8rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* ===== НАВИГАЦИЯ ===== */
        .nav-bar {
            background: var(--green-secondary);
            border-radius: var(--border-radius);
            padding: 1.5rem 2rem;
            margin: 0 2rem 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .nav-links { display: flex; flex-direction: column; gap: 0.5rem; }
        .nav-row { display: flex; flex-wrap: wrap; gap: 2rem; }

        .nav-row a {
            color: var(--black);
            text-decoration: none;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .nav-row a:hover, .nav-row a.active { color: white; }

        /* ===== ГЕРОЙ ===== */
        .user-hero {
            background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-secondary) 100%);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            position: relative;
            overflow: hidden;
        }

        .user-hero::before {
            content: '💪';
            position: absolute;
            font-size: 15rem;
            opacity: 0.1;
            top: -3rem;
            right: -2rem;
        }

        .hero-avatar {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            font-weight: 800;
            color: var(--black);
            font-family: 'Montserrat', sans-serif;
            flex-shrink: 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            position: relative;
            z-index: 1;
        }

        .hero-info {
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .hero-greeting {
            font-size: 1.1rem;
            color: var(--black);
            opacity: 0.7;
            margin-bottom: 0.5rem;
        }

        .hero-name {
            font-size: 3rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 0.5rem;
            font-family: 'Montserrat', sans-serif;
        }

        .hero-role {
            display: inline-block;
            background: var(--black);
            color: white;
            padding: 0.4rem 1.2rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
        }

        .edit-profile-btn {
            background: white;
            color: var(--black);
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            margin-top: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .edit-profile-btn:hover {
            background: var(--black);
            color: white;
            transform: translateY(-2px);
        }

        /* ===== КОНТЕЙНЕР ===== */
        .account-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem 3rem;
        }

        /* ===== УВЕДОМЛЕНИЯ ===== */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: #e8f8e8;
            color: #2d7a2d;
            border-left: 4px solid #2d7a2d;
        }

        .alert-error {
            background: #ffe5e5;
            color: #c0392b;
            border-left: 4px solid #c0392b;
        }

        /* ===== СЕТКА ===== */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* ===== БАЛАНС ===== */
        .balance-card {
            background: linear-gradient(135deg, var(--black) 0%, #2d2d2d 100%);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            color: white;
        }

        .balance-label {
            font-size: 1rem;
            opacity: 0.7;
            margin-bottom: 1rem;
        }

        .balance-amount {
            font-size: 3.5rem;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            color: var(--green-primary);
            margin-bottom: 0.5rem;
        }

        .balance-note {
            font-size: 0.9rem;
            opacity: 0.6;
        }

        .topup-btn {
            margin-top: 1.5rem;
            background: var(--green-primary);
            color: var(--black);
            border: none;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .topup-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(122, 253, 104, 0.4);
        }

        /* ===== КАРТА ===== */
        .membership-card {
            background: var(--green-secondary);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            color: var(--black);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .membership-card::before {
            content: '💳';
            position: absolute;
            font-size: 10rem;
            opacity: 0.1;
            bottom: -2rem;
            right: -1rem;
        }

        .membership-label {
            font-size: 1rem;
            opacity: 0.8;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .membership-name {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            font-family: 'Montserrat', sans-serif;
            position: relative;
            z-index: 1;
        }

        .membership-expire {
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 1rem;
            position: relative;
            z-index: 1;
        }

        .membership-days-left {
            display: inline-block;
            background: var(--black);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-top: 0.8rem;
            font-weight: 600;
        }

        .no-card {
            font-size: 1.1rem;
            opacity: 0.7;
            font-style: italic;
            margin: 1rem 0;
            position: relative;
            z-index: 1;
        }

        .buy-card-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--black);
            color: white;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            margin-top: 1rem;
            transition: all 0.3s ease;
            align-self: flex-start;
            position: relative;
            z-index: 1;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .buy-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* ===== СТАТИСТИКА ===== */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 1.8rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }

        .stat-icon { font-size: 2.5rem; margin-bottom: 1rem; }
        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--black);
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 0.3rem;
        }
        .stat-label { font-size: 0.95rem; color: #666; }

        /* ===== СЕКЦИЯ ===== */
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 2rem;
            color: var(--black);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(90deg, var(--black), transparent);
            opacity: 0.2;
        }

        /* ===== БЫСТРЫЕ ДЕЙСТВИЯ ===== */
        .quick-actions {
            background: white;
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin-bottom: 3rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: #f9f9f9;
            border-radius: 20px;
            padding: 1.8rem;
            text-align: center;
            text-decoration: none;
            color: var(--black);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .action-card:hover {
            background: white;
            border-color: var(--green-secondary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .action-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .action-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
            font-family: 'Montserrat', sans-serif;
        }

        .action-desc {
            font-size: 0.85rem;
            color: #666;
        }

        /* ===== ИСТОРИЯ ПОКУПОК ===== */
        .history-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin-bottom: 3rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 1.5rem;
            background: #f9f9f9;
            border-radius: 16px;
            border-left: 4px solid var(--green-primary);
            transition: all 0.3s ease;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .history-item:hover {
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transform: translateX(5px);
        }

        .history-item.expired {
            border-left-color: #c0392b;
            opacity: 0.7;
        }

        .history-item.active {
            border-left-color: var(--green-primary);
        }

        .history-info {
            flex: 1;
            min-width: 200px;
        }

        .history-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 0.3rem;
        }

        .history-date {
            font-size: 0.85rem;
            color: #666;
        }

        .history-price {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--black);
            font-family: 'Montserrat', sans-serif;
        }

        .history-status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .status-active {
            background: #e8f8e8;
            color: #2d7a2d;
        }

        .status-expired {
            background: #ffe5e5;
            color: #c0392b;
        }

        .no-history {
            text-align: center;
            padding: 3rem;
            color: #999;
            font-style: italic;
        }

        /* ===== МОДАЛЬНОЕ ОКНО ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .modal-content {
            background: white;
            border-radius: 32px;
            max-width: 500px;
            width: 100%;
            padding: 2.5rem;
            position: relative;
            animation: slideUp 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: var(--black);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            transform: scale(1.1);
            background: #c0392b;
        }

        .modal h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--black);
        }

        .modal .input-group { margin-bottom: 1.2rem; }

        .modal .input-group label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 600;
            font-size: 0.85rem;
            font-family: 'Montserrat', sans-serif;
        }

        .modal .input-field {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e5e5e5;
            border-radius: 14px;
            font-size: 0.95rem;
            background: #fafafa;
            font-family: 'Roboto', sans-serif;
        }

        .modal .input-field:focus {
            outline: none;
            border-color: var(--green-secondary);
            background: white;
        }

        .modal .hint {
            font-size: 0.8rem;
            color: #999;
            margin-top: 0.3rem;
        }

        .modal .btn-save {
            width: 100%;
            padding: 1rem;
            background: var(--black);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }

        .modal .btn-save:hover {
            background: var(--green-primary);
            color: var(--black);
        }

        /* ===== ПОДВАЛ ===== */
        footer {
            background: var(--green-secondary);
            color: var(--black);
            padding: 3rem 2rem 2rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .footer-logo { flex: 1; min-width: 200px; }
        .footer-logo h1 { font-size: 3rem; font-weight: 800; font-style: italic; margin-bottom: 1rem; color: white; }
        .footer-logo p { font-size: 0.9rem; margin-bottom: 0.5rem; }

        .footer-nav { flex: 2; display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .footer-nav a { color: var(--black); text-decoration: none; font-weight: 500; transition: all 0.2s ease; }
        .footer-nav a:hover { color: white; }

        .footer-copyright {
            width: 100%;
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(0,0,0,0.2);
            font-size: 0.85rem;
        }

        /* ===== АДАПТИВ ===== */
        @media (max-width: 992px) {
            .nav-bar { margin: 0 1rem 2rem; }
            .account-container { padding: 0 1rem 2rem; }
            .user-hero { margin: 0 1rem 2rem; flex-direction: column; text-align: center; padding: 2rem; }
            .hero-name { font-size: 2.2rem; }
            .info-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 1rem; align-items: flex-end; }
            .nav-links { gap: 1rem; }
            .hero-avatar { width: 100px; height: 100px; font-size: 3rem; }
            .hero-name { font-size: 1.8rem; }
            .balance-amount { font-size: 2.5rem; }
            .footer-container { flex-direction: column; }
            .footer-nav { grid-template-columns: repeat(2, 1fr); }
            .history-item { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

    <!-- Шапка -->
    <header class="header">
        <a href="index.php" class="back-btn">← На главную</a>
        <div class="user-badge">
            <div class="user-avatar"><?= mb_strtoupper(mb_substr($user_first_name, 0, 1, 'UTF-8'), 'UTF-8') ?></div>
            <span class="user-name"><?= htmlspecialchars($user_name) ?></span>
        </div>
        <a href="logout.php" class="logout-btn">ВЫХОД</a>
    </header>

    <!-- Навигация -->
    <nav class="nav-bar">
        <div class="nav-links">
            <div class="nav-row">
                <a href="index.php">Главная</a>
                <a href="fitness.php">Фитнес</a>
                <a href="kids_club.php">Детский клуб</a>
                <a href="cafe.php">Кафе</a>
                <a href="pool.php">Бассейн</a>
            </div>
            <div class="nav-row">
                <a href="adult_sports.php">Взрослый спорт клуб</a>
                <a href="catalog.php">каталог</a>
                <a href="news.php">новости</a>
            </div>
        </div>
    </nav>

    <!-- Герой -->
    <section class="user-hero">
        <div class="hero-avatar"><?= mb_strtoupper(mb_substr($user_first_name, 0, 1, 'UTF-8'), 'UTF-8') ?></div>
        <div class="hero-info">
            <div class="hero-greeting">Добро пожаловать,</div>
            <h1 class="hero-name"><?= htmlspecialchars($user_name) ?></h1>
            <span class="hero-role">👤 Клиент клуба</span>
            <br>
            <button class="edit-profile-btn" onclick="openEditModal()">✏️ Редактировать профиль</button>
        </div>
    </section>

    <div class="account-container">

        <?php if ($edit_success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($edit_success) ?></div>
        <?php endif; ?>

        <?php if ($edit_error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($edit_error) ?></div>
        <?php endif; ?>

        <!-- Баланс и карта -->
        <div class="info-grid">
            <div class="balance-card">
                <div class="balance-label">💰 Ваш счёт</div>
                <div class="balance-amount"><?= number_format($user_balance, 0, ',', ' ') ?> ₽</div>
                <div class="balance-note">Виртуальный баланс для покупок в клубе</div>
                <button class="topup-btn" onclick="topUpBalance()">💳 Пополнить счёт</button>
            </div>

            <div class="membership-card">
                <div>
                    <div class="membership-label">💳 Ваша карта</div>
                    <?php if ($active_card): 
                        $days_left = ceil((strtotime($active_card['expire_date']) - time()) / 86400);
                    ?>
                        <div class="membership-name"><?= htmlspecialchars($active_card['card_name']) ?></div>
                        <div class="membership-expire">
                            Действует до: <?= date('d.m.Y', strtotime($active_card['expire_date'])) ?>
                        </div>
                        <div class="membership-days-left">
                            ⏰ Осталось <?= $days_left ?> <?= $days_left == 1 ? 'день' : ($days_left < 5 ? 'дня' : 'дней') ?>
                        </div>
                    <?php else: ?>
                        <div class="no-card">У вас пока нет активной карты</div>
                        <button class="buy-card-btn" onclick="window.location.href='index.php#cards-section'">🛒 Купить карту</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Статистика -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">🎫</div>
                <div class="stat-value"><?= $total_purchases ?></div>
                <div class="stat-label">Карт куплено</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💸</div>
                <div class="stat-value"><?= number_format($total_spent / 1000, 0, ',', ' ') ?>к ₽</div>
                <div class="stat-label">Всего потрачено</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-value"><?= $active_card ? ceil((strtotime($active_card['expire_date']) - time()) / 86400) : 0 ?></div>
                <div class="stat-label">Дней до окончания</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value">Gold</div>
                <div class="stat-label">Ваш статус</div>
            </div>
        </div>

        <!-- Быстрые действия -->
        <div class="quick-actions">
            <h2 class="section-title">Быстрые действия</h2>
            <div class="actions-grid">
                <a href="fitness.php" class="action-card">
                    <div class="action-icon">🏋️</div>
                    <div class="action-title">Расписание</div>
                    <div class="action-desc">Посмотреть групповые занятия</div>
                </a>
                <a href="index.php#cards-section" class="action-card">
                    <div class="action-icon">🛒</div>
                    <div class="action-title">Купить карту</div>
                    <div class="action-desc">Выбрать клубную карту</div>
                </a>
                <a href="pool.php" class="action-card">
                    <div class="action-icon">🏊</div>
                    <div class="action-title">Бассейн</div>
                    <div class="action-desc">Свободное плавание</div>
                </a>
                <a href="news.php" class="action-card">
                    <div class="action-icon">📰</div>
                    <div class="action-title">Новости</div>
                    <div class="action-desc">Акции и события клуба</div>
                </a>
            </div>
        </div>

        <!-- История покупок -->
        <div class="history-section">
            <h2 class="section-title">📜 История покупок</h2>
            <?php if (empty($cards_history)): ?>
                <div class="no-history">У вас пока нет покупок</div>
            <?php else: ?>
                <div class="history-list">
                    <?php foreach ($cards_history as $card): 
                        $is_active = strtotime($card['expire_date']) >= time() && $card['status'] === 'active';
                    ?>
                        <div class="history-item <?= $is_active ? 'active' : 'expired' ?>">
                            <div class="history-info">
                                <div class="history-name"><?= htmlspecialchars($card['card_name']) ?></div>
                                <div class="history-date">
                                    📅 Куплена: <?= date('d.m.Y', strtotime($card['purchase_date'])) ?> 
                                    • Действует до: <?= date('d.m.Y', strtotime($card['expire_date'])) ?>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div class="history-price"><?= number_format($card['card_price'], 0, ',', ' ') ?> ₽</div>
                                <?php if ($is_active): ?>
                                    <span class="history-status status-active">✅ Активна</span>
                                <?php else: ?>
                                    <span class="history-status status-expired">⏰ Истекла</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Модальное окно редактирования -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeEditModal()">×</button>
            <h2>✏️ Редактировать профиль</h2>
            <form method="POST">
                <input type="hidden" name="edit_profile" value="1">
                
                <div class="input-group">
                    <label>ФИО</label>
                    <input type="text" name="full_name" class="input-field" 
                           value="<?= htmlspecialchars($user_name) ?>" required>
                </div>
                
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" class="input-field" 
                           value="<?= htmlspecialchars($user_email) ?>">
                </div>
                
                <div class="input-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" class="input-field" 
                           value="<?= htmlspecialchars($user_phone) ?>">
                </div>
                
                <div class="input-group">
                    <label>Новый пароль</label>
                    <input type="password" name="new_password" class="input-field" 
                           placeholder="Оставьте пустым, чтобы не менять">
                    <div class="hint">Минимум 6 символов. Если не хотите менять пароль — оставьте поле пустым.</div>
                </div>
                
                <button type="submit" class="btn-save">💾 Сохранить изменения</button>
            </form>
        </div>
    </div>

    <!-- Подвал -->
    <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <h1>Lili</h1>
                <p>+79999999999</p>
                <p>gfdhflavd@gmail.com</p>
            </div>
            <div class="footer-nav">
                <a href="fitness.php">Фитнес</a>
                <a href="pool.php">Бассейн</a>
                <a href="news.php">новости</a>
                <a href="kids_club.php">Детский клуб</a>
                <a href="adult_sports.php">Взрослый спорт клуб</a>
                <a href="cafe.php">Кафе</a>
                <a href="catalog.php">каталог</a>
            </div>
            <div class="footer-copyright">все права защищены и тд.....</div>
        </div>
    </footer>

    <script>
        function topUpBalance() {
            const amount = prompt('Введите сумму пополнения (в рублях):', '10000');
            if (!amount) return;
            
            const num = parseInt(amount);
            if (isNaN(num) || num <= 0) {
                alert('Введите корректную сумму');
                return;
            }
            
            if (num > 1000000) {
                alert('Максимальная сумма пополнения — 1 000 000 ₽');
                return;
            }
            
            if (confirm('Пополнить счёт на ' + num.toLocaleString('ru-RU') + ' ₽?')) {
                const formData = new FormData();
                formData.append('amount', num);
                
                fetch('top_up.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Счёт пополнен на ' + num.toLocaleString('ru-RU') + ' ₽');
                        location.reload();
                    } else {
                        alert('❌ Ошибка: ' + data.error);
                    }
                })
                .catch(error => {
                    alert('❌ Ошибка соединения');
                });
            }
        }

        function openEditModal() {
            document.getElementById('editModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                closeEditModal();
            }
        }

        <?php if ($edit_error): ?>
            openEditModal();
        <?php endif; ?>
    </script>

</body>
</html>