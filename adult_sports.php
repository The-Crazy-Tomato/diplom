<?php
session_start();
$isTeacher = isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'teacher' || $_SESSION['user_role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Взрослый спорт клуб | Lili - клуб здоровья</title>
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
            --adult-sport: #FF6B35;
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

        /* ===== ОПИСАНИЕ ===== */
        .adult-description {
            background: var(--adult-sport);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
        }

        .adult-description h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; color: white; }
        .adult-description p { font-size: 1.05rem; line-height: 1.7; margin-bottom: 1rem; color: white; }
        .adult-description ul { margin: 1.5rem 0; padding-left: 2rem; }
        .adult-description li { margin-bottom: 0.8rem; line-height: 1.6; color: white; }
        .adult-description h3 { font-size: 1.3rem; margin: 2rem 0 1rem; font-weight: 700; color: white; }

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
            background: var(--adult-sport);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-schedule:hover { background: white; color: var(--black); transform: translateY(-2px); }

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
            background: var(--adult-sport);
            color: white;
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
        .adult-image-section { margin: 0 2rem 3rem; border-radius: var(--border-radius); overflow: hidden; }
        .adult-image-section img { width: 100%; height: auto; display: block; }

        /* ===== РАСПИСАНИЕ ===== */
        .adult-schedule {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .adult-schedule h2 { font-size: 2.2rem; font-weight: 700; margin-bottom: 2rem; }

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
            background: var(--adult-sport);
            padding: 3rem;
            flex: 0 0 350px;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
        }

        .team-list h2 { font-size: 2.5rem; font-weight: 800; margin-bottom: 2rem; color: white; }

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
            .adult-description, .group-program, .adult-schedule { margin: 0 1rem 2rem; padding: 2rem; }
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
            .adult-description h1 { font-size: 1.8rem; }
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
                <a href="fitness.php">Фитнес</a>
                <a href="kids_club.php">Детский клуб</a>
                <a href="cafe.php">Кафе</a>
                <a href="pool.php">Бассейн</a>
            </div>
            <div class="nav-row">
                <a href="adult_sports.php" class="active">Взрослый спорт клуб</a>
                <a href="catalog.php">каталог</a>
                <a href="news.php">новости</a>
            </div>
        </div>
    </nav>

    <!-- Описание -->
    <section class="adult-description">
        <h1>Взрослый спорт клуб</h1>
        <p>Взрослый спорт клуб Lili — это пространство для тех, кто хочет выйти за рамки обычного фитнеса и заниматься настоящим спортом. Здесь тренируются будущие чемпионы, любители единоборств, пауэрлифтеры и кроссфитеры. Профессиональное оборудование, опытные тренеры-спортсмены и атмосфера настоящего спортивного зала — всё для вашего прогресса.</p>
        
        <p>Наш спортивный клуб занимает более 1500 м² и включает в себя несколько специализированных зон для разных видов спорта. Мы создали условия как для любителей, так и для профессиональных спортсменов, готовящихся к соревнованиям.</p>
        
        <p>В нашем клубе всё продумано до мелочей:</p>
        <ul>
            <li>ринг для бокса и кикбоксинга профессионального размера 6×6 метров;</li>
            <li>зона единоборств с боксёрскими мешками, лапами, грушами и татами;</li>
            <li>силовая зона с олимпийскими помостами, штангами, гантелями до 50 кг;</li>
            <li>зона кроссфита с тумбами, канатами, гирями, санками и аэробайками;</li>
            <li>зона воркаута с турниками, брусьями, кольцами и канатной дорожкой;</li>
            <li>кардио-зона с беговыми дорожками, эллипсоидами и гребными тренажёрами;</li>
            <li>зона функционального тренинга с TRX-петлями, резинками, мячами;</li>
            <li>раздевалки с сауной, хаммамом и зоной восстановления;</li>
            <li>фитнес-бар с спортивным питанием и полезными перекусами;</li>
            <li>комната для тренеров с видеоразбором тренировок.</li>
        </ul>
        
        <p>Мы верим, что спорт — это не просто хобби, а образ жизни, который делает человека сильнее, увереннее и здоровее. Наши тренеры — действующие спортсмены и чемпионы, которые помогут вам достичь любых целей: от похудения до подготовки к соревнованиям.</p>
        
        <p>Все наши инструкторы имеют профильное спортивное образование, разряды и звания, многолетний опыт тренировок и выступлений. Среди них Кандидаты в мастера спорта, Мастера спорта, чемпионы России и международных турниров.</p>
        
        <p>Для вашего удобства мы разработали разнообразные направления, среди которых каждый найдёт занятие по душе:</p>
        
        <h3>Единоборства:</h3>
        <ul>
            <li>Бокс — классический английский бокс, техника удара и защиты</li>
            <li>Кикбоксинг — ударная техника руками и ногами</li>
            <li>Тхэквондо — корейское боевое искусство, олимпийский вид спорта</li>
            <li>ММА — смешанные единоборства, универсальная подготовка</li>
            <li>Грэпплинг — борьба в партере, submission техника</li>
        </ul>
        
        <h3>Силовые виды спорта:</h3>
        <ul>
            <li>Пауэрлифтинг — присед, жим лёжа, становая тяга</li>
            <li>Тяжёлая атлетика — рывок и толчок</li>
            <li>Гиревой спорт — толчок и рывок гири</li>
            <li>Армрестлинг — техника и сила хвата</li>
        </ul>
        
        <h3>Функциональный тренинг:</h3>
        <ul>
            <li>Cross Fit — высокоинтенсивные функциональные тренировки</li>
            <li>Функциональное многоборье — комплексное развитие</li>
            <li>Street Workout — уличные тренировки, воркаут</li>
            <li>HIIT — высокоинтенсивные интервальные тренировки</li>
        </ul>
        
        <h3>Спортивные игры:</h3>
        <ul>
            <li>Баскетбол — командная игра, техника и тактика</li>
            <li>Волейбол — командная игра на площадке</li>
            <li>Большой теннис — индивидуальная и парная игра</li>
            <li>Настольный теннис — скорость и реакция</li>
        </ul>
        
        <p>Наши тренеры с многолетним спортивным опытом легко составят для вас индивидуальную программу тренировок, которая приведёт к результату — будь то набор мышечной массы, подготовка к соревнованиям или просто поддержание отличной физической формы.</p>
        
        <h3>Персональные тренировки:</h3>
        <p>Индивидуальные занятия с персональным тренером — это самый быстрый путь к вашей цели. Тренер составит программу с учётом ваших особенностей, будет контролировать технику и мотивировать на каждом занятии. Подходит для любого уровня подготовки.</p>
        
        <h3>Подготовка к соревнованиям:</h3>
        <p>Мы готовим спортсменов к соревнованиям любого уровня: от городских до международных. Наши тренеры имеют опыт подготовки чемпионов и призеров различных турниров по боксу, кикбоксингу, тхэквондо, пауэрлифтингу и кроссфиту.</p>
        
        <h3>Спортивное питание и восстановление:</h3>
        <p>В нашем клубе есть фитнес-бар с широким выбором спортивного питания: протеины, гейнеры, аминокислоты, изотоники. После тренировки вас ждут сауна, хаммам и массажный кабинет для быстрого восстановления.</p>
        
        <h3>Абонементы:</h3>
        <p>Мы предлагаем различные варианты посещения: разовые тренировки, абонементы на 8, 12 или 24 занятия в месяц, безлимитные абонементы, семейные абонементы со скидкой, а также специальные программы для корпоративных клиентов и спортивных команд.</p>
        
        <p>Регулярные тренировки в нашем клубе помогут вам не только улучшить физическую форму, но и обрести уверенность в себе, найти новых друзей единомышленников и стать частью настоящего спортивного сообщества. Присоединяйтесь к нам!</p>
    </section>

    <!-- Групповая программа -->
    <section class="group-program">
        <div class="group-program-layout">
            <div class="group-program-left">
                <h2>Спортивные программы</h2>
                <button class="btn-schedule" onclick="document.querySelector('.adult-schedule').scrollIntoView({behavior: 'smooth'})">расписание</button>
            </div>
            
            <div class="group-program-right">
                <div class="programs-mosaic">
                    <!-- Ряд 1 -->
                    <div class="program-card size-small" onclick="openProgramModal('boxing')">
                        <img src="image/boxing.png" alt="Бокс" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Бокс'">
                        <div class="program-card-label">Бокс</div>
                    </div>
                    
                    <div class="program-card size-wide" onclick="openProgramModal('crossfit')">
                        <img src="image/crossfit.png" alt="Cross Fit" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Cross+Fit'">
                        <div class="program-card-label">Cross Fit</div>
                    </div>
                    
                    <!-- Ряд 2 -->
                    <div class="program-card size-tall" onclick="openProgramModal('kickboxing')">
                        <img src="image/kickboxing.png" alt="Кикбоксинг" onerror="this.src='https://via.placeholder.com/300x400/333/fff?text=Кикбоксинг'">
                        <div class="program-card-label">Кикбоксинг</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('taekwondo')">
                        <img src="image/taekwondo.png" alt="Тхэквондо" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Тхэквондо'">
                        <div class="program-card-label">Тхэквондо</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('powerlifting')">
                        <img src="image/powerlifting.png" alt="Пауэрлифтинг" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Пауэрлифтинг'">
                        <div class="program-card-label">Пауэрлифтинг</div>
                    </div>
                    
                    <!-- Ряд 3 -->
                    <div class="program-card size-wide" onclick="openProgramModal('mma')">
                        <img src="image/mma.png" alt="ММА" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=ММА'">
                        <div class="program-card-label" style="left: auto; right: 1rem;">ММА</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('workout')">
                        <img src="image/workout.png" alt="Street Workout" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Workout'">
                        <div class="program-card-label">Street Workout</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Картинка после программ -->
    <section class="adult-image-section">
        <img src="image/adult-sports-banner.png" alt="Взрослый спорт клуб" onerror="this.src='https://via.placeholder.com/1400x500/FF6B35/fff?text=Взрослый+спорт+клуб+Lili'">
    </section>

    <!-- Расписание -->
    <section class="adult-schedule">
        <h2>Расписание тренировок</h2>
        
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
            <div class="schedule-cell filled blue">Cross Fit</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Cross Fit</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Cross Fit</div>
            <div class="schedule-cell filled blue">Cross Fit</div>
            
            <!-- 8:00 -->
            <div class="time-cell">8:00</div>
            <div class="schedule-cell filled green">Бокс</div>
            <div class="schedule-cell filled cyan">Street Workout</div>
            <div class="schedule-cell filled green">Бокс</div>
            <div class="schedule-cell filled cyan">Street Workout</div>
            <div class="schedule-cell filled green">Бокс</div>
            <div class="schedule-cell"></div>
            
            <!-- 9:00 -->
            <div class="time-cell">9:00</div>
            <div class="schedule-cell filled cyan">Пауэрлифтинг</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled cyan">Пауэрлифтинг</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled cyan">Пауэрлифтинг</div>
            <div class="schedule-cell filled green">Тхэквондо</div>
            
            <!-- 10:00 -->
            <div class="time-cell">10:00</div>
            <div class="schedule-cell filled green">Тхэквондо</div>
            <div class="schedule-cell filled cyan">ММА</div>
            <div class="schedule-cell filled green">Тхэквондо</div>
            <div class="schedule-cell filled cyan">ММА</div>
            <div class="schedule-cell filled green">Тхэквондо</div>
            <div class="schedule-cell filled blue">Бокс</div>
            
            <!-- 11:00 -->
            <div class="time-cell">11:00</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled green">Cross Fit</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled green">Cross Fit</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled cyan">Пауэрлифтинг</div>
            
            <!-- 12:00 -->
            <div class="time-cell">12:00</div>
            <div class="schedule-cell filled cyan">Street Workout</div>
            <div class="schedule-cell filled blue">Бокс</div>
            <div class="schedule-cell filled cyan">Street Workout</div>
            <div class="schedule-cell filled blue">Бокс</div>
            <div class="schedule-cell filled cyan">Street Workout</div>
            <div class="schedule-cell"></div>
            
            <!-- 18:00 -->
            <div class="time-cell">18:00</div>
            <div class="schedule-cell filled green">ММА</div>
            <div class="schedule-cell filled cyan">Пауэрлифтинг</div>
            <div class="schedule-cell filled green">ММА</div>
            <div class="schedule-cell filled cyan">Пауэрлифтинг</div>
            <div class="schedule-cell filled green">ММА</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            
            <!-- 19:00 -->
            <div class="time-cell">19:00</div>
            <div class="schedule-cell filled blue">Бокс (продвинутый)</div>
            <div class="schedule-cell filled green">Тхэквондо</div>
            <div class="schedule-cell filled blue">Бокс (продвинутый)</div>
            <div class="schedule-cell filled green">Тхэквондо</div>
            <div class="schedule-cell filled blue">Бокс (продвинутый)</div>
            <div class="schedule-cell filled cyan">Cross Fit</div>
            
            <!-- 20:00 -->
            <div class="time-cell">20:00</div>
            <div class="schedule-cell filled cyan">Cross Fit</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled cyan">Cross Fit</div>
            <div class="schedule-cell filled blue">Кикбоксинг</div>
            <div class="schedule-cell filled cyan">Cross Fit</div>
            <div class="schedule-cell"></div>
            
            <!-- 21:00 -->
            <div class="time-cell">21:00</div>
            <div class="schedule-cell filled green">Street Workout</div>
            <div class="schedule-cell filled cyan">ММА</div>
            <div class="schedule-cell filled green">Street Workout</div>
            <div class="schedule-cell filled cyan">ММА</div>
            <div class="schedule-cell filled green">Street Workout</div>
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
                        <img src="image/drozdov.png" alt="Дроздов Дмитрий" onerror="this.src='https://via.placeholder.com/100x100/FF6B35/fff?text=Дроздов'">
                    </div>
                    <div class="team-member" onclick="showTrainer(1)">
                        <img src="image/ushakova.png" alt="Ушакова Людмила" onerror="this.src='https://via.placeholder.com/100x100/FF6B35/fff?text=Ушакова'">
                    </div>
                    <div class="team-member" onclick="showTrainer(2)">
                        <img src="image/chernigina.png" alt="Чернигина Елена" onerror="this.src='https://via.placeholder.com/100x100/FF6B35/fff?text=Чернигина'">
                    </div>
                    <div class="team-member" onclick="showTrainer(3)">
                        <img src="image/dushinina.png" alt="Душинина Дарья" onerror="this.src='https://via.placeholder.com/100x100/FF6B35/fff?text=Душинина'">
                    </div>
                </div>
            </div>
            
            <div class="team-detail">
                <div class="trainer-photo">
                    <img id="trainerPhoto" src="image/drozdov.png" alt="Тренер" onerror="this.src='https://via.placeholder.com/200x200/FF6B35/fff?text=Тренер'">
                </div>
                <div class="trainer-info">
                    <h3 id="trainerName">Дроздов Дмитрий</h3>
                    <p class="trainer-position" id="trainerPosition">Тренер по боксу и кикбоксингу</p>
                    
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
                <a href="#">Кафе</a>
                <a href="catalog.php">каталог</a>
            </div>
            <div class="footer-copyright">все права защищены и тд.....</div>
        </div>
    </footer>

    <script>
        const programsData = {
            'boxing': {
                title: 'Бокс',
                content: `
                    <p><strong>Бокс</strong> — это классическое английское единоборство, развивающее силу удара, скорость, выносливость и тактическое мышление. Один из самых популярных и эффективных видов спорта для самообороны и физической формы.</p>
                    <p>На занятиях вы изучите технику прямого, бокового и снизу ударов, работу в защите (блоки, уклоны, нырки), передвижения на ринге и тактику боя. Тренировки проходят с партнёром, на мешках, лапах и грушах.</p>
                    <p><strong>Для кого:</strong> для всех от 14 лет, независимо от уровня подготовки. Есть группы для начинающих и продвинутых.</p>
                    <p><strong>Эффект:</strong> развитие силы удара, скорости, координации, выносливости. Сжигание до 800 ккал за тренировку. Уверенность в себе.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Тренер:</strong> Дроздов Дмитрий — стаж более 20 лет, победитель краевых и всероссийских турниров по кикбоксингу и фулл-контакту.</p>
                `
            },
            'kickboxing': {
                title: 'Кикбоксинг',
                content: `
                    <p><strong>Кикбоксинг</strong> — это ударное единоборство, сочетающее технику бокса и удары ногами. Более динамичный и разнообразный вид спорта по сравнению с классическим боксом.</p>
                    <p>На занятиях вы освоите технику ударов руками (прямые, боковые, снизу) и ногами (лоу-кик, мидл-кик, хай-кик), работу в защите, передвижения и тактику боя. Тренировки включают работу на мешках, лапах, в парах и спарринги.</p>
                    <p><strong>Для кого:</strong> для всех от 14 лет. Группы делятся по уровню подготовки.</p>
                    <p><strong>Эффект:</strong> развитие всех физических качеств, отличная кардио-нагрузка, самооборона, уверенность в себе.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Форматы:</strong> лайт-контакт (лёгкий контакт), фулл-контакт (полный контакт), фулл-контакт с лоу-киком.</p>
                `
            },
            'taekwondo': {
                title: 'Тхэквондо',
                content: `
                    <p><strong>Тхэквондо</strong> — это корейское боевое искусство и олимпийский вид спорта, известный своей техникой ударов ногами. Развивает гибкость, скорость, координацию и дисциплину.</p>
                    <p>На занятиях изучаются базовые стойки, удары ногами (ап-чаги, ёп-чаги, твит-чаги), блоки, формы (пхумсэ) и спарринги. Особое внимание уделяется технике и точности движений.</p>
                    <p><strong>Для кого:</strong> для всех от 6 лет. Детские и взрослые группы.</p>
                    <p><strong>Эффект:</strong> развитие гибкости, скорости, координации, дисциплины. Подготовка к соревнованиям и сдаче на пояса (кып и дан).</p>
                    <p><strong>Продолжительность:</strong> 60-80 минут.</p>
                    <p><strong>Тренер:</strong> Ушакова Людмила — чемпионка и призер Европы, призер чемпионатов России, абсолютная чемпионка Алтайского края. Стаж более 15 лет.</p>
                `
            },
            'crossfit': {
                title: 'Cross Fit',
                content: `
                    <p><strong>Cross Fit</strong> — это высокоинтенсивная функциональная тренировка, сочетающая элементы тяжёлой атлетики, гимнастики и кардио. Каждый день — новая тренировка (WOD), что не даёт организму адаптироваться и обеспечивает постоянный прогресс.</p>
                    <p>Тренировки включают в себя разнообразные упражнения: рывки, толчки, подтягивания, отжимания, запрыгивания на тумбу, работу с гирями, канатами, санками, аэробайками и гребными тренажёрами.</p>
                    <p><strong>Для кого:</strong> для подготовленных клиентов с хорошим уровнем физической подготовки. Есть масштабирование нагрузки под любой уровень.</p>
                    <p><strong>Эффект:</strong> развитие силы, выносливости, скорости, координации, гибкости. Максимальное сжигание калорий — до 1000 ккал за тренировку.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Особенность:</strong> занятия проходят в минигруппах до 8 человек, что обеспечивает индивидуальный подход и мотивацию.</p>
                `
            },
            'powerlifting': {
                title: 'Пауэрлифтинг',
                content: `
                    <p><strong>Пауэрлифтинг</strong> — это силовой вид спорта, включающий три упражнения: приседание со штангой, жим лёжа и становая тяга. Цель — поднять максимальный вес в каждом упражнении.</p>
                    <p>Тренировки направлены на развитие максимальной силы, включают работу с большими весами, специальные вспомогательные упражнения и технику выполнения движений.</p>
                    <p><strong>Для кого:</strong> для всех, кто хочет развить максимальную силу. Есть группы для начинающих и продвинутых.</p>
                    <p><strong>Эффект:</strong> развитие максимальной силы всех групп мышц, укрепление связок и сухожилий, подготовка к соревнованиям.</p>
                    <p><strong>Продолжительность:</strong> 90-120 минут.</p>
                    <p><strong>Особенность:</strong> индивидуальный подход к каждому спортсмену, подготовка к соревнованиям любого уровня.</p>
                `
            },
            'mma': {
                title: 'ММА (Смешанные единоборства)',
                content: `
                    <p><strong>ММА</strong> — это смешанные единоборства, сочетающие технику бокса, кикбоксинга, борьбы, джиу-джитсу и других боевых искусств. Самый универсальный и зрелищный вид единоборств.</p>
                    <p>На занятиях вы освоите ударную технику (руки и ноги), борьбу в стойке и партере, submission технику (удушения и болевые приёмы), а также переходы между стойкой и партером.</p>
                    <p><strong>Для кого:</strong> для всех от 16 лет с хорошим уровнем физической подготовки.</p>
                    <p><strong>Эффект:</strong> развитие всех физических качеств, универсальная самооборона, уверенность в себе, отличная физическая форма.</p>
                    <p><strong>Продолжительность:</strong> 90 минут.</p>
                    <p><strong>Особенность:</strong> тренировки ведут несколько тренеров-специалистов по разным направлениям.</p>
                `
            },
            'workout': {
                title: 'Street Workout',
                content: `
                    <p><strong>Street Workout</strong> — это уличные тренировки на турниках, брусьях и других снарядах. Развивает силу, выносливость, координацию и чувство тела.</p>
                    <p>На занятиях вы освоите базовые элементы (подтягивания, отжимания, выходы силой), продвинутые элементы (флажок, передний вис, ласточка) и динамические элементы.</p>
                    <p><strong>Для кого:</strong> для всех от 14 лет. Группы делятся по уровню подготовки.</p>
                    <p><strong>Эффект:</strong> развитие функциональной силы, выносливости, координации, красивое рельефное тело.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Особенность:</strong> тренировки проходят как в зале, так и на улице в хорошую погоду.</p>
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
                document.getElementById('modalDesc').textContent = 'Подробная информация о тренировке «' + name + '» доступна у администратора клуба или в личном кабинете.';
                document.getElementById('modalStart').textContent = '--:--';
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
                position: 'Тренер по боксу и кикбоксингу',
                photo: 'image/drozdov.png',
                awards: [
                    'Победитель и призер краевых и всероссийских турниров',
                    'Квалифицируется в фулл-контакте и фулл-контакте с лоу-киком',
                    'Стаж тренировок более 20 лет'
                ],
                education: [
                    { degree: 'Высшее (Бакалавр)', years: '2014–2018 гг.', institution: 'Алтайский Государственный Педагогический Университет, ИФКиС, специальность «Физическая культура»' },
                    { degree: 'Высшее (Магистратура)', years: '2018–2020 гг.', institution: 'Алтайский Государственный Педагогический Университет, ИФКиС, специальность «Физическая культура»' }
                ],
                about: 'В Кикбоксинге более 20 лет. Для меня важно, чтобы каждый человек получил удовольствие от тренировок. Научу техническим навыкам и умениям, а также поставлю ударную технику: как руками, так и ногами. В процессе тренировок развиваются бойцовские качества, сила воли и характер. Подготовка к соревнованиям любого уровня. Обучение как взрослых, так и детей.'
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
                    { degree: '', years: '', institution: 'Сертифицированный инструктор групповых программ, детских направлений' }
                ],
                about: 'Тренер по тхэквондо и оздоровительным направлениям. Стаж более 15 лет. Подготовка к соревнованиям любого уровня, сдача на пояса. Работа с детьми и взрослыми.'
            },
            {
                name: 'Чернигина Елена',
                position: 'Тренер тренажерного зала, пауэрлифтинг',
                photo: 'image/chernigina.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Многократный участник конвенций ITS (Новосибирск), Римини (Италия), семинаров Anatomyclub, MyFitLab' },
                    { degree: '', years: '', institution: 'Опыт работы более 8 лет' }
                ],
                about: 'Составление индивидуальных программ тренировок и питания. Общая физическая подготовка и коррекция осанки, работа со сколиозом. Силовые тренировки, подготовка к соревнованиям по пауэрлифтингу.'
            },
            {
                name: 'Душинина Дарья',
                position: 'Тренер функционального тренинга, Cross Fit',
                photo: 'image/dushinina.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Алтайский государственный педагогический университет' },
                    { degree: '', years: '', institution: 'Алтайская академия фитнеса — «универсальный тренер»' },
                    { degree: '', years: '', institution: 'Мастер — класс «Функциональный тренинг»' }
                ],
                about: 'Функциональный тренинг, Cross Fit, ОФП. Работа со взрослыми и детьми. Развитие всех физических качеств, укрепление мышечного корсета, подготовка к соревнованиям.'
            }
        ];

        function showTrainer(index) {
            const trainer = trainers[index];
            
            document.getElementById('trainerPhoto').src = trainer.photo;
            document.getElementById('trainerPhoto').onerror = function() {
                this.src = 'https://via.placeholder.com/200x200/FF6B35/fff?text=' + encodeURIComponent(trainer.name.split(' ')[0]);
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