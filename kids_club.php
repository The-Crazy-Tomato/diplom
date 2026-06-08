<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Детский клуб | Lili - клуб здоровья</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #FDF6E5;
            color: #2d2d2d;
            line-height: 1.5;
        }

        :root {
            --green-primary: #7AFD68;
            --green-secondary: #89CAC7;
            --green-kids: #A3E89A;
            --blue: #0066FF;
            --green-card: #00FF99;
            --cyan: #00E5FF;
            --black: #1a1a1a;
            --border-radius: 32px;
        }

        h1, h2, h3, h4 {
            font-family: 'Montserrat', sans-serif;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* ===== ШАПКА ===== */
        .header {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: flex-end;
        }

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

        .login-btn:hover {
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

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .nav-row a {
            color: var(--black);
            text-decoration: none;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .nav-row a:hover, .nav-row a.active {
            color: white;
        }

        /* ===== ОПИСАНИЕ ДЕТСКОГО КЛУБА ===== */
        .kids-description {
            background: var(--green-kids);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
        }

        .kids-description h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: var(--black);
        }

        .kids-description p {
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 1rem;
            color: var(--black);
        }

        .kids-description ul {
            margin: 1.5rem 0;
            padding-left: 2rem;
        }

        .kids-description li {
            margin-bottom: 0.8rem;
            line-height: 1.6;
        }

        .kids-description h3 {
            font-size: 1.3rem;
            margin: 2rem 0 1rem;
            font-weight: 700;
        }

        /* ===== ГРУППОВАЯ ПРОГРАММА ===== */
        .group-program {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .group-program-layout {
            display: flex;
            gap: 3rem;
            align-items: flex-start;
        }

        .group-program-left {
            flex: 0 0 280px;
            position: sticky;
            top: 2rem;
        }

        .group-program-left h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .btn-schedule {
            background: var(--green-secondary);
            border: none;
            color: var(--black);
            padding: 0.8rem 2rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-schedule:hover {
            background: white;
            transform: translateY(-2px);
        }

        .group-program-right {
            flex: 1;
        }

        /* Мозаика программ */
        .programs-mosaic {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: auto auto auto;
            gap: 1.5rem;
        }

        .program-card {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            min-height: 180px;
        }

        .program-card:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .program-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .program-card-label {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--green-secondary);
            color: var(--black);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            max-width: 80%;
            line-height: 1.3;
        }

        /* Размеры карточек в мозаике */
        .program-card.size-small {
            grid-column: span 1;
            grid-row: span 1;
            border-radius: 24px 24px 24px 60px;
        }

        .program-card.size-tall {
            grid-column: span 1;
            grid-row: span 2;
            min-height: 380px;
            border-radius: 80px 24px 24px 24px;
        }

        .program-card.size-wide {
            grid-column: span 2;
            grid-row: span 1;
            min-height: 220px;
            border-radius: 24px 80px 24px 24px;
        }

        .program-card.size-large {
            grid-column: span 2;
            grid-row: span 1;
            min-height: 220px;
            border-radius: 80px 24px 24px 24px;
        }

        /* ===== МОДАЛЬНОЕ ОКНО ПРОГРАММЫ ===== */
        .program-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            overflow-y: auto;
        }

        .program-modal-content {
            background: white;
            border-radius: 32px;
            max-width: 700px;
            width: 100%;
            padding: 3rem;
            position: relative;
            animation: slideUp 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .program-modal-close {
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

        .program-modal-close:hover {
            transform: scale(1.1);
        }

        .program-modal h2 {
            font-size: 2rem;
            color: var(--black);
            margin-bottom: 1.5rem;
        }

        .program-modal p {
            line-height: 1.7;
            margin-bottom: 1rem;
            color: #333;
        }

        /* ===== КАРТИНКА ПОСЛЕ ПРОГРАММ ===== */
        .kids-image-section {
            margin: 0 2rem 3rem;
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .kids-image-section img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* ===== РАСПИСАНИЕ ДЕТСКИХ ЗАНЯТИЙ ===== */
        .kids-schedule {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .kids-schedule h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: 100px repeat(6, 1fr);
            gap: 0.8rem;
            overflow-x: auto;
        }

        .schedule-header-cell {
            background: #333;
            padding: 1rem;
            border-radius: 16px;
            text-align: center;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
        }

        .time-cell {
            background: #333;
            padding: 1rem;
            border-radius: 16px;
            text-align: center;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .schedule-cell {
            background: #3a3a3a;
            border-radius: 16px;
            min-height: 80px;
            padding: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .schedule-cell:hover {
            transform: scale(1.05);
        }

        .schedule-cell.filled {
            cursor: pointer;
        }

        .schedule-cell.filled:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .schedule-cell.blue {
            background: #1E88E5;
            color: white;
            font-weight: 600;
        }

        .schedule-cell.green {
            background: #43E97B;
            color: var(--black);
            font-weight: 600;
        }

        .schedule-cell.cyan {
            background: #00E5FF;
            color: var(--black);
            font-weight: 600;
        }

        /* Модальное окно расписания */
        .schedule-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .schedule-modal-content {
            background: white;
            border-radius: 32px;
            max-width: 600px;
            width: 100%;
            padding: 2.5rem;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        .schedule-modal-close {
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

        .schedule-modal-close:hover {
            transform: scale(1.1);
        }

        .schedule-modal h2 {
            font-size: 2rem;
            color: var(--black);
            margin-bottom: 1.5rem;
        }

        .schedule-modal p {
            line-height: 1.6;
            margin-bottom: 1rem;
            color: #333;
        }

        .schedule-modal-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #eee;
        }

        .schedule-modal-info-item {
            text-align: center;
        }

        .schedule-modal-info-item label {
            display: block;
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .schedule-modal-info-item span {
            display: block;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--black);
        }

        /* ===== КОМАНДА ТРЕНЕРОВ ===== */
        .team-section {
            margin: 0 2rem 3rem;
        }

        .team-container {
            display: flex;
            gap: 2rem;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .team-list {
            background: var(--green-kids);
            padding: 3rem;
            flex: 0 0 350px;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
        }

        .team-list h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2rem;
            color: var(--black);
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .team-member {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .team-member:hover {
            transform: scale(1.1);
        }

        .team-member img {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .team-detail {
            flex: 1;
            padding: 3rem;
            display: flex;
            gap: 2rem;
            align-items: flex-start;
        }

        .trainer-photo {
            flex: 0 0 200px;
        }

        .trainer-photo img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .trainer-info {
            flex: 1;
        }

        .trainer-info h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--black);
        }

        .trainer-position {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .trainer-info h4 {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 1.5rem 0 1rem;
            color: var(--black);
        }

        .trainer-info ul {
            margin: 1rem 0;
            padding-left: 2rem;
        }

        .trainer-info li {
            margin-bottom: 0.8rem;
            line-height: 1.6;
        }

        .trainer-info p {
            line-height: 1.7;
            margin-bottom: 1rem;
        }

        .education-item {
            margin-bottom: 1.5rem;
        }

        .education-item strong {
            display: block;
            margin-bottom: 0.3rem;
        }

        .education-item .years {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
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

        .footer-logo {
            flex: 1;
            min-width: 200px;
        }

        .footer-logo h1 {
            font-size: 3rem;
            font-weight: 800;
            font-style: italic;
            margin-bottom: 1rem;
            color: white;
        }

        .footer-logo p {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .footer-nav {
            flex: 2;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .footer-nav a {
            color: var(--black);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .footer-nav a:hover {
            color: white;
        }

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
            .nav-bar {
                margin: 0 1rem 2rem;
            }
            
            .kids-description, .group-program, .kids-schedule {
                margin: 0 1rem 2rem;
                padding: 2rem;
            }

            .group-program-layout {
                flex-direction: column;
            }

            .group-program-left {
                flex: none;
                position: static;
            }

            .programs-mosaic {
                grid-template-columns: repeat(2, 1fr);
            }

            .program-card.size-wide,
            .program-card.size-large {
                grid-column: span 2;
            }

            .team-container {
                flex-direction: column;
            }
            
            .team-list {
                flex: none;
                border-radius: var(--border-radius) var(--border-radius) 0 0;
            }
            
            .team-detail {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                gap: 1rem;
            }
            
            .kids-description h1 {
                font-size: 1.8rem;
            }
            
            .programs-mosaic {
                grid-template-columns: 1fr;
            }

            .program-card.size-wide,
            .program-card.size-large,
            .program-card.size-tall {
                grid-column: span 1;
                grid-row: span 1;
                min-height: 250px;
            }
            
            .schedule-grid {
                grid-template-columns: 80px repeat(6, minmax(100px, 1fr));
                font-size: 0.8rem;
            }

            .team-section {
                margin: 0 1rem 2rem;
            }
            
            .team-list, .team-detail {
                padding: 2rem;
            }
            
            .team-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
            }
            
            .trainer-photo img {
                width: 150px;
                height: 150px;
            }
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

    <!-- Навигация по центру -->
    <nav class="nav-bar">
        <div class="nav-links">
            <div class="nav-row">
                <a href="index.php">Главная</a>
                <a href="fitness.php">Фитнес</a>
                <a href="kids_club.php" class="active">Детский клуб</a>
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

    <!-- Описание детского клуба -->
    <section class="kids-description">
        <h1>Детский клуб</h1>
        <p>Детский клуб — это увлекательный мир фитнеса и спорта для детей от 6 месяцев до 14 лет. Комплекс занятий, направленный на всестороннее и гармоничное развитие ребенка.</p>
        
        <p>Детский центр расположен в одном из перспективных районов города, с хорошей транспортной развязкой, что позволяет без проблем добраться до места.</p>
        
        <p>В нашем центре все продумано до мелочей:</p>
        <ul>
            <li>два просторных зала для тренировок на первом этаже, что создает более комфортные и безопасные условия для ребенка;</li>
            <li>учебный класс — просторный современный зал для занятий интеллектуальными и творческими программами, оборудован всей необходимой техникой для проведения занятий на высшем уровне;</li>
            <li>спортивный зал для игровых видов спорта;</li>
            <li>теплый бассейн для занятий с детьми от 6 месяцев;</li>
            <li>спортивный бассейн для индивидуальных и групповых занятий для детей от 5-ти лет;</li>
            <li>детские раздевалки с душем для девочек и мальчиков;</li>
            <li>детская комната площадью 140 м², которая позволяет с интересом и пользой провести время в ожидании родителей. Она включает в себя детский игровой комплекс, аэрохоккей, зону активных игр и творческих занятий. Ни один ребенок не останется без дела, ведь мы поможем максимально быстро адаптироваться Вашему ребенку и найдём ему занятие по интересам;</li>
            <li>отдельный вход для детей;</li>
            <li>ресторан, в котором ваш ребенок может полноценно покушать до школы и после, а также отпраздновать День рождения.</li>
        </ul>
        
        <p>Мы ценим каждого нашего маленького клиента и считаем, что юные спортсмены способны свернуть горы, а наши тренеры помогут и направят их в это увлекательный мир спорта и знаний.</p>
        
        <p>Тренировки по фитнесу проводят только опытные инструкторы с педагогическим образованием. Среди них Мастера и Кандидаты в Мастера спорта.</p>
        
        <p>Для вашего удобства мы открыли большое разнообразие направлений по детскому фитнесу для детей от 3-х лет, попробовав которые, ребенок может выбрать занятия по интересам:</p>
        
        <h3>Спортивные секции:</h3>
        <ul>
            <li>Боевые искусства</li>
            <li>Воздушная акробатика</li>
            <li>Танцевальные направления</li>
            <li>Художественная гимнастика</li>
            <li>Функциональная подготовка</li>
            <li>Тренажерный зал</li>
            <li>Воркаут</li>
            <li>Профилактика нарушений осанки и плоскостопия</li>
            <li>Реабилитационные занятия</li>
            <li>Плавание</li>
        </ul>
        
        <h3>Игровые виды спорта:</h3>
        <ul>
            <li>Баскетбол</li>
            <li>Волейбол</li>
            <li>Большой теннис</li>
            <li>Водное поло</li>
        </ul>
        
        <h3>Студии всестороннего развития:</h3>
        <ul>
            <li>Театральная студия</li>
            <li>Развивающие занятия</li>
            <li>ИЗО-студия</li>
            <li>Творческие мастер-классы</li>
        </ul>
        
        <p>Наши специалисты с высшим педагогическим образованием и многолетним опытом работы преподавания легко замотивируют и включат ребенка в процесс познавательной деятельности.</p>
        
        <h3>Подготовка к школе:</h3>
        <p>Квалифицированные педагоги помогут вашему ребенку быстрее адаптироваться к школьной программе на занятиях, которые проходят 3 раза в неделю.</p>
        
        <h3>Группы продлённого дня:</h3>
        <p>Вам не придется ломать голову, чем занять ребенка после школы. Всю организацию мы берем на себя! Двухразовое питание в ресторане, помощь в выполнении домашнего задания, развитие эмоционального интеллекта, ежедневные тренировки в бассейне и на суше.</p>
        
        <h3>Каникулы:</h3>
        <p>Независимо от времени года мы готовы организовать досуг вашего ребенка во время каникул максимально комфортно и весело! Прочь от гаджетов и экранов телевизоров! Пока родители на работе, ребенок активно проводит время в кругу друзей и квалифицированных тренеров. Спорт, свежий воздух, активные игры и развлечения ждут Вашего ребенка на школьных каникулах.</p>
        
        <h3>Праздники и мероприятия:</h3>
        <p>Детский Центр с радостью возьмет на себя ответственность в организации Дня рождения ребенка, проведение спортивных квестов для учащихся школ, а также мы с радостью пригласим Вас на внутриклубные мероприятия и показательные выступления детей.</p>
        
        <p>Занятия спортом дают ребенку уверенность в себе и своих силах, а также насыщают кровь кислородом, что способствует улучшению мозговой деятельности. Кроме того, посещая тренировки, ребенок сможет завести новые знакомства, найти друзей и просто отлично провести время!</p>
    </section>

    <!-- Групповая программа -->
    <section class="group-program">
        <div class="group-program-layout">
            <div class="group-program-left">
                <h2>Групповая программа</h2>
                <button class="btn-schedule" onclick="document.querySelector('.kids-schedule').scrollIntoView({behavior: 'smooth'})">расписание</button>
            </div>
            
            <div class="group-program-right">
                <div class="programs-mosaic">
                    <!-- Ряд 1 -->
                    <div class="program-card size-small" onclick="openProgramModal('aerial')">
                        <img src="image/aerial.png" alt="Воздушная гимнастика" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Воздушная+гимнастика'">
                        <div class="program-card-label">Воздушная гимнастика (7-13 лет)</div>
                    </div>
                    
                    <div class="program-card size-wide" onclick="openProgramModal('aerial-ring')">
                        <img src="image/aerial-ring.png" alt="Воздушная гимнастика - кольцо" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Кольцо'">
                        <div class="program-card-label">Воздушная гимнастика кольцо (9-16 лет)</div>
                    </div>
                    
                    <!-- Ряд 2 -->
                    <div class="program-card size-wide" onclick="openProgramModal('hammock')">
                        <img src="image/hammock.png" alt="Высокий гамак" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Высокий+гамак'">
                        <div class="program-card-label" style="left: auto; right: 1rem;">Высокий гамак (9-16 лет)</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('healthy-back')">
                        <img src="image/healthy-back.png" alt="Здоровая спина" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Здоровая+спина'">
                        <div class="program-card-label">Здоровая спина (7-12 лет)</div>
                    </div>
                    
                    <!-- Ряд 3 -->
                    <div class="program-card size-small" onclick="openProgramModal('gym')">
                        <img src="image/gym.png" alt="Тренажёрный зал" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Тренажёрный+зал'">
                        <div class="program-card-label">Тренажёрный зал (12-16 лет)</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('pool')">
                        <img src="image/pool.png" alt="Занятия в бассейне" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Бассейн'">
                        <div class="program-card-label">Занятия в бассейне</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Картинка после программ -->
    <section class="kids-image-section">
        <img src="image/kids-banner.png" alt="Детский клуб" onerror="this.src='https://via.placeholder.com/1400x500/A3E89A/333?text=Детский+клуб+Lili'">
    </section>

    <!-- Расписание детских занятий -->
    <section class="kids-schedule">
        <h2>Расписание детских занятий</h2>
        
        <div class="schedule-grid">
            <!-- Заголовки дней -->
            <div class="schedule-header-cell">Время</div>
            <div class="schedule-header-cell">Понедельник</div>
            <div class="schedule-header-cell">Вторник</div>
            <div class="schedule-header-cell">Среда</div>
            <div class="schedule-header-cell">Четверг</div>
            <div class="schedule-header-cell">Пятница</div>
            <div class="schedule-header-cell">Суббота</div>
            
            <!-- 9:00 -->
            <div class="time-cell">9:00</div>
            <div class="schedule-cell filled green" data-name="Художественная гимнастика" data-desc="Игровые занятия для самых маленьких, направленные на развитие гибкости, координации и музыкальности." data-start="09:00" data-end="09:45" data-duration="45мин">Художественная гимнастика (3-6 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Художественная гимнастика" data-desc="Игровые занятия для самых маленьких, направленные на развитие гибкости, координации и музыкальности." data-start="09:00" data-end="09:45" data-duration="45мин">Художественная гимнастика (3-6 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Художественная гимнастика" data-desc="Игровые занятия для самых маленьких, направленные на развитие гибкости, координации и музыкальности." data-start="09:00" data-end="09:45" data-duration="45мин">Художественная гимнастика (3-6 лет)</div>
            <div class="schedule-cell filled cyan" data-name="Арт-студия" data-desc="Творческие занятия для детей, включающие рисование, лепку, аппликацию и другие виды искусства." data-start="09:00" data-end="10:00" data-duration="60мин">Арт-студия (6-12 лет)</div>
            
            <!-- 10:00 -->
            <div class="time-cell">10:00</div>
            <div class="schedule-cell filled blue" data-name="Воздушная гимнастика" data-desc="Занятие на тканях, направленное на всестороннее развитие гибкости и баланса, а также на игру с гравитацией." data-start="10:00" data-end="10:45" data-duration="45мин">Воздушная гимнастика (7-13 лет)</div>
            <div class="schedule-cell filled cyan" data-name="Занятия в бассейне" data-desc="Занятия в бассейне для детей. Развивают координацию, укрепляют иммунитет и мышцы." data-start="10:00" data-end="11:00" data-duration="60мин">Занятия в бассейне</div>
            <div class="schedule-cell filled blue" data-name="Воздушная гимнастика" data-desc="Занятие на тканях, направленное на всестороннее развитие гибкости и баланса." data-start="10:00" data-end="10:45" data-duration="45мин">Воздушная гимнастика (7-13 лет)</div>
            <div class="schedule-cell filled cyan" data-name="Занятия в бассейне" data-desc="Занятия в бассейне для детей." data-start="10:00" data-end="11:00" data-duration="60мин">Занятия в бассейне</div>
            <div class="schedule-cell filled blue" data-name="Воздушная гимнастика" data-desc="Занятие на тканях, направленное на всестороннее развитие гибкости и баланса." data-start="10:00" data-end="10:45" data-duration="45мин">Воздушная гимнастика (7-13 лет)</div>
            <div class="schedule-cell"></div>
            
            <!-- 11:00 -->
            <div class="time-cell">11:00</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Здоровая спина" data-desc="Программа направлена на профилактику нарушений осанки и укрепление мышц спины." data-start="11:00" data-end="11:45" data-duration="45мин">Здоровая спина (7-12 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Здоровая спина" data-desc="Программа направлена на профилактику нарушений осанки и укрепление мышц спины." data-start="11:00" data-end="11:45" data-duration="45мин">Здоровая спина (7-12 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue" data-name="Чирлидинг" data-desc="Энергичный вид спорта, сочетающий элементы гимнастики, танца и акробатики." data-start="11:00" data-end="12:00" data-duration="60мин">Чирлидинг (7-13 лет)</div>
            
            <!-- 12:00 -->
            <div class="time-cell">12:00</div>
            <div class="schedule-cell filled cyan" data-name="Воздушная гимнастика - кольцо" data-desc="Воздушное кольцо — один из самых зрелищных снарядов в воздушной гимнастике. Развивает силу, гибкость и координацию." data-start="12:00" data-end="13:00" data-duration="60мин">Воздушная гимнастика - кольцо (9-16 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Воздушная гимнастика - кольцо" data-desc="Воздушное кольцо — один из самых зрелищных снарядов в воздушной гимнастике." data-start="12:00" data-end="13:00" data-duration="60мин">Воздушная гимнастика - кольцо (9-16 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Воздушная гимнастика - кольцо" data-desc="Воздушное кольцо — один из самых зрелищных снарядов в воздушной гимнастике." data-start="12:00" data-end="13:00" data-duration="60мин">Воздушная гимнастика - кольцо (9-16 лет)</div>
            <div class="schedule-cell"></div>
            
            <!-- 13:00 -->
            <div class="time-cell">13:00</div>
            <div class="schedule-cell filled blue" data-name="Высокий гамак" data-desc="Увлекательное занятие на специальном снаряде, который позволяет выполнять различные акробатические элементы в воздухе." data-start="13:00" data-end="14:00" data-duration="60мин">Высокий гамак (9-16 лет)</div>
            <div class="schedule-cell filled green" data-name="Тренажёрный зал" data-desc="Занятия в тренажёрном зале для подростков под руководством опытного тренера." data-start="13:00" data-end="14:00" data-duration="60мин">Тренажёрный зал (12-16 лет)</div>
            <div class="schedule-cell filled blue" data-name="Высокий гамак" data-desc="Увлекательное занятие на специальном снаряде." data-start="13:00" data-end="14:00" data-duration="60мин">Высокий гамак (9-16 лет)</div>
            <div class="schedule-cell filled green" data-name="Тренажёрный зал" data-desc="Занятия в тренажёрном зале для подростков." data-start="13:00" data-end="14:00" data-duration="60мин">Тренажёрный зал (12-16 лет)</div>
            <div class="schedule-cell filled blue" data-name="Высокий гамак" data-desc="Увлекательное занятие на специальном снаряде." data-start="13:00" data-end="14:00" data-duration="60мин">Высокий гамак (9-16 лет)</div>
            <div class="schedule-cell"></div>
            
            <!-- 14:00 -->
            <div class="time-cell">14:00</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Чирлидинг" data-desc="Энергичный вид спорта, сочетающий элементы гимнастики, танца и акробатики." data-start="14:00" data-end="15:00" data-duration="60мин">Чирлидинг (7-13 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Чирлидинг" data-desc="Энергичный вид спорта." data-start="14:00" data-end="15:00" data-duration="60мин">Чирлидинг (7-13 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Художественная гимнастика" data-desc="Игровые занятия для самых маленьких." data-start="14:00" data-end="14:45" data-duration="45мин">Художественная гимнастика (3-6 лет)</div>
            
            <!-- 15:00 -->
            <div class="time-cell">15:00</div>
            <div class="schedule-cell filled green" data-name="Арт-студия" data-desc="Творческие занятия для детей, включающие рисование, лепку, аппликацию." data-start="15:00" data-end="16:00" data-duration="60мин">Арт-студия (6-12 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Арт-студия" data-desc="Творческие занятия для детей." data-start="15:00" data-end="16:00" data-duration="60мин">Арт-студия (6-12 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Арт-студия" data-desc="Творческие занятия для детей." data-start="15:00" data-end="16:00" data-duration="60мин">Арт-студия (6-12 лет)</div>
            <div class="schedule-cell"></div>
            
            <!-- 16:00 -->
            <div class="time-cell">16:00</div>
            <div class="schedule-cell filled cyan" data-name="Занятия в бассейне" data-desc="Занятия в бассейне для детей." data-start="16:00" data-end="17:00" data-duration="60мин">Занятия в бассейне</div>
            <div class="schedule-cell filled blue" data-name="Воздушная гимнастика" data-desc="Занятие на тканях." data-start="16:00" data-end="16:45" data-duration="45мин">Воздушная гимнастика (7-13 лет)</div>
            <div class="schedule-cell filled cyan" data-name="Занятия в бассейне" data-desc="Занятия в бассейне для детей." data-start="16:00" data-end="17:00" data-duration="60мин">Занятия в бассейне</div>
            <div class="schedule-cell filled blue" data-name="Воздушная гимнастика" data-desc="Занятие на тканях." data-start="16:00" data-end="16:45" data-duration="45мин">Воздушная гимнастика (7-13 лет)</div>
            <div class="schedule-cell filled cyan" data-name="Занятия в бассейне" data-desc="Занятия в бассейне для детей." data-start="16:00" data-end="17:00" data-duration="60мин">Занятия в бассейне</div>
            <div class="schedule-cell"></div>
            
            <!-- 17:00 -->
            <div class="time-cell">17:00</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Здоровая спина" data-desc="Профилактика нарушений осанки." data-start="17:00" data-end="17:45" data-duration="45мин">Здоровая спина (7-12 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Здоровая спина" data-desc="Профилактика нарушений осанки." data-start="17:00" data-end="17:45" data-duration="45мин">Здоровая спина (7-12 лет)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue" data-name="Высокий гамак" data-desc="Акробатические элементы в воздухе." data-start="17:00" data-end="18:00" data-duration="60мин">Высокий гамак (9-16 лет)</div>
        </div>
    </section>

    <!-- Модальное окно расписания -->
    <div id="scheduleModal" class="schedule-modal">
        <div class="schedule-modal-content">
            <button class="schedule-modal-close" onclick="closeScheduleModal()">×</button>
            <h2 id="modalTitle"></h2>
            <p id="modalDesc"></p>
            <div class="schedule-modal-info">
                <div class="schedule-modal-info-item">
                    <label>Начало занятия</label>
                    <span id="modalStart"></span>
                </div>
                <div class="schedule-modal-info-item">
                    <label>Окончание</label>
                    <span id="modalEnd"></span>
                </div>
                <div class="schedule-modal-info-item">
                    <label>Продолжительность</label>
                    <span id="modalDuration"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно программы -->
    <div id="programModal" class="program-modal">
        <div class="program-modal-content">
            <button class="program-modal-close" onclick="closeProgramModal()">×</button>
            <h2 id="modalProgramTitle"></h2>
            <div id="modalProgramContent"></div>
        </div>
    </div>

    <!-- Команда тренеров -->
    <section class="team-section">
        <div class="team-container">
            <!-- Левая часть - список тренеров -->
            <div class="team-list">
                <h2>Команда</h2>
                <div class="team-grid">
                    <div class="team-member" onclick="showTrainer(0)">
                        <img src="image/drozdov.png" alt="Дроздов Дмитрий" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Дроздов'">
                    </div>
                    <div class="team-member" onclick="showTrainer(1)">
                        <img src="image/dushinina.png" alt="Душинина Дарья" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Душинина'">
                    </div>
                    <div class="team-member" onclick="showTrainer(2)">
                        <img src="image/lebedeva.png" alt="Лебедева Мария" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Лебедева'">
                    </div>
                    <div class="team-member" onclick="showTrainer(3)">
                        <img src="image/gavrikov.png" alt="Гавриков Артём" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Гавриков'">
                    </div>
                    <div class="team-member" onclick="showTrainer(4)">
                        <img src="image/lukyanova.png" alt="Лукьянова Екатерина" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Лукьянова'">
                    </div>
                    <div class="team-member" onclick="showTrainer(5)">
                        <img src="image/nefedov.png" alt="Нефедов Данил" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Нефедов'">
                    </div>
                    <div class="team-member" onclick="showTrainer(6)">
                        <img src="image/chernigina.png" alt="Чернигина Елена" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Чернигина'">
                    </div>
                    <div class="team-member" onclick="showTrainer(7)">
                        <img src="image/sankova.png" alt="Санькова Ирина" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Санькова'">
                    </div>
                    <div class="team-member" onclick="showTrainer(8)">
                        <img src="image/ushakova.png" alt="Ушакова Людмила" onerror="this.src='https://via.placeholder.com/100x100/A3E89A/333?text=Ушакова'">
                    </div>
                </div>
            </div>
            
            <!-- Правая часть - информация о тренере -->
            <div class="team-detail">
                <div class="trainer-photo">
                    <img id="trainerPhoto" src="image/drozdov.png" alt="Тренер" onerror="this.src='https://via.placeholder.com/200x200/A3E89A/333?text=Тренер'">
                </div>
                <div class="trainer-info">
                    <h3 id="trainerName">Дроздов Дмитрий</h3>
                    <p class="trainer-position" id="trainerPosition">Тренер тренажерного зала</p>
                    
                    <div id="trainerAwards" style="display: none;">
                        <h4>🏆 Награды и достижения</h4>
                        <ul id="awardsList"></ul>
                    </div>
                    
                    <div id="trainerEducation">
                        <h4>🎓 Образование</h4>
                        <div id="educationContent"></div>
                    </div>
                    
                    <div id="trainerAbout">
                        <h4>О тренере</h4>
                        <p id="aboutContent"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
            
            <div class="footer-copyright">
                все права защищены и тд.....
            </div>
        </div>
    </footer>

    <script>
        // Данные программ
        const programsData = {
            'aerial': {
                title: 'Воздушная гимнастика (7-13 лет)',
                content: `
                    <p>Кто из нас не мечтал в детстве летать, паря с замиранием сердца на воздушных высотах под куполом цирка? Пора осуществлять свои мечты!</p>
                    <p>Студия «Воздушная гимнастика» — это занятие на тканях, подготовленных специально для тренировок с детьми. Занятие направлено на всестороннее развитие гибкости и баланса, а также на игру с гравитацией. Благодаря высокой эстетичности повышается выносливость, укрепляется весь мышечный корсет, особенно мышцы кора и верхнего плечевого пояса, включаются в работу мышцы-стабилизаторы, развивается вестибулярный аппарат.</p>
                    <p>Занятия проходят для двух уровней подготовки:</p>
                    <p><strong>Базовый уровень</strong> — подходит для начинающих детей от 7 лет. Занятия направлены на изучение базовых элементов, на высоте 1 метр от пола, на занятии изучаются основные базовые элементы, из которых формируются не сложные связки.</p>
                    <p>Количество мест на занятии: от 3 до 10 человек.</p>
                    <p>Продолжительность — 45 минут.</p>
                    <p><strong>Продвинутый уровень</strong> — занятие подходит для детей с хорошей физической подготовкой от 9 лет. Тренировка проходит на двух полотнах от 2 метров до высоты 1,5-2 метра, что добавляет ему дополнительный воздушный эффект. Изучаются сложные акробатические элементы, которые соединяются в одну воздушную ткань.</p>
                    <p>Количество мест на занятии: от 2 до 6 человек.</p>
                    <p>Продолжительность — 45 минут.</p>
                    <p>Тренер: Лебедева Мария. Сертифицированный тренер по Body Fly. Стаж работы 15 лет.</p>
                `
            },
            'aerial-ring': {
                title: 'Воздушная гимнастика - кольцо (9-16 лет)',
                content: `
                    <p>Воздушное кольцо — это один из самых зрелищных снарядов в воздушной гимнастике. Занятия развивают силу, гибкость и координацию.</p>
                    <p>Дети учатся выполнять различные элементы на кольце, включая висы, повороты и акробатические трюки.</p>
                    <p>Занятие подходит для детей с базовой физической подготовкой.</p>
                    <p>Количество мест: от 3 до 8 человек.</p>
                    <p>Продолжительность — 60 минут.</p>
                `
            },
            'hammock': {
                title: 'Высокий гамак (9-16 лет)',
                content: `
                    <p>Высокий гамак — это увлекательное занятие на специальном снаряде, который позволяет выполнять различные акробатические элементы в воздухе.</p>
                    <p>Развивает силу, гибкость, координацию и вестибулярный аппарат.</p>
                    <p>Количество мест: от 3 до 8 человек.</p>
                    <p>Продолжительность — 60 минут.</p>
                `
            },
            'rhythmic': {
                title: 'Художественная гимнастика (3-6 лет)',
                content: `
                    <p>Художественная гимнастика для самых маленьких — это игровые занятия, направленные на развитие гибкости, координации и музыкальности.</p>
                    <p>Дети учатся базовым элементам гимнастики в игровой форме.</p>
                    <p>Количество мест: от 6 до 12 человек.</p>
                    <p>Продолжительность — 45 минут.</p>
                `
            },
            'cheerleading': {
                title: 'Чирлидинг (7-13 лет)',
                content: `
                    <p>Чирлидинг — это энергичный вид спорта, сочетающий элементы гимнастики, танца и акробатики.</p>
                    <p>Развивает командный дух, координацию и физическую форму.</p>
                    <p>Количество мест: от 8 до 15 человек.</p>
                    <p>Продолжительность — 60 минут.</p>
                `
            },
            'healthy-back': {
                title: 'Здоровая спина (7-12 лет)',
                content: `
                    <p>Программа направлена на профилактику нарушений осанки и укрепление мышц спины.</p>
                    <p>Занятия включают специальные упражнения для формирования правильной осанки.</p>
                    <p>Количество мест: от 6 до 10 человек.</p>
                    <p>Продолжительность — 45 минут.</p>
                `
            },
            'gym': {
                title: 'Тренажёрный зал (12-16 лет)',
                content: `
                    <p>Занятия в тренажёрном зале для подростков под руководством опытного тренера.</p>
                    <p>Развивает силу, выносливость и формирует правильную технику выполнения упражнений.</p>
                    <p>Количество мест: от 4 до 8 человек.</p>
                    <p>Продолжительность — 60 минут.</p>
                `
            },
            'pool': {
                title: 'Занятия в бассейне',
                content: `
                    <p>Занятия в бассейне для детей от 6 месяцев. Развивают координацию, укрепляют иммунитет и мышцы.</p>
                    <p>Для малышей занятия проходят в игровой форме с родителями.</p>
                    <p>Количество мест: от 4 до 8 человек.</p>
                    <p>Продолжительность — 30-45 минут (в зависимости от возраста).</p>
                `
            },
            'art': {
                title: 'Арт-студия (6-12 лет)',
                content: `
                    <p>Творческие занятия для детей, включающие рисование, лепку, аппликацию и другие виды искусства.</p>
                    <p>Развивает творческое мышление, мелкую моторику и воображение.</p>
                    <p>Количество мест: от 6 до 12 человек.</p>
                    <p>Продолжительность — 60 минут.</p>
                `
            }
        };

        function openProgramModal(programId) {
            const program = programsData[programId];
            if (program) {
                document.getElementById('modalProgramTitle').textContent = program.title;
                document.getElementById('modalProgramContent').innerHTML = program.content;
                document.getElementById('programModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeProgramModal() {
            document.getElementById('programModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const programModal = document.getElementById('programModal');
            const scheduleModal = document.getElementById('scheduleModal');
            if (event.target === programModal) {
                closeProgramModal();
            }
            if (event.target === scheduleModal) {
                closeScheduleModal();
            }
        }

        // Модальное окно расписания
        document.querySelectorAll('.schedule-cell.filled').forEach(cell => {
            cell.addEventListener('click', function() {
                const name = this.dataset.name || 'Занятие';
                const desc = this.dataset.desc || 'Описание отсутствует';
                const start = this.dataset.start || '--:--';
                const end = this.dataset.end || '--:--';
                const duration = this.dataset.duration || '--';
                
                document.getElementById('modalTitle').textContent = name;
                document.getElementById('modalDesc').textContent = desc;
                document.getElementById('modalStart').textContent = start;
                document.getElementById('modalEnd').textContent = end;
                document.getElementById('modalDuration').textContent = duration;
                
                document.getElementById('scheduleModal').style.display = 'flex';
            });
        });
        
        function closeScheduleModal() {
            document.getElementById('scheduleModal').style.display = 'none';
        }

        // Данные тренеров
        const trainers = [
            {
                name: 'Дроздов Дмитрий',
                position: 'Тренер тренажерного зала',
                photo: 'image/drozdov.png',
                awards: [
                    'Победитель и призер краевых и всероссийских турниров',
                    'Квалифицируется в фулл-контакте и фулл-контакте с лоу-киком'
                ],
                education: [
                    { degree: 'Высшее (Бакалавр)', years: '2014–2018 гг.', institution: 'Алтайский Государственный Педагогический Университет, ИФКиС, специальность «Физическая культура»' },
                    { degree: 'Высшее (Магистратура)', years: '2018–2020 гг.', institution: 'Алтайский Государственный Педагогический Университет, ИФКиС, специальность «Физическая культура»' }
                ],
                about: 'В Кикбоксинге более 20 лет. Для меня важно, чтобы каждый человек получил удовольствие от тренировок. Научу техническим навыкам и умениям, а также поставим ударную технику: как руками, так и ногами. В процессе тренировок развиваются бойцовские качества, сила воли и характер. Подготовка к соревнованиям любого уровня. Обучение как взрослых, так и детей.'
            },
            {
                name: 'Душинина Дарья',
                position: 'Тренер тренажерного зала и групповых программ',
                photo: 'image/dushinina.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Алтайский государственный педагогический университет' },
                    { degree: '', years: '', institution: 'Алтайская академия фитнеса по программе дополнительного образования по специальности «универсальный тренер»' },
                    { degree: '', years: '', institution: 'Сертифицированный специалист по направлению «Воздушный танец на гамаке»' },
                    { degree: '', years: '', institution: 'Академия инструкторов по программе «Растяжка в гамаках»' },
                    { degree: '', years: '', institution: 'Мастер — класс «Степ»' },
                    { degree: '', years: '', institution: 'Мастер — класс «Функциональный тренинг»' }
                ],
                about: 'Тренажёрный зал; офп; растяжка в гамаках; растяжка, функциональный тренинг; детский клуб. Работа с детьми в формате ОФП, развитие всех физических качеств, укрепление мышечного корсета, коррекция стопы, укрепление и формирование правильного движения.'
            },
            {
                name: 'Лебедева Мария',
                position: 'Тренер групповых программ',
                photo: 'image/lebedeva.png',
                awards: [
                    '1 взрослый разряд по лыжному спорту.',
                    'Дипломированный специалист по направлению «Воздушный танец в гамаке».',
                    'Сертифицированный тренер детских направлений.'
                ],
                education: [
                    { degree: 'Высшее педагогическое (АлтГПУ)', years: '', institution: 'факультет физической культуры, специальность: учитель физической культуры и спорта. Опыт работы более 15 лет.' }
                ],
                about: 'Общефизическая подготовка детей, занятия с детьми с 3-х лет, обучение основам воздушного танца в гамаке у детей и взрослых, воздушная гимнастика, воздушный танец на высоком гамаке, реабилитация детей после травм, коррекционные занятия с проблемами ОДА и стопы, растяжка, функциональная подготовка у детей и взрослых.'
            },
            {
                name: 'Гавриков Артём',
                position: 'Персональный тренер бассейна',
                photo: 'image/gavrikov.png',
                awards: [
                    'Тренер-преподаватель групповых программ и индивидуальных тренировок по плаванию для взрослых и детей (2014-2023)',
                    'Участник конференций по повышению квалификации',
                    'Обладатель благодарственных писем от руководства клуба'
                ],
                education: [
                    { degree: '', years: '', institution: 'Диплом АлтГПА — специальность физическая культура (тренер-преподаватель)' },
                    { degree: '', years: '', institution: 'Диплом АлтГУ — высшее экономическое образование' },
                    { degree: '', years: '', institution: 'Опыт работы более 8 лет.' }
                ],
                about: 'Обучение плаванию всеми стилями. Проведение групповых и персональных тренировок, как детских, так и взрослых. Индивидуальный подход к каждому клиенту. Помощь в развитии всех физических качеств.'
            },
            {
                name: 'Лукьянова Екатерина',
                position: 'Персональный тренер бассейна',
                photo: 'image/lukyanova.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Диплом АлтГПУ по направлению детской психологии, факультет психологии и педагогики' },
                    { degree: '', years: '', institution: 'Диплом АлтГПУ по направлению физкультурно-управленческой деятельности, факультет физической культуры и спорта' },
                    { degree: '', years: '', institution: 'Опыт работы 4 года' },
                    { degree: '', years: '', institution: 'Сертификат о курсе повышения квалификации «Формирование правильных двигательных навыков 4 месяца — 3 года»' },
                    { degree: '', years: '', institution: 'Сертификат о курсе повышения квалификации «Осознанное погружение 0+»' }
                ],
                about: 'Имеется опыт работы с людьми, после компрессионного перелома. Обучение двигательным навыкам детей от рождения, с консультацией родителей. Работа с детьми от рождения и до 3 лет по методики "Осознанное погружение". Постановка техники детям и взрослым. Работа со страхами и фобиями в бассейне. Проведение групповых программ «Мама + малыш».'
            },
            {
                name: 'Нефедов Данил',
                position: 'Персональный тренер бассейна',
                photo: 'image/nefedov.png',
                awards: [
                    'Кандидат в мастера спорта по плаванию',
                    'Опыт собственных тренировок более 15 лет',
                    'Судья 1 категории по плаванию',
                    'Неоднократный победитель чемпионатов и первенств Алтайского края',
                    'Неоднократный победитель и призер первенств Сибири',
                    'Призер кубка России по плаванию'
                ],
                education: [
                    { degree: '', years: '', institution: 'Педагогическое образование' }
                ],
                about: 'Обучение плаванию с 4 лет и старше, проведение персональных и групповых занятий, индивидуальный подход к каждому клиенту.'
            },
            {
                name: 'Чернигина Елена',
                position: 'Тренер тренажерного зала и групповых программ',
                photo: 'image/chernigina.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Многократный участник конвенций ITS (Новосибирск), Римини (Италия), семинаров и обучений Anatomyclub, MyFitLab: биомеханика позвоночника и нижних конечностей (коррекция, восстановление, упражнения)' },
                    { degree: '', years: '', institution: 'Опыт работы более 8 лет' }
                ],
                about: 'Составление индивидуальных программ тренировок и питания. Общая физическая подготовка и коррекция осанки, работа со сколиозом (дети и взрослые). Работа с детьми ДЦП и другими нарушениями ОДА.'
            },
            {
                name: 'Санькова Ирина',
                position: 'Персональный тренер бассейна',
                photo: 'image/sankova.png',
                awards: [
                    'удостоверение тренера по лёгкой атлетике, баскетболу, судья 2 категории',
                    '1 спортивный разряд по л/а, б/б',
                    'многократно повышение квалификации',
                    'лучший игрок Сибири среди девушек по баскетболу',
                    'неоднократный призёр городских, районных и краевых соревнований по баскетболу',
                    '2018 г. — награда с отличием ГТО',
                    'удостоверение матроса-спасателя 2022 г.'
                ],
                education: [
                    { degree: '', years: '', institution: 'высшее педагогическое образование' },
                    { degree: '', years: '2002 г.', institution: 'БГППК с отличием' },
                    { degree: '', years: '2007 г.', institution: 'БГПУ с отличием педагог ФКиС' },
                    { degree: '', years: '2007 г.–2018 г.', institution: 'старший преподаватель ФВ АЛТГУ' },
                    { degree: '', years: '2019 г.', institution: 'АГМУ программа ЛФК' },
                    { degree: '', years: '2015 г.–2021 г.', institution: 'тренер Аква-Клуба «Акварика»' }
                ],
                about: 'Обучение плаванию и баскетболу с нуля, корректировка техники. Восстановление и реабилитация организма после травм, операций, профилактика. Девиз Спорт-Движение-Жизнь. Делай всё от души и люди к тебе потянутся. Люблю свою работу и детей. Благодаря большому опыту вижу потенциал, развивая его в правильном направлении.'
            },
            {
                name: 'Ушакова Людмила',
                position: 'Тренер по тхэквондо',
                photo: 'image/ushakova.png',
                awards: [
                    'Чемпионка и призер Европы',
                    'Призер чемпионатов России',
                    'Чемпионка Сибири',
                    'Абсолютная чемпионка Алтайского края'
                ],
                education: [
                    { degree: '', years: '', institution: 'АлтГПУ, физическая культура' },
                    { degree: '', years: '', institution: 'Сертифицированный инструктор групповых программ, детских направлений России, призёры' }
                ],
                about: 'Тренер по тхэквондо. Тренер оздоровительных направлений. Стаж более 15 лет.'
            }
        ];

        function showTrainer(index) {
            const trainer = trainers[index];
            
            document.getElementById('trainerPhoto').src = trainer.photo;
            document.getElementById('trainerPhoto').onerror = function() {
                this.src = 'https://via.placeholder.com/200x200/A3E89A/333?text=' + encodeURIComponent(trainer.name.split(' ')[0]);
            };
            
            document.getElementById('trainerName').textContent = trainer.name;
            document.getElementById('trainerPosition').textContent = trainer.position;
            
            const awardsDiv = document.getElementById('trainerAwards');
            const awardsList = document.getElementById('awardsList');
            if (trainer.awards && trainer.awards.length > 0) {
                awardsDiv.style.display = 'block';
                awardsList.innerHTML = trainer.awards.map(award => `<li>${award}</li>`).join('');
            } else {
                awardsDiv.style.display = 'none';
            }
            
            const educationContent = document.getElementById('educationContent');
            educationContent.innerHTML = trainer.education.map(edu => `
                <div class="education-item">
                    ${edu.degree ? `<strong>${edu.degree}</strong>` : ''}
                    ${edu.years ? `<div class="years">${edu.years}</div>` : ''}
                    <div>${edu.institution}</div>
                </div>
            `).join('');
            
            document.getElementById('aboutContent').textContent = trainer.about;
        }

        showTrainer(0);
    </script>

</body>
</html>