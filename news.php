<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новости | Lili - клуб здоровья</title>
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
        .header { padding: 1.5rem 2rem; display: flex; justify-content: flex-end; }

        .login-btn {
            background: var(--black);
            color: white;
            padding: 0.8rem 2.5rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .login-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }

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
        .news-hero {
            background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-secondary) 100%);
            border-radius: var(--border-radius);
            padding: 4rem 3rem;
            margin: 0 2rem 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .news-hero::before {
            content: '📰';
            position: absolute;
            font-size: 15rem;
            opacity: 0.1;
            top: -2rem;
            right: -2rem;
        }

        .news-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .news-hero p {
            font-size: 1.2rem;
            color: var(--black);
            opacity: 0.8;
            position: relative;
            z-index: 1;
        }

        /* ===== КОНТЕЙНЕР ===== */
        .news-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem 3rem;
        }

        /* ===== ГЛАВНАЯ НОВОСТЬ ===== */
        .featured-news {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin-bottom: 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .featured-news:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        .featured-image {
            background: linear-gradient(135deg, #FF6B35, #FFD93D);
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            position: relative;
        }

        .featured-badge {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            background: var(--black);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
        }

        .featured-content {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .featured-date {
            font-size: 0.9rem;
            color: #999;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .featured-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .featured-text {
            font-size: 1.05rem;
            color: #555;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .featured-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--black);
            text-decoration: none;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            padding: 0.8rem 1.8rem;
            background: var(--green-primary);
            border-radius: 40px;
            transition: all 0.3s ease;
            align-self: flex-start;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .featured-link:hover {
            background: var(--black);
            color: white;
            transform: translateX(5px);
        }

        /* ===== СЕТКА НОВОСТЕЙ ===== */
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

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .news-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .news-card-image {
            width: 100%;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            position: relative;
        }

        .news-card-image.gradient-1 { background: linear-gradient(135deg, #00E5FF, #0066FF); }
        .news-card-image.gradient-2 { background: linear-gradient(135deg, #7AFD68, #00FF99); }
        .news-card-image.gradient-3 { background: linear-gradient(135deg, #FFD93D, #FF6B6B); }
        .news-card-image.gradient-4 { background: linear-gradient(135deg, #A29BFE, #6C5CE7); }
        .news-card-image.gradient-5 { background: linear-gradient(135deg, #FD79A8, #E84393); }
        .news-card-image.gradient-6 { background: linear-gradient(135deg, #89CAC7, #0066FF); }

        .news-card-category {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(255,255,255,0.95);
            color: var(--black);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
        }

        .news-card-content {
            padding: 1.8rem;
        }

        .news-card-date {
            font-size: 0.85rem;
            color: #999;
            margin-bottom: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .news-card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 0.8rem;
            line-height: 1.3;
        }

        .news-card-text {
            font-size: 0.95rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.2rem;
        }

        .news-card-link {
            color: var(--black);
            text-decoration: none;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: gap 0.3s ease;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .news-card:hover .news-card-link {
            gap: 0.8rem;
        }

        /* ===== АРХИВ ===== */
        .archive-section {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 3rem;
            color: white;
            margin-bottom: 3rem;
        }

        .archive-section .section-title {
            color: white;
        }

        .archive-section .section-title::after {
            background: linear-gradient(90deg, white, transparent);
        }

        .archive-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .archive-item {
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 4px solid var(--green-primary);
            cursor: pointer;
        }

        .archive-item:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(10px);
            border-left-color: white;
        }

        .archive-item-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex: 1;
        }

        .archive-date {
            font-size: 0.85rem;
            color: #aaa;
            font-weight: 600;
            min-width: 120px;
        }

        .archive-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .archive-arrow {
            font-size: 1.5rem;
            color: var(--green-primary);
        }

        /* ===== ПОДПИСКА ===== */
        .subscribe-section {
            background: linear-gradient(135deg, var(--green-primary), var(--green-secondary));
            border-radius: var(--border-radius);
            padding: 3rem;
            text-align: center;
            margin-bottom: 3rem;
        }

        .subscribe-section h2 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 1rem;
        }

        .subscribe-section p {
            font-size: 1.05rem;
            color: var(--black);
            opacity: 0.8;
            margin-bottom: 2rem;
        }

        .subscribe-form {
            display: flex;
            gap: 1rem;
            max-width: 500px;
            margin: 0 auto;
        }

        .subscribe-input {
            flex: 1;
            padding: 0.9rem 1.5rem;
            border: 2px solid var(--black);
            border-radius: 40px;
            font-size: 1rem;
            font-family: 'Roboto', sans-serif;
            background: white;
        }

        .subscribe-input:focus {
            outline: none;
            border-color: var(--black);
            box-shadow: 0 0 0 4px rgba(0,0,0,0.1);
        }

        .subscribe-btn {
            background: var(--black);
            color: white;
            border: none;
            padding: 0.9rem 2rem;
            border-radius: 40px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .subscribe-btn:hover {
            background: white;
            color: var(--black);
            transform: scale(1.05);
        }

        /* ===== МОДАЛЬНОЕ ОКНО ===== */
        .news-modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .news-modal-content {
            background: white;
            border-radius: 32px;
            max-width: 800px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .news-modal-close {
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
            z-index: 10;
        }

        .news-modal-close:hover {
            transform: scale(1.1);
            background: #c0392b;
        }

        .news-modal-image {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
        }

        .news-modal-body {
            padding: 3rem;
        }

        .news-modal-date {
            font-size: 0.9rem;
            color: #999;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .news-modal-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 1.5rem;
            line-height: 1.3;
        }

        .news-modal-text {
            font-size: 1.05rem;
            color: #333;
            line-height: 1.8;
        }

        .news-modal-text p {
            margin-bottom: 1.5rem;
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
            .news-container { padding: 0 1rem 2rem; }
            .news-hero { margin: 0 1rem 2rem; padding: 3rem 2rem; }
            .news-hero h1 { font-size: 2.5rem; }
            .featured-news { grid-template-columns: 1fr; }
            .featured-image { min-height: 250px; }
        }

        @media (max-width: 768px) {
            .nav-links { gap: 1rem; }
            .news-hero { padding: 2rem 1.5rem; }
            .news-hero h1 { font-size: 2rem; }
            .news-hero p { font-size: 1rem; }
            .news-grid { grid-template-columns: 1fr; }
            .featured-content { padding: 2rem; }
            .featured-title { font-size: 1.5rem; }
            .archive-item { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .archive-item-left { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
            .subscribe-form { flex-direction: column; }
            .footer-container { flex-direction: column; }
            .footer-nav { grid-template-columns: repeat(2, 1fr); }
            .archive-section, .subscribe-section { padding: 2rem; }
            .news-modal-body { padding: 2rem; }
            .news-modal-title { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <!-- Шапка -->
    <header class="header">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['user_role'] === 'teacher' || $_SESSION['user_role'] === 'admin'): ?>
                <a href="trainer.php" class="login-btn">👤 <?= htmlspecialchars($_SESSION['user_name']) ?></a>
            <?php else: ?>
                <a href="account.php" class="login-btn">👤 Аккаунт</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php" class="login-btn">вход</a>
        <?php endif; ?>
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
                <a href="news.php" class="active">новости</a>
            </div>
        </div>
    </nav>

    <!-- Герой -->
    <section class="news-hero">
        <h1>📰 Новости клуба</h1>
        <p>Следите за последними событиями, акциями и обновлениями Lili</p>
    </section>

    <div class="news-container">

        <!-- Главная новость -->
        <article class="featured-news" onclick="openNewsModal('featured')">
            <div class="featured-image">
                🎉
                <span class="featured-badge">ГЛАВНОЕ</span>
            </div>
            <div class="featured-content">
                <div class="featured-date">📅 1 июня 2026</div>
                <h2 class="featured-title">Акция: Делим карты пополам!</h2>
                <p class="featured-text">Весь июнь делим клубные карты пополам — выгода до 30%! Приведи друга и получи риверсы на свой счёт. 1 риверс = 1 рублю. Количество абонементов ограничено, успейте воспользоваться уникальным предложением!</p>
                <button class="featured-link" onclick="event.stopPropagation(); openNewsModal('featured')">Подробнее →</button>
            </div>
        </article>

        <!-- Последние новости -->
        <h2 class="section-title">Последние новости</h2>
        <div class="news-grid">
            <article class="news-card" onclick="openNewsModal('news1')">
                <div class="news-card-image gradient-1">
                    🏊
                    <span class="news-card-category">Бассейн</span>
                </div>
                <div class="news-card-content">
                    <div class="news-card-date">📅 25 мая 2026</div>
                    <h3 class="news-card-title">Открыта запись на аквааэробику</h3>
                    <p class="news-card-text">Стартуют новые группы по аквааэробике. Занятия проходят 3 раза в неделю под руководством сертифицированных инструкторов.</p>
                    <button class="news-card-link" onclick="event.stopPropagation(); openNewsModal('news1')">Читать далее →</button>
                </div>
            </article>

            <article class="news-card" onclick="openNewsModal('news2')">
                <div class="news-card-image gradient-2">
                    🧒
                    <span class="news-card-category">Детский клуб</span>
                </div>
                <div class="news-card-content">
                    <div class="news-card-date">📅 15 мая 2026</div>
                    <h3 class="news-card-title">Открытие детского клуба</h3>
                    <p class="news-card-text">Запустили новый детский клуб с бассейном, групповыми занятиями и игровой комнатой. Ждём маленьких спортсменов от 6 месяцев!</p>
                    <button class="news-card-link" onclick="event.stopPropagation(); openNewsModal('news2')">Читать далее →</button>
                </div>
            </article>

            <article class="news-card" onclick="openNewsModal('news3')">
                <div class="news-card-image gradient-3">
                    🏋️
                    <span class="news-card-category">Оборудование</span>
                </div>
                <div class="news-card-content">
                    <div class="news-card-date">📅 1 мая 2026</div>
                    <h3 class="news-card-title">Новое оборудование</h3>
                    <p class="news-card-text">Обновили тренажёрный зал: добавили 15 новых тренажёров Technogym и Life Fitness. Приходите оценивать!</p>
                    <button class="news-card-link" onclick="event.stopPropagation(); openNewsModal('news3')">Читать далее →</button>
                </div>
            </article>

            <article class="news-card" onclick="openNewsModal('news4')">
                <div class="news-card-image gradient-4">
                    🥊
                    <span class="news-card-category">Единоборства</span>
                </div>
                <div class="news-card-content">
                    <div class="news-card-date">📅 20 апреля 2026</div>
                    <h3 class="news-card-title">Турнир по боксу</h3>
                    <p class="news-card-text">Наши спортсмены завоевали 5 золотых медалей на краевом турнире по боксу. Поздравляем чемпионов!</p>
                    <button class="news-card-link" onclick="event.stopPropagation(); openNewsModal('news4')">Читать далее →</button>
                </div>
            </article>

            <article class="news-card" onclick="openNewsModal('news5')">
                <div class="news-card-image gradient-5">
                    🧘
                    <span class="news-card-category">Йога</span>
                </div>
                <div class="news-card-content">
                    <div class="news-card-date">📅 10 апреля 2026</div>
                    <h3 class="news-card-title">Марафон йоги</h3>
                    <p class="news-card-text">Приглашаем на недельный марафон йоги с известными мастерами. Специальные цены для участников!</p>
                    <button class="news-card-link" onclick="event.stopPropagation(); openNewsModal('news5')">Читать далее →</button>
                </div>
            </article>

            <article class="news-card" onclick="openNewsModal('news6')">
                <div class="news-card-image gradient-6">
                    🏆
                    <span class="news-card-category">Соревнования</span>
                </div>
                <div class="news-card-content">
                    <div class="news-card-date">📅 1 апреля 2026</div>
                    <h3 class="news-card-title">Внутренние соревнования</h3>
                    <p class="news-card-text">15 июня пройдут внутренние соревнования по плаванию. Призовой фонд и грамоты для всех участников.</p>
                    <button class="news-card-link" onclick="event.stopPropagation(); openNewsModal('news6')">Читать далее →</button>
                </div>
            </article>
        </div>

        <!-- Архив -->
        <div class="archive-section">
            <h2 class="section-title">Архив новостей</h2>
            <div class="archive-list">
                <div class="archive-item" onclick="openNewsModal('archive1')">
                    <div class="archive-item-left">
                        <span class="archive-date">25 марта 2026</span>
                        <span class="archive-title">Обновление расписания групповых программ</span>
                    </div>
                    <span class="archive-arrow">→</span>
                </div>
                <div class="archive-item" onclick="openNewsModal('archive2')">
                    <div class="archive-item-left">
                        <span class="archive-date">15 марта 2026</span>
                        <span class="archive-title">Новый тренер по плаванию — Данил Нефедов</span>
                    </div>
                    <span class="archive-arrow">→</span>
                </div>
                <div class="archive-item" onclick="openNewsModal('archive3')">
                    <div class="archive-item-left">
                        <span class="archive-date">1 марта 2026</span>
                        <span class="archive-title">Весенняя акция: скидка 20% на все абонементы</span>
                    </div>
                    <span class="archive-arrow">→</span>
                </div>
                <div class="archive-item" onclick="openNewsModal('archive4')">
                    <div class="archive-item-left">
                        <span class="archive-date">15 февраля 2026</span>
                        <span class="archive-title">Открытие новой зоны CrossFit</span>
                    </div>
                    <span class="archive-arrow">→</span>
                </div>
                <div class="archive-item" onclick="openNewsModal('archive5')">
                    <div class="archive-item-left">
                        <span class="archive-date">1 февраля 2026</span>
                        <span class="archive-title">Мастер-класс по тхэквондо от Людмилы Ушаковой</span>
                    </div>
                    <span class="archive-arrow">→</span>
                </div>
            </div>
        </div>

        <!-- Подписка -->
        <section class="subscribe-section">
            <h2>Будьте в курсе событий!</h2>
            <p>Подпишитесь на рассылку и получайте новости клуба первыми</p>
            <form class="subscribe-form" onsubmit="event.preventDefault(); alert('Спасибо за подписку!');">
                <input type="email" class="subscribe-input" placeholder="Ваш email" required>
                <button type="submit" class="subscribe-btn">Подписаться</button>
            </form>
        </section>

    </div>

    <!-- Модальное окно новости -->
    <div id="newsModal" class="news-modal">
        <div class="news-modal-content">
            <button class="news-modal-close" onclick="closeNewsModal()">×</button>
            <div id="newsModalImage" class="news-modal-image"></div>
            <div class="news-modal-body">
                <div id="newsModalDate" class="news-modal-date"></div>
                <h2 id="newsModalTitle" class="news-modal-title"></h2>
                <div id="newsModalText" class="news-modal-text"></div>
            </div>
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
        // Данные новостей
        const newsData = {
            'featured': {
                emoji: '🎉',
                gradient: 'linear-gradient(135deg, #FF6B35, #FFD93D)',
                date: '📅 1 июня 2026',
                title: 'Акция: Делим карты пополам!',
                text: `
                    <p>Весь июнь делим клубные карты пополам — выгода до 30%! Это уникальная возможность приобрести абонемент в наш клуб по специальной цене.</p>
                    <p><strong>Как это работает:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>Покупаете любую клубную карту</li>
                        <li>Приводите друга</li>
                        <li>Оба получаете скидку 30%</li>
                        <li>Получаете риверсы на свой счёт (1 риверс = 1 рубль)</li>
                    </ul>
                    <p><strong>Что такое риверсы?</strong></p>
                    <p>Риверсы — это наша внутренняя валюта, которую можно тратить на дополнительные услуги клуба: персональные тренировки, массаж, кафе и многое другое.</p>
                    <p><em>Количество абонементов ограничено. Акция действует с 1 по 30 июня 2026 года.</em></p>
                `
            },
            'news1': {
                emoji: '🏊',
                gradient: 'linear-gradient(135deg, #00E5FF, #0066FF)',
                date: '📅 25 мая 2026',
                title: 'Открыта запись на аквааэробику',
                text: `
                    <p>Рады сообщить об открытии новых групп по аквааэробике! Это отличный способ поддерживать форму и получать удовольствие от тренировок.</p>
                    <p><strong>Расписание:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>Понедельник, среда, пятница — 18:00</li>
                        <li>Вторник, четверг — 10:00</li>
                    </ul>
                    <p>Занятия проходят под руководством сертифицированных инструкторов с многолетним опытом работы. В группе до 12 человек, что позволяет уделить внимание каждому.</p>
                    <p><strong>Что нужно:</strong> купальник/плавки, шапочка для бассейна, полотенце. Всё остальное оборудование предоставляется клубом.</p>
                    <p>Запись открыта по телефону +7 99999999 или через личный кабинет.</p>
                `
            },
            'news2': {
                emoji: '🧒',
                gradient: 'linear-gradient(135deg, #7AFD68, #00FF99)',
                date: '📅 15 мая 2026',
                title: 'Открытие детского клуба',
                text: `
                    <p>С гордостью объявляем об открытии нашего нового детского клуба! Теперь у нас есть всё для всестороннего развития ваших детей.</p>
                    <p><strong>Что включает детский клуб:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>Тёплый бассейн для малышей (температура воды 30-32°C)</li>
                        <li>Групповые занятия по плаванию, гимнастике и ОФП</li>
                        <li>Игровая комната площадью 140 м²</li>
                        <li>Детские раздевалки с душем</li>
                        <li>Комната для родителей с зоной отдыха</li>
                    </ul>
                    <p><strong>Возрастные группы:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>6 месяцев - 2 года: «Мама + малыш»</li>
                        <li>3-5 лет: дошкольная группа</li>
                        <li>6-10 лет: младшая группа</li>
                        <li>11-14 лет: старшая группа</li>
                    </ul>
                    <p>Все тренеры имеют педагогическое образование и опыт работы с детьми. Ждём ваших маленьких спортсменов!</p>
                `
            },
            'news3': {
                emoji: '🏋️',
                gradient: 'linear-gradient(135deg, #FFD93D, #FF6B6B)',
                date: '📅 1 мая 2026',
                title: 'Новое оборудование',
                text: `
                    <p>Мы постоянно работаем над улучшением нашего клуба! В этом месяце мы обновили тренажёрный зал, добавив 15 новых тренажёров премиум-класса.</p>
                    <p><strong>Что нового:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>5 беговых дорожек Technogym Excite Run</li>
                        <li>4 эллиптических тренажёра Life Fitness</li>
                        <li>3 силовые рамы для приседаний и жима</li>
                        <li>2 гребных тренажёра Concept2</li>
                        <li>1 функциональная зона с канатами и тумбами</li>
                    </ul>
                    <p>Все тренажёры оснащены современными мониторами с возможностью подключения пульсометров и отслеживания прогресса.</p>
                    <p>Приходите оценивать обновления! Наши тренеры помогут разобраться с новым оборудованием.</p>
                `
            },
            'news4': {
                emoji: '🥊',
                gradient: 'linear-gradient(135deg, #A29BFE, #6C5CE7)',
                date: '📅 20 апреля 2026',
                title: 'Турнир по боксу',
                text: `
                    <p>Наши спортсмены блестяще выступили на краевом турнире по боксу! Поздравляем чемпионов!</p>
                    <p><strong>Результаты:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>🥇 5 золотых медалей</li>
                        <li>🥈 3 серебряные медали</li>
                        <li>🥉 2 бронзовые медали</li>
                    </ul>
                    <p>Турнир проходил в Барнауле и собрал более 200 спортсменов со всего Алтайского края. Наши бойцы показали отличную подготовку и волю к победе.</p>
                    <p>Отдельная благодарность тренеру Дмитрию Дроздову за подготовку чемпионов!</p>
                    <p><em>Хотите заниматься боксом? Запись открыта для всех желающих от 12 лет.</em></p>
                `
            },
            'news5': {
                emoji: '🧘',
                gradient: 'linear-gradient(135deg, #FD79A8, #E84393)',
                date: '📅 10 апреля 2026',
                title: 'Марафон йоги',
                text: `
                    <p>Приглашаем всех любителей йоги на недельный марафон с известными мастерами!</p>
                    <p><strong>Программа марафона:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>Понедельник: Хатха-йога (базовый уровень)</li>
                        <li>Вторник: Виньяса-флоу (средний уровень)</li>
                        <li>Среда: Инь-йога (расслабление)</li>
                        <li>Четверг: Аштанга-виньяса (продвинутый)</li>
                        <li>Пятница: Йога-нидра (медитация)</li>
                        <li>Суббота: Открытый класс (все уровни)</li>
                        <li>Воскресенье: Йога на природе</li>
                    </ul>
                    <p><strong>Специальные условия:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>Скидка 20% для участников марафона</li>
                        <li>Бесплатный коврик для йоги в подарок</li>
                        <li>Чайная церемония после каждого занятия</li>
                    </ul>
                    <p>Количество мест ограничено. Запись по телефону +7 99999999.</p>
                `
            },
            'news6': {
                emoji: '🏆',
                gradient: 'linear-gradient(135deg, #89CAC7, #0066FF)',
                date: '📅 1 апреля 2026',
                title: 'Внутренние соревнования',
                text: `
                    <p>15 июня 2026 года приглашаем всех желающих принять участие во внутренних соревнованиях по плаванию!</p>
                    <p><strong>Дисциплины:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>50 м вольным стилем</li>
                        <li>100 м вольным стилем</li>
                        <li>50 м на спине</li>
                        <li>50 м брассом</li>
                        <li>Эстафета 4×50 м</li>
                    </ul>
                    <p><strong>Возрастные категории:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>Дети 7-10 лет</li>
                        <li>Дети 11-14 лет</li>
                        <li>Юниоры 15-18 лет</li>
                        <li>Взрослые 19+ лет</li>
                    </ul>
                    <p><strong>Призы:</strong></p>
                    <ul style="margin: 1rem 0; padding-left: 2rem;">
                        <li>🥇 1 место: абонемент на 1 месяц + кубок</li>
                        <li>🥈 2 место: 50% скидка на абонемент + медаль</li>
                        <li>🥉 3 место: 30% скидка на абонемент + медаль</li>
                        <li>Все участники получат грамоты</li>
                    </ul>
                    <p>Регистрация до 10 июня. Участие бесплатное для членов клуба.</p>
                `
            },
            'archive1': {
                emoji: '📅',
                gradient: 'linear-gradient(135deg, #89CAC7, #0066FF)',
                date: '📅 25 марта 2026',
                title: 'Обновление расписания групповых программ',
                text: '<p>С 1 апреля вступает в силу новое расписание групповых программ. Добавлены новые занятия по пилатесу, стретчингу и функциональному тренингу. Проверьте актуальное расписание на сайте или в приложении.</p>'
            },
            'archive2': {
                emoji: '🏊',
                gradient: 'linear-gradient(135deg, #00E5FF, #0066FF)',
                date: '📅 15 марта 2026',
                title: 'Новый тренер по плаванию — Данил Нефедов',
                text: '<p>Рады представить нового тренера по плаванию — Данила Нефедова! Кандидат в мастера спорта, судья 1 категории. Специализация: спортивное плавание, подготовка к соревнованиям. Запись на персональные тренировки открыта.</p>'
            },
            'archive3': {
                emoji: '',
                gradient: 'linear-gradient(135deg, #FFD93D, #FF6B6B)',
                date: '📅 1 марта 2026',
                title: 'Весенняя акция: скидка 20% на все абонементы',
                text: '<p>В честь начала весны дарим скидку 20% на все виды абонементов! Акция действует до 31 марта. Успейте приобрести карту мечты по выгодной цене!</p>'
            },
            'archive4': {
                emoji: '💪',
                gradient: 'linear-gradient(135deg, #A29BFE, #6C5CE7)',
                date: '📅 15 февраля 2026',
                title: 'Открытие новой зоны CrossFit',
                text: '<p>Открыта новая функциональная зона для CrossFit тренировок! 100 м² пространства с профессиональным оборудованием: тумбы, канаты, гири, аэробайки, гребные тренажёры. Групповые занятия ежедневно.</p>'
            },
            'archive5': {
                emoji: '🥋',
                gradient: 'linear-gradient(135deg, #FD79A8, #E84393)',
                date: '📅 1 февраля 2026',
                title: 'Мастер-класс по тхэквондо от Людмилы Ушаковой',
                text: '<p>15 февраля чемпионка Европы по тхэквондо Людмила Ушакова проведёт открытый мастер-класс! Бесплатное занятие для всех желающих. Начало в 14:00. Необходима предварительная запись.</p>'
            }
        };

        function openNewsModal(newsId) {
            const news = newsData[newsId];
            if (!news) return;

            const modal = document.getElementById('newsModal');
            const modalImage = document.getElementById('newsModalImage');
            const modalDate = document.getElementById('newsModalDate');
            const modalTitle = document.getElementById('newsModalTitle');
            const modalText = document.getElementById('newsModalText');

            modalImage.style.background = news.gradient;
            modalImage.innerHTML = news.emoji;
            modalDate.innerHTML = news.date;
            modalTitle.textContent = news.title;
            modalText.innerHTML = news.text;

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeNewsModal() {
            const modal = document.getElementById('newsModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Закрытие модалки по клику вне
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('newsModal');
            if (event.target === modal) {
                closeNewsModal();
            }
        });

        // Закрытие по Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeNewsModal();
            }
        });
    </script>

</body>
</html>