<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фитнес | Lili - клуб здоровья</title>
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
            --green-fitness: #7AFD68;
            --blue: #0066FF;
            --green-card: #00FF99;
            --cyan: #00E5FF;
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

        /* ===== ОПИСАНИЕ ФИТНЕСА ===== */
        .fitness-description {
            background: var(--green-fitness);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
        }

        .fitness-description h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--black); }
        .fitness-description p { font-size: 1.05rem; line-height: 1.7; margin-bottom: 1rem; color: var(--black); }
        .fitness-description ul { margin: 1.5rem 0; padding-left: 2rem; }
        .fitness-description li { margin-bottom: 0.8rem; line-height: 1.6; }
        .fitness-description h3 { font-size: 1.3rem; margin: 2rem 0 1rem; font-weight: 700; }

        /* ===== ГРУППОВАЯ ПРОГРАММА ===== */
        .group-program {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .group-program-layout { display: flex; gap: 3rem; align-items: flex-start; }

        .group-program-left { flex: 0 0 280px; position: sticky; top: 2rem; }
        .group-program-left h2 { font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem; line-height: 1.2; }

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

        .btn-schedule:hover { background: white; transform: translateY(-2px); }

        .group-program-right { flex: 1; }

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

        .program-card:hover { transform: scale(1.03); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .program-card img { width: 100%; height: 100%; object-fit: cover; }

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

        .program-card.size-small { grid-column: span 1; grid-row: span 1; border-radius: 24px 24px 24px 60px; }
        .program-card.size-tall { grid-column: span 1; grid-row: span 2; min-height: 380px; border-radius: 80px 24px 24px 24px; }
        .program-card.size-wide { grid-column: span 2; grid-row: span 1; min-height: 220px; border-radius: 24px 80px 24px 24px; }
        .program-card.size-large { grid-column: span 2; grid-row: span 1; min-height: 220px; border-radius: 80px 24px 24px 24px; }

        /* ===== МОДАЛЬНОЕ ОКНО ПРОГРАММЫ ===== */
        .program-modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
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

        .program-modal-close:hover { transform: scale(1.1); }
        .program-modal h2 { font-size: 2rem; color: var(--black); margin-bottom: 1.5rem; }
        .program-modal p { line-height: 1.7; margin-bottom: 1rem; color: #333; }

        /* ===== КАРТИНКА ПОСЛЕ ПРОГРАММ ===== */
        .fitness-image-section { margin: 0 2rem 3rem; border-radius: var(--border-radius); overflow: hidden; }
        .fitness-image-section img { width: 100%; height: auto; display: block; }

        /* ===== РАСПИСАНИЕ ===== */
        .fitness-schedule {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .fitness-schedule h2 { font-size: 2.2rem; font-weight: 700; margin-bottom: 2rem; }

        .schedule-grid {
            display: grid;
            grid-template-columns: 100px repeat(6, 1fr);
            gap: 0.8rem;
            overflow-x: auto;
        }

        .schedule-header-cell { background: #333; padding: 1rem; border-radius: 16px; text-align: center; font-weight: 600; font-family: 'Montserrat', sans-serif; }
        .time-cell { background: #333; padding: 1rem; border-radius: 16px; text-align: center; font-weight: 500; display: flex; align-items: center; justify-content: center; }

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

        .schedule-cell:hover { transform: scale(1.05); }
        .schedule-cell.filled { cursor: pointer; }
        .schedule-cell.filled:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .schedule-cell.blue { background: #1E88E5; color: white; font-weight: 600; }
        .schedule-cell.green { background: #43E97B; color: var(--black); font-weight: 600; }
        .schedule-cell.cyan { background: #00E5FF; color: var(--black); font-weight: 600; }

        /* Модальное окно расписания */
        .schedule-modal {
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

        .schedule-modal-close:hover { transform: scale(1.1); }
        .schedule-modal h2 { font-size: 2rem; color: var(--black); margin-bottom: 1.5rem; }
        .schedule-modal p { line-height: 1.6; margin-bottom: 1rem; color: #333; }

        .schedule-modal-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #eee;
        }

        .schedule-modal-info-item { text-align: center; }
        .schedule-modal-info-item label { display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.5rem; }
        .schedule-modal-info-item span { display: block; font-size: 1.2rem; font-weight: 700; color: var(--black); }

        /* ===== КОМАНДА ТРЕНЕРОВ ===== */
        .team-section { margin: 0 2rem 3rem; }

        .team-container {
            display: flex;
            gap: 2rem;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .team-list {
            background: var(--green-fitness);
            padding: 3rem;
            flex: 0 0 350px;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
        }

        .team-list h2 { font-size: 2.5rem; font-weight: 800; margin-bottom: 2rem; color: var(--black); }

        .team-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }

        .team-member { cursor: pointer; transition: all 0.3s ease; }
        .team-member:hover { transform: scale(1.1); }

        .team-member img {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .team-detail { flex: 1; padding: 3rem; display: flex; gap: 2rem; align-items: flex-start; }
        .trainer-photo { flex: 0 0 200px; }

        .trainer-photo img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .trainer-info { flex: 1; }
        .trainer-info h3 { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--black); }
        .trainer-position { font-size: 1.1rem; color: #666; margin-bottom: 2rem; }
        .trainer-info h4 { font-size: 1.2rem; font-weight: 700; margin: 1.5rem 0 1rem; color: var(--black); }
        .trainer-info ul { margin: 1rem 0; padding-left: 2rem; }
        .trainer-info li { margin-bottom: 0.8rem; line-height: 1.6; }
        .trainer-info p { line-height: 1.7; margin-bottom: 1rem; }
        .education-item { margin-bottom: 1.5rem; }
        .education-item strong { display: block; margin-bottom: 0.3rem; }
        .education-item .years { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; }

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
        .footer-copyright { width: 100%; text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(0,0,0,0.2); font-size: 0.85rem; }

        /* ===== АДАПТИВ ===== */
        @media (max-width: 992px) {
            .nav-bar { margin: 0 1rem 2rem; }
            .fitness-description, .group-program, .fitness-schedule { margin: 0 1rem 2rem; padding: 2rem; }
            .group-program-layout { flex-direction: column; }
            .group-program-left { flex: none; position: static; }
            .programs-mosaic { grid-template-columns: repeat(2, 1fr); }
            .program-card.size-wide, .program-card.size-large { grid-column: span 2; }
            .team-container { flex-direction: column; }
            .team-list { flex: none; border-radius: var(--border-radius) var(--border-radius) 0 0; }
            .team-detail { flex-direction: column; align-items: center; text-align: center; }
        }

        @media (max-width: 768px) {
            .nav-links { gap: 1rem; }
            .fitness-description h1 { font-size: 1.8rem; }
            .programs-mosaic { grid-template-columns: 1fr; }
            .program-card.size-wide, .program-card.size-large, .program-card.size-tall { grid-column: span 1; grid-row: span 1; min-height: 250px; }
            .schedule-grid { grid-template-columns: 80px repeat(6, minmax(100px, 1fr)); font-size: 0.8rem; }
            .team-section { margin: 0 1rem 2rem; }
            .team-list, .team-detail { padding: 2rem; }
            .team-grid { grid-template-columns: repeat(3, 1fr); gap: 1rem; }
            .trainer-photo img { width: 150px; height: 150px; }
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
                <a href="fitness.php" class="active">Фитнес</a>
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

    <!-- Описание фитнеса -->
    <section class="fitness-description">
        <h1>Фитнес</h1>
        <p>Фитнес в клубе Lili — это современное пространство для тех, кто хочет быть в отличной форме, чувствовать себя уверенно и жить полноценной жизнью. Мы предлагаем более 30 групповых программ, персональные тренировки с опытными инструкторами и доступ к профессиональному оборудованию.</p>
        
        <p>Наш фитнес-центр расположен в самом сердце города и занимает более 2000 м². Просторные залы, современное оборудование от ведущих мировых производителей, комфортные раздевалки с сауной и душевыми — всё для вашего удобства и результата.</p>
        
        <p>В нашем центре всё продумано до мелочей:</p>
        <ul>
            <li>тренажёрный зал площадью 600 м² с кардио- и силовой зоной, оборудованный техникой Technogym и Life Fitness;</li>
            <li>зал для групповых программ с зеркальными стенами и профессиональным звуком;</li>
            <li>зона функционального тренинга с TRX-петлями, гирями, тумбами для прыжков и другим оборудованием;</li>
            <li>студия йоги и пилатеса с тёплым полом и приглушённым освещением для полного расслабления;</li>
            <li>зона единоборств с рингом и боксёрскими мешками;</li>
            <li>25-метровый бассейн с дорожками для плавания и отдельная зона для аквааэробики;</li>
            <li>финская сауна и хаммам в раздевалках для восстановления после тренировок;</li>
            <li>фитнес-бар с полезными перекусами и протеиновыми коктейлями;</li>
            <li>бесплатная парковка для клиентов клуба.</li>
        </ul>
        
        <p>Мы верим, что фитнес — это не просто тренировки, а образ жизни. Наши тренеры помогут вам достичь любых целей: похудеть, набрать мышечную массу, подготовиться к соревнованиям или просто поддерживать хорошую физическую форму.</p>
        
        <p>Все наши инструкторы имеют профильное образование, сертификаты международных федераций и многолетний опыт работы. Среди них Мастера спорта, Кандидаты в мастера спорта и чемпионы России по различным дисциплинам.</p>
        
        <p>Для вашего удобства мы разработали разнообразные направления фитнеса, среди которых каждый найдёт занятие по душе:</p>
        
        <h3>Силовые направления:</h3>
        <ul>
            <li>Hot Iron — силовая тренировка со штангой</li>
            <li>Pump — тренировка на все группы мышц с небольшим весом</li>
            <li>TRX — функциональный тренинг с петлями</li>
            <li>Cross Fit — высокоинтенсивная функциональная тренировка</li>
            <li>Upper Body — силовая тренировка на верхнюю часть тела</li>
            <li>Lower Body — силовая тренировка на нижнюю часть тела</li>
        </ul>
        
        <h3>Кардио и функциональные тренировки:</h3>
        <ul>
            <li>Интервальный ФТ — высокоинтенсивная интервальная тренировка</li>
            <li>Сайкл — групповая велотренировка</li>
            <li>Tabata — жиросжигающая тренировка высокой интенсивности</li>
            <li>Функциональный тренинг — развитие всех физических качеств</li>
        </ul>
        
        <h3>Мягкий фитнес и растяжка:</h3>
        <ul>
            <li>Йога — классическая, хатха, йога 80</li>
            <li>Пилатес — тренировка для укрепления мышц кора</li>
            <li>Стретчинг — тренировка на гибкость</li>
            <li>МФР — миофасциальный релиз</li>
            <li>Мобилити — тренировка на подвижность суставов</li>
        </ul>
        
        <h3>Танцевальные направления:</h3>
        <ul>
            <li>Латина — зажигательные латиноамериканские танцы</li>
            <li>Strip Plastics — женственная пластика и стрип-данс</li>
            <li>High Heels — тренировки на каблуках</li>
            <li>Воздушная гимнастика — акробатика на полотнах и кольце</li>
        </ul>
        
        <h3>Единоборства:</h3>
        <ul>
            <li>Бокс — техника удара и защита</li>
            <li>Кикбоксинг — ударная техника руками и ногами</li>
            <li>Тхэквондо — корейское боевое искусство</li>
        </ul>
        
        <p>Наши тренеры с высшим спортивным образованием и многолетним опытом работы легко составят для вас индивидуальную программу тренировок и питания, которая приведёт к результату.</p>
        
        <h3>Персональные тренировки:</h3>
        <p>Индивидуальные занятия с персональным тренером — это самый быстрый путь к вашей цели. Тренер составит программу с учётом ваших особенностей, будет контролировать технику и мотивировать на каждом занятии.</p>
        
        <h3>Фитнес-тестирование:</h3>
        <p>Перед началом тренировок мы проводим фитнес-тестирование: измеряем антропометрические данные, проверяем физическую подготовку и составляем рекомендации по тренировочному процессу.</p>
        
        <h3>Восстановление:</h3>
        <p>После тренировки вас ждут финская сауна, хаммам, массажный кабинет и фитнес-бар с полезными напитками и перекусами. Всё для быстрого восстановления и отличного самочувствия.</p>
        
        <p>Регулярные тренировки в нашем клубе помогут вам не только улучшить физическую форму, но и снять стресс, повысить настроение, обрести уверенность в себе и найти новых друзей. Присоединяйтесь к нашему фитнес-сообществу!</p>
    </section>

    <!-- Групповая программа -->
    <section class="group-program">
        <div class="group-program-layout">
            <div class="group-program-left">
                <h2>Групповые программы</h2>
                <button class="btn-schedule" onclick="document.querySelector('.fitness-schedule').scrollIntoView({behavior: 'smooth'})">расписание</button>
            </div>
            
            <div class="group-program-right">
                <div class="programs-mosaic">
                    <!-- Ряд 1 -->
                    <div class="program-card size-small" onclick="openProgramModal('hot-iron')">
                        <img src="image/hot-iron.png" alt="Hot Iron" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Hot+Iron'">
                        <div class="program-card-label">Hot Iron</div>
                    </div>
                    
                    <div class="program-card size-wide" onclick="openProgramModal('crossfit')">
                        <img src="image/crossfit.png" alt="Cross Fit" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Cross+Fit'">
                        <div class="program-card-label">Cross Fit</div>
                    </div>
                    
                    <!-- Ряд 2 -->
                    <div class="program-card size-tall" onclick="openProgramModal('yoga')">
                        <img src="image/yoga.png" alt="Йога" onerror="this.src='https://via.placeholder.com/300x400/333/fff?text=Йога'">
                        <div class="program-card-label">Йога</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('trx')">
                        <img src="image/trx.png" alt="TRX" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=TRX'">
                        <div class="program-card-label">TRX</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('pilates')">
                        <img src="image/pilates.png" alt="Пилатес" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Пилатес'">
                        <div class="program-card-label">Пилатес</div>
                    </div>
                    
                    <!-- Ряд 3 -->
                    <div class="program-card size-wide" onclick="openProgramModal('boxing')">
                        <img src="image/boxing.png" alt="Бокс" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Бокс'">
                        <div class="program-card-label" style="left: auto; right: 1rem;">Бокс / Кикбоксинг</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('cycle')">
                        <img src="image/cycle.png" alt="Сайкл" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Сайкл'">
                        <div class="program-card-label">Сайкл</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Картинка после программ -->
    <section class="fitness-image-section">
        <img src="image/fitness-banner.png" alt="Фитнес" onerror="this.src='https://via.placeholder.com/1400x500/7AFD68/333?text=Фитнес+клуб+Lili'">
    </section>

    <!-- Расписание -->
    <section class="fitness-schedule">
        <h2>Расписание групповых программ</h2>
        
        <div class="schedule-grid">
            <div class="schedule-header-cell">Время</div>
            <div class="schedule-header-cell">Понедельник</div>
            <div class="schedule-header-cell">Вторник</div>
            <div class="schedule-header-cell">Среда</div>
            <div class="schedule-header-cell">Четверг</div>
            <div class="schedule-header-cell">Пятница</div>
            <div class="schedule-header-cell">Суббота</div>
            
            <!-- 7:00 -->
            <div class="time-cell">7:00</div>
            <div class="schedule-cell filled green">Йога 80</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green">Йога 80</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green">Йога 80</div>
            <div class="schedule-cell"></div>
            
            <!-- 8:00 -->
            <div class="time-cell">8:00</div>
            <div class="schedule-cell filled blue">Cross Fit (минигруппа)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Cross Fit (минигруппа)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Cross Fit (минигруппа)</div>
            <div class="schedule-cell"></div>
            
            <!-- 9:00 -->
            <div class="time-cell">9:00</div>
            <div class="schedule-cell filled blue">Формула осанки</div>
            <div class="schedule-cell filled cyan">Мобилити</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan">Мобилити</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green">Стретчинг</div>
            
            <!-- 10:00 -->
            <div class="time-cell">10:00</div>
            <div class="schedule-cell filled blue">Интервальный ФТ</div>
            <div class="schedule-cell filled green">Пилатес</div>
            <div class="schedule-cell filled cyan">Степ ФТ</div>
            <div class="schedule-cell filled blue">Сайкл</div>
            <div class="schedule-cell filled green">TRX</div>
            <div class="schedule-cell filled cyan">МФР</div>
            
            <!-- 11:00 -->
            <div class="time-cell">11:00</div>
            <div class="schedule-cell filled blue">Hot Iron 1</div>
            <div class="schedule-cell filled green">Памп</div>
            <div class="schedule-cell filled cyan">Фитбол</div>
            <div class="schedule-cell filled blue">Hot Iron 2</div>
            <div class="schedule-cell filled green">Верх тела</div>
            <div class="schedule-cell filled cyan">Низ тела</div>
            
            <!-- 12:00 -->
            <div class="time-cell">12:00</div>
            <div class="schedule-cell filled blue">TRX</div>
            <div class="schedule-cell filled green">Пилатес</div>
            <div class="schedule-cell filled cyan">Растяжка</div>
            <div class="schedule-cell filled blue">Функционал</div>
            <div class="schedule-cell filled green">Аква</div>
            <div class="schedule-cell"></div>
            
            <!-- 18:00 -->
            <div class="time-cell">18:00</div>
            <div class="schedule-cell filled blue">Cross Fit</div>
            <div class="schedule-cell filled green">Йога</div>
            <div class="schedule-cell filled cyan">Пилатес</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled green">Латина</div>
            <div class="schedule-cell filled cyan">Стретчинг</div>
            
            <!-- 19:00 -->
            <div class="time-cell">19:00</div>
            <div class="schedule-cell filled blue">Бокс</div>
            <div class="schedule-cell filled green">Йога Нидра</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Тхэквондо</div>
            <div class="schedule-cell filled green">Strip Plastics</div>
            <div class="schedule-cell"></div>
            
            <!-- 20:00 -->
            <div class="time-cell">20:00</div>
            <div class="schedule-cell filled blue">Hot Iron 1</div>
            <div class="schedule-cell filled green">Релакс</div>
            <div class="schedule-cell filled cyan">Сайкл</div>
            <div class="schedule-cell filled blue">Hot Iron 2</div>
            <div class="schedule-cell filled green">Мобилити</div>
            <div class="schedule-cell"></div>
            
            <!-- 21:00 -->
            <div class="time-cell">21:00</div>
            <div class="schedule-cell filled green">Стретчинг</div>
            <div class="schedule-cell filled cyan">МФР</div>
            <div class="schedule-cell filled blue">Cross Fit</div>
            <div class="schedule-cell filled green">Растяжка</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
        </div>
    </section>

    <!-- Модальное окно расписания -->
    <div id="scheduleModal" class="schedule-modal">
        <div class="schedule-modal-content">
            <button class="schedule-modal-close" onclick="closeScheduleModal()">×</button>
            <h2 id="modalTitle"></h2>
            <p id="modalDesc"></p>
            <div class="schedule-modal-info">
                <div class="schedule-modal-info-item"><label>Начало занятия</label><span id="modalStart"></span></div>
                <div class="schedule-modal-info-item"><label>Окончание</label><span id="modalEnd"></span></div>
                <div class="schedule-modal-info-item"><label>Продолжительность</label><span id="modalDuration"></span></div>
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
            <div class="team-list">
                <h2>Команда</h2>
                <div class="team-grid">
                    <div class="team-member" onclick="showTrainer(0)">
                        <img src="image/drozdov.png" alt="Дроздов Дмитрий" onerror="this.src='https://via.placeholder.com/100x100/7AFD68/333?text=Дроздов'">
                    </div>
                    <div class="team-member" onclick="showTrainer(1)">
                        <img src="image/dushinina.png" alt="Душинина Дарья" onerror="this.src='https://via.placeholder.com/100x100/7AFD68/333?text=Душинина'">
                    </div>
                    <div class="team-member" onclick="showTrainer(2)">
                        <img src="image/lebedeva.png" alt="Лебедева Мария" onerror="this.src='https://via.placeholder.com/100x100/7AFD68/333?text=Лебедева'">
                    </div>
                    <div class="team-member" onclick="showTrainer(6)">
                        <img src="image/chernigina.png" alt="Чернигина Елена" onerror="this.src='https://via.placeholder.com/100x100/7AFD68/333?text=Чернигина'">
                    </div>
                    <div class="team-member" onclick="showTrainer(8)">
                        <img src="image/ushakova.png" alt="Ушакова Людмила" onerror="this.src='https://via.placeholder.com/100x100/7AFD68/333?text=Ушакова'">
                    </div>
                    <div class="team-member" onclick="showTrainer(3)">
                        <img src="image/gavrikov.png" alt="Гавриков Артём" onerror="this.src='https://via.placeholder.com/100x100/7AFD68/333?text=Гавриков'">
                    </div>
                </div>
            </div>
            
            <div class="team-detail">
                <div class="trainer-photo">
                    <img id="trainerPhoto" src="image/drozdov.png" alt="Тренер" onerror="this.src='https://via.placeholder.com/200x200/7AFD68/333?text=Тренер'">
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
            <div class="footer-copyright">все права защищены и тд.....</div>
        </div>
    </footer>

    <script>
        const programsData = {
            'hot-iron': {
                title: 'Hot Iron',
                content: `
                    <p><strong>Hot Iron</strong> — это групповая силовая тренировка со штангой, направленная на развитие силы, выносливости и формирование красивого рельефа мышц.</p>
                    <p>Во время занятия выполняются базовые упражнения: приседания, становая тяга, жимы, тяги в наклоне. Всё это под энергичную музыку, которая мотивирует на результат.</p>
                    <p><strong>Для кого:</strong> для всех уровней подготовки — вес штанги подбирается индивидуально.</p>
                    <p><strong>Эффект:</strong> укрепление всех групп мышц, сжигание калорий, улучшение осанки.</p>
                    <p><strong>Продолжительность:</strong> 55 минут.</p>
                    <p><strong>Противопоказания:</strong> заболевания позвоночника в острой форме, гипертония, беременность.</p>
                `
            },
            'crossfit': {
                title: 'Cross Fit',
                content: `
                    <p><strong>Cross Fit</strong> — это высокоинтенсивная функциональная тренировка, сочетающая элементы тяжёлой атлетики, гимнастики и кардио.</p>
                    <p>Каждое занятие уникально и включает в себя разнообразные упражнения: рывки, толчки, подтягивания, запрыгивания на тумбу, работу с гирями и канатами.</p>
                    <p><strong>Для кого:</strong> для подготовленных клиентов с хорошим уровнем физической подготовки.</p>
                    <p><strong>Эффект:</strong> развитие силы, выносливости, скорости, координации. Максимальное сжигание калорий.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Особенность:</strong> занятия проходят в минигруппах до 6 человек, что обеспечивает индивидуальный подход.</p>
                `
            },
            'yoga': {
                title: 'Йога',
                content: `
                    <p><strong>Йога</strong> — это древняя практика, объединяющая физические упражнения (асаны), дыхательные техники и медитацию.</p>
                    <p>В нашем клубе представлены несколько направлений:</p>
                    <ul>
                        <li><strong>Хатха-йога</strong> — классическое направление для всех уровней</li>
                        <li><strong>Йога 80</strong> — динамичная практика для продвинутых</li>
                        <li><strong>Йога Нидра</strong> — глубокое расслабление и медитация</li>
                    </ul>
                    <p><strong>Эффект:</strong> улучшение гибкости, укрепление мышц, снятие стресса, гармонизация тела и ума.</p>
                    <p><strong>Продолжительность:</strong> 60-80 минут.</p>
                `
            },
            'trx': {
                title: 'TRX',
                content: `
                    <p><strong>TRX</strong> — это функциональная тренировка с использованием специальных петель, закрепленных на потолке.</p>
                    <p>Вес собственного тела используется как сопротивление, а угол наклона регулирует нагрузку. Выполняются упражнения на все группы мышц.</p>
                    <p><strong>Для кого:</strong> для всех уровней подготовки.</p>
                    <p><strong>Эффект:</strong> укрепление мышечного корсета, развитие координации и баланса, улучшение осанки.</p>
                    <p><strong>Продолжительность:</strong> 55 минут.</p>
                `
            },
            'pilates': {
                title: 'Пилатес',
                content: `
                    <p><strong>Пилатес</strong> — это система упражнений, направленная на укрепление глубоких мышц кора, улучшение осанки и развитие гибкости.</p>
                    <p>Все движения выполняются плавно и осознанно, с контролем дыхания. Особое внимание уделяется мышцам пресса, спины и тазового дна.</p>
                    <p><strong>Для кого:</strong> для всех, особенно полезно после травм и при проблемах со спиной.</p>
                    <p><strong>Эффект:</strong> плоский живот, здоровая спина, красивая осанка, гибкое тело.</p>
                    <p><strong>Продолжительность:</strong> 55 минут.</p>
                `
            },
            'boxing': {
                title: 'Бокс / Кикбоксинг',
                content: `
                    <p><strong>Бокс и кикбоксинг</strong> — это не только эффективная самооборона, но и отличная кардио-тренировка, развивающая силу, скорость и координацию.</p>
                    <p>На занятиях вы изучите технику удара руками и ногами, работу в защите, передвижения на ринге. Тренировки проходят с партнёром, на мешках и лапах.</p>
                    <p><strong>Для кого:</strong> для всех, кто хочет научиться защищать себя и получить мощную нагрузку.</p>
                    <p><strong>Эффект:</strong> развитие силы удара, выносливости, реакции, уверенности в себе.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Тренер:</strong> Дроздов Дмитрий, стаж более 20 лет, победитель краевых и всероссийских турниров.</p>
                `
            },
            'cycle': {
                title: 'Сайкл',
                content: `
                    <p><strong>Сайкл</strong> — это групповая велотренировка под энергичную музыку, имитирующая езду по разной местности.</p>
                    <p>Инструктор управляет интенсивностью: подъёмы в гору, спринты, интервалы. Сопротивление на тренажёре регулируется индивидуально.</p>
                    <p><strong>Для кого:</strong> для всех уровней подготовки.</p>
                    <p><strong>Эффект:</strong> сжигание до 700 ккал за занятие, укрепление ног и ягодиц, развитие выносливости.</p>
                    <p><strong>Продолжительность:</strong> 45 минут.</p>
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
            if (event.target === programModal) closeProgramModal();
            if (event.target === scheduleModal) closeScheduleModal();
        }

        document.querySelectorAll('.schedule-cell.filled').forEach(cell => {
            cell.addEventListener('click', function() {
                const name = this.textContent.trim();
                document.getElementById('modalTitle').textContent = name;
                document.getElementById('modalDesc').textContent = 'Подробная информация о занятии «' + name + '» доступна у администратора клуба или в личном кабинете.';
                document.getElementById('modalStart').textContent = this.closest('.schedule-grid').querySelectorAll('.time-cell')[Array.from(this.parentElement.parentElement.children).indexOf(this.parentElement) - 1]?.textContent || '--:--';
                document.getElementById('modalEnd').textContent = '--:--';
                document.getElementById('modalDuration').textContent = '60 мин';
                document.getElementById('scheduleModal').style.display = 'flex';
            });
        });
        
        function closeScheduleModal() {
            document.getElementById('scheduleModal').style.display = 'none';
        }

        const trainers = [
            {
                name: 'Дроздов Дмитрий',
                position: 'Тренер тренажерного зала, бокс, кикбоксинг',
                photo: 'image/drozdov.png',
                awards: ['Победитель и призер краевых и всероссийских турниров', 'Квалифицируется в фулл-контакте и фулл-контакте с лоу-киком'],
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
                    { degree: '', years: '', institution: 'Алтайская академия фитнеса — «универсальный тренер»' },
                    { degree: '', years: '', institution: 'Сертифицированный специалист по направлению «Воздушный танец на гамаке»' },
                    { degree: '', years: '', institution: 'Мастер — класс «Степ»' },
                    { degree: '', years: '', institution: 'Мастер — класс «Функциональный тренинг»' }
                ],
                about: 'Тренажёрный зал; офп; растяжка в гамаках; функциональный тренинг. Работа со взрослыми и детьми. Развитие всех физических качеств, укрепление мышечного корсета, коррекция фигуры.'
            },
            {
                name: 'Лебедева Мария',
                position: 'Тренер групповых программ, йога, воздушная гимнастика',
                photo: 'image/lebedeva.png',
                awards: ['1 взрослый разряд по лыжному спорту.', 'Дипломированный специалист по направлению «Воздушный танец в гамаке».', 'Сертифицированный тренер детских и взрослых направлений.'],
                education: [
                    { degree: 'Высшее педагогическое (АлтГПУ)', years: '', institution: 'факультет физической культуры, специальность: учитель физической культуры и спорта. Опыт работы более 15 лет.' }
                ],
                about: 'Йога, воздушная гимнастика, стретчинг, функциональная подготовка у детей и взрослых. Реабилитация после травм, коррекционные занятия с проблемами ОДА и стопы.'
            },
            {
                name: 'Гавриков Артём',
                position: 'Персональный тренер бассейна, аквааэробика',
                photo: 'image/gavrikov.png',
                awards: ['Тренер-преподаватель групповых программ и индивидуальных тренировок по плаванию (2014-2023)', 'Участник конференций по повышению квалификации'],
                education: [
                    { degree: '', years: '', institution: 'Диплом АлтГПА — специальность физическая культура (тренер-преподаватель)' },
                    { degree: '', years: '', institution: 'Диплом АлтГУ — высшее экономическое образование' },
                    { degree: '', years: '', institution: 'Опыт работы более 8 лет.' }
                ],
                about: 'Обучение плаванию всеми стилями. Проведение групповых и персональных тренировок. Индивидуальный подход к каждому клиенту. Помощь в развитии всех физических качеств.'
            },
            {
                name: 'Чернигина Елена',
                position: 'Тренер тренажерного зала и групповых программ',
                photo: 'image/chernigina.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Участник конвенций ITS (Новосибирск), Римини (Италия), семинаров Anatomyclub, MyFitLab' },
                    { degree: '', years: '', institution: 'Опыт работы более 8 лет' }
                ],
                about: 'Составление индивидуальных программ тренировок и питания. Общая физическая подготовка и коррекция осанки, работа со сколиозом. Похудение, набор мышечной массы, подготовка к соревнованиям.'
            },
            {
                name: 'Ушакова Людмила',
                position: 'Тренер по тхэквондо, единоборства',
                photo: 'image/ushakova.png',
                awards: ['Чемпионка и призер Европы', 'Призер чемпионатов России', 'Чемпионка Сибири', 'Абсолютная чемпионка Алтайского края'],
                education: [
                    { degree: '', years: '', institution: 'АлтГПУ, физическая культура' },
                    { degree: '', years: '', institution: 'Сертифицированный инструктор групповых программ' }
                ],
                about: 'Тренер по тхэквондо и оздоровительным направлениям. Стаж более 15 лет. Подготовка к соревнованиям любого уровня.'
            }
        ];

        function showTrainer(index) {
            const trainer = trainers[index];
            
            document.getElementById('trainerPhoto').src = trainer.photo;
            document.getElementById('trainerPhoto').onerror = function() {
                this.src = 'https://via.placeholder.com/200x200/7AFD68/333?text=' + encodeURIComponent(trainer.name.split(' ')[0]);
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