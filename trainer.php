<?php
session_start();
require_once 'config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], array('teacher', 'admin'))) {
    header('Location: account.php');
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
$user_first_name = explode(' ', $user_name)[0];

// Получаем данные тренера
$stmt = $pdo->prepare("SELECT * FROM trainers WHERE user_id = ?");
$stmt->execute(array($_SESSION['user_id']));
$trainer = $stmt->fetch(PDO::FETCH_ASSOC);

$trainer_id = $trainer ? $trainer['id'] : null;
$trainer_specialties = $trainer ? $trainer['specialties'] : '';
$trainer_emoji = $trainer ? $trainer['avatar_emoji'] : '🏋️';

// Получаем расписание ТОЛЬКО ЭТОГО тренера
$my_schedule = array();
if ($trainer_id) {
    $stmt = $pdo->prepare("SELECT * FROM trainer_schedule WHERE trainer_id = ? ORDER BY day_of_week, start_time");
    $stmt->execute(array($trainer_id));
    $my_schedule = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Группируем расписание по дням
$schedule_by_day = array();
foreach ($my_schedule as $item) {
    $day = $item['day_of_week'];
    if (!isset($schedule_by_day[$day])) {
        $schedule_by_day[$day] = array();
    }
    $schedule_by_day[$day][] = $item;
}

// Считаем статистику
$total_classes = count($my_schedule);
$unique_days = count($schedule_by_day);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кабинет тренера | Lili</title>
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
        .trainer-hero {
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

        .trainer-hero::before {
            content: '<?= $trainer_emoji ?>';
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

        .hero-specialties {
            display: inline-block;
            background: rgba(0,0,0,0.1);
            color: var(--black);
            padding: 0.4rem 1.2rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 0.5rem;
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
        .trainer-container {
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

        /* ===== СТАТИСТИКА ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

        /* ===== МОЁ РАСПИСАНИЕ ===== */
        .my-schedule {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            color: white;
            margin-bottom: 3rem;
        }

        .my-schedule h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .schedule-days {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .day-card {
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 1.5rem;
            border-top: 4px solid var(--green-primary);
        }

        .day-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--green-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .class-item {
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.8rem;
            border-left: 3px solid var(--green-secondary);
            transition: all 0.3s ease;
        }

        .class-item:hover {
            background: rgba(255,255,255,0.12);
            transform: translateX(5px);
        }

        .class-item.purple { border-left-color: #A29BFE; }
        .class-item.orange { border-left-color: #FF6B35; }

        .class-time {
            font-size: 0.85rem;
            color: #aaa;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }

        .class-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .class-location {
            font-size: 0.8rem;
            color: #888;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .no-classes {
            color: #666;
            font-style: italic;
            text-align: center;
            padding: 2rem;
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
            .trainer-container { padding: 0 1rem 2rem; }
            .trainer-hero { margin: 0 1rem 2rem; flex-direction: column; text-align: center; padding: 2rem; }
            .hero-name { font-size: 2.2rem; }
        }

        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 1rem; align-items: flex-end; }
            .nav-links { gap: 1rem; }
            .hero-avatar { width: 100px; height: 100px; font-size: 3rem; }
            .hero-name { font-size: 1.8rem; }
            .my-schedule { padding: 1.5rem; }
            .footer-container { flex-direction: column; }
            .footer-nav { grid-template-columns: repeat(2, 1fr); }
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
    <section class="trainer-hero">
        <div class="hero-avatar"><?= mb_strtoupper(mb_substr($user_first_name, 0, 1, 'UTF-8'), 'UTF-8') ?></div>
        <div class="hero-info">
            <div class="hero-greeting">Добро пожаловать,</div>
            <h1 class="hero-name"><?= htmlspecialchars($user_name) ?></h1>
            <span class="hero-role">
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    👑 Администратор
                <?php else: ?>
                    <?= $trainer_emoji ?> Тренер
                <?php endif; ?>
            </span>
            <?php if ($trainer_specialties): ?>
                <br>
                <span class="hero-specialties">🎯 <?= htmlspecialchars($trainer_specialties) ?></span>
            <?php endif; ?>
            <br>
            <button class="edit-profile-btn" onclick="openEditModal()">✏️ Редактировать профиль</button>
        </div>
    </section>

    <div class="trainer-container">

        <?php if ($edit_success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($edit_success) ?></div>
        <?php endif; ?>

        <?php if ($edit_error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($edit_error) ?></div>
        <?php endif; ?>

        <!-- Статистика -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-value"><?= $total_classes ?></div>
                <div class="stat-label">Занятий в неделю</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🗓️</div>
                <div class="stat-value"><?= $unique_days ?></div>
                <div class="stat-label">Рабочих дней</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value">4.9</div>
                <div class="stat-label">Средняя оценка</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏆</div>
                <div class="stat-value">3</div>
                <div class="stat-label">Года в клубе</div>
            </div>
        </div>

        <!-- Моё расписание -->
        <div class="my-schedule">
            <h2>📅 Моё расписание на неделю</h2>
            
            <?php if (empty($schedule_by_day)): ?>
                <div class="no-classes">У вас пока нет занятий в расписании</div>
            <?php else: ?>
                <div class="schedule-days">
                    <?php
                    $day_names = array(
                        1 => 'Понедельник',
                        2 => 'Вторник',
                        3 => 'Среда',
                        4 => 'Четверг',
                        5 => 'Пятница',
                        6 => 'Суббота'
                    );
                    $day_emojis = array(1 => '📌', 2 => '📌', 3 => '📌', 4 => '📌', 5 => '📌', 6 => '🎉');
                    
                    foreach ($day_names as $day_num => $day_name):
                        if (!isset($schedule_by_day[$day_num])) continue;
                    ?>
                        <div class="day-card">
                            <div class="day-title"><?= $day_emojis[$day_num] ?> <?= $day_name ?></div>
                            <?php foreach ($schedule_by_day[$day_num] as $class): ?>
                                <div class="class-item <?= $class['color_class'] ?>">
                                    <div class="class-time">🕐 <?= date('H:i', strtotime($class['start_time'])) ?> — <?= date('H:i', strtotime($class['end_time'])) ?></div>
                                    <div class="class-name"><?= htmlspecialchars($class['class_name']) ?></div>
                                    <?php if ($class['location']): ?>
                                        <div class="class-location">📍 <?= htmlspecialchars($class['location']) ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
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