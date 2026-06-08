<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Бассейн | Lili - клуб здоровья</title>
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
            --green-pool: #89CAC7;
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

        /* ===== ОПИСАНИЕ БАССЕЙНА ===== */
        .pool-description {
            background: var(--green-pool);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
        }

        .pool-description h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--black); }
        .pool-description p { font-size: 1.05rem; line-height: 1.7; margin-bottom: 1rem; color: var(--black); }
        .pool-description ul { margin: 1.5rem 0; padding-left: 2rem; }
        .pool-description li { margin-bottom: 0.8rem; line-height: 1.6; }
        .pool-description h3 { font-size: 1.3rem; margin: 2rem 0 1rem; font-weight: 700; }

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
        .pool-image-section { margin: 0 2rem 3rem; border-radius: var(--border-radius); overflow: hidden; }
        .pool-image-section img { width: 100%; height: auto; display: block; }

        /* ===== РАСПИСАНИЕ ===== */
        .pool-schedule {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .pool-schedule h2 { font-size: 2.2rem; font-weight: 700; margin-bottom: 2rem; }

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
            background: var(--green-pool);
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
            .pool-description, .group-program, .pool-schedule { margin: 0 1rem 2rem; padding: 2rem; }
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
            .pool-description h1 { font-size: 1.8rem; }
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
                <a href="pool.php" class="active">Бассейн</a>
            </div>
            <div class="nav-row">
                <a href="adult_sports.php">Взрослый спорт клуб</a>
                <a href="catalog.php">каталог</a>
                <a href="news.php">новости</a>
            </div>
        </div>
    </nav>

    <!-- Описание бассейна -->
    <section class="pool-description">
        <h1>Бассейн</h1>
        <p>Бассейн в клубе Lili — это современное водное пространство для людей любого возраста: от малышей с 6 месяцев до опытных пловцов и спортсменов. Два бассейна, профессиональные тренеры и разнообразие программ — всё для вашего здоровья и удовольствия от воды.</p>
        
        <p>Наш плавательный комплекс расположен на первом этаже клуба и занимает более 800 м². Просторные раздевалки с душевыми, комфортная зона отдыха с панорамными окнами и профессиональная система очистки воды делают каждое посещение бассейна приятным и безопасным.</p>
        
        <p>В нашем комплексе всё продумано до мелочей:</p>
        <ul>
            <li>спортивный бассейн 25 метров с 4 дорожками для плавания и тренировок — глубина 1,8 м;</li>
            <li>тёплый бассейн для малышей и начинающих пловцов — глубина 0,8-1,2 м, температура воды 30-32°C;</li>
            <li>современная система очистки воды: многоступенчатая фильтрация и ультрафиолетовое обеззараживание без хлора;</li>
            <li>подогрев воды и воздуха до комфортной температуры круглый год;</li>
            <li>просторные раздевалки с индивидуальными шкафчиками, душевыми и фенами;</li>
            <li>финская сауна и хаммам для восстановления после тренировки;</li>
            <li>зона отдыха с мягкими креслами и панорамным видом на бассейн;</li>
            <li>профессиональное оборудование для тренировок: ласты, доски, колобашки, нудлы;</li>
            <li>детские раздевалки с душем для девочек и мальчиков;</li>
            <li>отдельный вход в бассейн с удобной парковкой.</li>
        </ul>
        
        <p>Мы верим, что плавание — это один из самых полезных и безопасных видов физической активности. Оно укрепляет все группы мышц, развивает дыхательную систему, улучшает осанку и снимает стресс. Наши тренеры помогут вам освоить технику плавания, подготовиться к соревнованиям или просто получить удовольствие от воды.</p>
        
        <p>Все наши инструкторы по плаванию имеют профильное образование, сертификаты международных федераций и многолетний опыт работы. Среди них Кандидаты в мастера спорта, судьи 1 категории и специалисты по реабилитации.</p>
        
        <p>Для вашего удобства мы разработали разнообразные направления плавания, среди которых каждый найдёт занятие по душе:</p>
        
        <h3>Плавание для взрослых:</h3>
        <ul>
            <li>Свободное плавание — самостоятельные занятия в выделенные часы</li>
            <li>Персональные тренировки с инструктором — постановка техники всех стилей</li>
            <li>Групповые занятия для начинающих — обучение с нуля</li>
            <li>Тренировки для продолжающих — совершенствование техники</li>
            <li>Подготовка к соревнованиям и сдаче норм ГТО</li>
        </ul>
        
        <h3>Аквааэробика и оздоровительные программы:</h3>
        <ul>
            <li>Аквааэробика — танцевальные и силовые упражнения в воде</li>
            <li>Аква-йога — йога в воде для глубокого расслабления</li>
            <li>Оздоровительное плавание — для людей с проблемами спины и суставов</li>
            <li>Плавание для беременных — безопасные упражнения в воде</li>
            <li>Реабилитационное плавание — восстановление после травм</li>
        </ul>
        
        <h3>Детское плавание:</h3>
        <ul>
            <li>«Мама + малыш» — занятия для детей от 6 месяцев с родителями</li>
            <li>Обучение плаванию детей от 3 лет — игровая форма</li>
            <li>Спортивное плавание для детей от 5 лет — все стили</li>
            <li>Подготовка к соревнованиям по плаванию</li>
            <li>Аква-гимнастика для детей — развитие координации в воде</li>
        </ul>
        
        <h3>Водные виды спорта:</h3>
        <ul>
            <li>Водное поло — командная игра в воде</li>
            <li>Синхронное плавание — грация и пластика в воде</li>
            <li>Аква-фитнес с ластами — интенсивная тренировка</li>
        </ul>
        
        <p>Наши тренеры с высшим спортивным образованием и многолетним опытом работы легко составят для вас индивидуальную программу тренировок, которая приведёт к результату — будь то освоение нового стиля плавания, подготовка к соревнованиям или восстановление после травмы.</p>
        
        <h3>Персональные тренировки:</h3>
        <p>Индивидуальные занятия с персональным тренером в бассейне — это самый быстрый путь к вашей цели. Тренер составит программу с учётом ваших особенностей, будет контролировать технику и мотивировать на каждом занятии. Подходит для любого уровня подготовки — от полного новичка до опытного пловца.</p>
        
        <h3>Абонементы и разовые посещения:</h3>
        <p>Мы предлагаем различные варианты посещения бассейна: разовые абонементы, абонементы на 8, 12 или 24 посещения в месяц, безлимитные абонементы, семейные абонементы со скидкой, а также специальные программы для корпоративных клиентов.</p>
        
        <h3>Безопасность:</h3>
        <p>На каждом занятии в бассейне присутствует сертифицированный спасатель. Вода проходит многоступенчатую очистку и регулярно проверяется лабораторией. Все тренеры имеют сертификаты по оказанию первой помощи на воде.</p>
        
        <p>Регулярные занятия в нашем бассейне помогут вам не только улучшить физическую форму, но и снять стресс, укрепить иммунитет, обрести уверенность в воде и найти новых друзей. Присоединяйтесь к нашему плавательному сообществу!</p>
    </section>

    <!-- Групповая программа -->
    <section class="group-program">
        <div class="group-program-layout">
            <div class="group-program-left">
                <h2>Программы бассейна</h2>
                <button class="btn-schedule" onclick="document.querySelector('.pool-schedule').scrollIntoView({behavior: 'smooth'})">расписание</button>
            </div>
            
            <div class="group-program-right">
                <div class="programs-mosaic">
                    <!-- Ряд 1 -->
                    <div class="program-card size-small" onclick="openProgramModal('swimming-adult')">
                        <img src="image/swimming-adult.png" alt="Плавание для взрослых" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Плавание'">
                        <div class="program-card-label">Плавание (взрослые)</div>
                    </div>
                    
                    <div class="program-card size-wide" onclick="openProgramModal('aqua-aerobics')">
                        <img src="image/aqua-aerobics.png" alt="Аквааэробика" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Аквааэробика'">
                        <div class="program-card-label">Аквааэробика</div>
                    </div>
                    
                    <!-- Ряд 2 -->
                    <div class="program-card size-tall" onclick="openProgramModal('kids-swimming')">
                        <img src="image/kids-swimming.png" alt="Детское плавание" onerror="this.src='https://via.placeholder.com/300x400/333/fff?text=Дети+в+бассейне'">
                        <div class="program-card-label">Детское плавание</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('water-polo')">
                        <img src="image/water-polo.png" alt="Водное поло" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Водное+поло'">
                        <div class="program-card-label">Водное поло</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('aqua-yoga')">
                        <img src="image/aqua-yoga.png" alt="Аква-йога" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Аква-йога'">
                        <div class="program-card-label">Аква-йога</div>
                    </div>
                    
                    <!-- Ряд 3 -->
                    <div class="program-card size-wide" onclick="openProgramModal('mom-baby')">
                        <img src="image/mom-baby.png" alt="Мама + малыш" onerror="this.src='https://via.placeholder.com/600x250/333/fff?text=Мама+и+малыш'">
                        <div class="program-card-label" style="left: auto; right: 1rem;">Мама + малыш</div>
                    </div>
                    
                    <div class="program-card size-small" onclick="openProgramModal('sport-swimming')">
                        <img src="image/sport-swimming.png" alt="Спортивное плавание" onerror="this.src='https://via.placeholder.com/300x200/333/fff?text=Спорт'">
                        <div class="program-card-label">Спортивное плавание</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Картинка после программ -->
    <section class="pool-image-section">
        <img src="image/pool-banner.png" alt="Бассейн" onerror="this.src='https://via.placeholder.com/1400x500/89CAC7/333?text=Бассейн+клуб+Lili'">
    </section>

    <!-- Расписание -->
    <section class="pool-schedule">
        <h2>Расписание бассейна</h2>
        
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
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            
            <!-- 8:00 -->
            <div class="time-cell">8:00</div>
            <div class="schedule-cell filled blue">Плавание. Профи</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Плавание. Профи</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue">Плавание. Профи</div>
            <div class="schedule-cell"></div>
            
            <!-- 9:00 -->
            <div class="time-cell">9:00</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            <div class="schedule-cell filled cyan">Мама + малыш</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            <div class="schedule-cell filled cyan">Мама + малыш</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            <div class="schedule-cell filled cyan">Мама + малыш</div>
            
            <!-- 10:00 -->
            <div class="time-cell">10:00</div>
            <div class="schedule-cell filled blue">Детское плавание (3-5 лет)</div>
            <div class="schedule-cell filled green">Аква-йога</div>
            <div class="schedule-cell filled blue">Детское плавание (3-5 лет)</div>
            <div class="schedule-cell filled green">Аква-йога</div>
            <div class="schedule-cell filled blue">Детское плавание (3-5 лет)</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            
            <!-- 11:00 -->
            <div class="time-cell">11:00</div>
            <div class="schedule-cell filled blue">Спортивное плавание</div>
            <div class="schedule-cell filled blue">Детское плавание (6-10 лет)</div>
            <div class="schedule-cell filled blue">Спортивное плавание</div>
            <div class="schedule-cell filled blue">Детское плавание (6-10 лет)</div>
            <div class="schedule-cell filled blue">Спортивное плавание</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            
            <!-- 12:00 -->
            <div class="time-cell">12:00</div>
            <div class="schedule-cell filled cyan">Водное поло</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Водное поло</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled cyan">Водное поло</div>
            <div class="schedule-cell filled blue">Детское плавание</div>
            
            <!-- 17:00 -->
            <div class="time-cell">17:00</div>
            <div class="schedule-cell filled blue">Детское плавание (7-12 лет)</div>
            <div class="schedule-cell filled blue">Спортивное плавание</div>
            <div class="schedule-cell filled blue">Детское плавание (7-12 лет)</div>
            <div class="schedule-cell filled blue">Спортивное плавание</div>
            <div class="schedule-cell filled blue">Детское плавание (7-12 лет)</div>
            <div class="schedule-cell"></div>
            
            <!-- 18:00 -->
            <div class="time-cell">18:00</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled green">Аквааэробика</div>
            <div class="schedule-cell"></div>
            
            <!-- 19:00 -->
            <div class="time-cell">19:00</div>
            <div class="schedule-cell filled blue">Плавание (взрослые)</div>
            <div class="schedule-cell filled blue">Персональные тренировки</div>
            <div class="schedule-cell filled blue">Плавание (взрослые)</div>
            <div class="schedule-cell filled blue">Персональные тренировки</div>
            <div class="schedule-cell filled blue">Плавание (взрослые)</div>
            <div class="schedule-cell"></div>
            
            <!-- 20:00 -->
            <div class="time-cell">20:00</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled green">Аква-йога</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled green">Аква-йога</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell"></div>
            
            <!-- 21:00 -->
            <div class="time-cell">21:00</div>
            <div class="schedule-cell filled blue">Плавание. Ласты</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled blue">Плавание. Ласты</div>
            <div class="schedule-cell filled cyan">Свободное плавание</div>
            <div class="schedule-cell filled blue">Плавание. Ласты</div>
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
                        <img src="image/gavrikov.png" alt="Гавриков Артём" onerror="this.src='https://via.placeholder.com/100x100/89CAC7/333?text=Гавриков'">
                    </div>
                    <div class="team-member" onclick="showTrainer(1)">
                        <img src="image/lukyanova.png" alt="Лукьянова Екатерина" onerror="this.src='https://via.placeholder.com/100x100/89CAC7/333?text=Лукьянова'">
                    </div>
                    <div class="team-member" onclick="showTrainer(2)">
                        <img src="image/nefedov.png" alt="Нефедов Данил" onerror="this.src='https://via.placeholder.com/100x100/89CAC7/333?text=Нефедов'">
                    </div>
                    <div class="team-member" onclick="showTrainer(3)">
                        <img src="image/sankova.png" alt="Санькова Ирина" onerror="this.src='https://via.placeholder.com/100x100/89CAC7/333?text=Санькова'">
                    </div>
                </div>
            </div>
            
            <div class="team-detail">
                <div class="trainer-photo">
                    <img id="trainerPhoto" src="image/gavrikov.png" alt="Тренер" onerror="this.src='https://via.placeholder.com/200x200/89CAC7/333?text=Тренер'">
                </div>
                <div class="trainer-info">
                    <h3 id="trainerName">Гавриков Артём</h3>
                    <p class="trainer-position" id="trainerPosition">Персональный тренер бассейна</p>
                    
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
            'swimming-adult': {
                title: 'Плавание для взрослых',
                content: `
                    <p><strong>Плавание для взрослых</strong> — это занятия для людей любого уровня подготовки: от тех, кто только учится держаться на воде, до опытных пловцов, совершенствующих технику.</p>
                    <p>На занятиях вы освоите все четыре стиля плавания: кроль, брасс, баттерфляй и плавание на спине. Тренер поставит правильную технику дыхания, координации движений и покажет эффективные тренировки.</p>
                    <p><strong>Для кого:</strong> для всех взрослых от 16 лет, независимо от уровня подготовки.</p>
                    <p><strong>Эффект:</strong> укрепление всех групп мышц, развитие дыхательной системы, улучшение осанки, снятие стресса, сжигание до 500 ккал за занятие.</p>
                    <p><strong>Продолжительность:</strong> 45-60 минут.</p>
                    <p><strong>Формат:</strong> групповые занятия до 6 человек или персональные тренировки.</p>
                `
            },
            'aqua-aerobics': {
                title: 'Аквааэробика',
                content: `
                    <p><strong>Аквааэробика</strong> — это танцевальные и силовые упражнения в воде под энергичную музыку. Сопротивление воды делает тренировку эффективнее, а плавучесть снижает нагрузку на суставы.</p>
                    <p>Занятия включают в себя элементы аэробики, силовые упражнения с использованием специального оборудования (нудлы, гантели, перчатки) и растяжку.</p>
                    <p><strong>Для кого:</strong> для всех, особенно полезно при проблемах с суставами, варикозе, лишнем весе.</p>
                    <p><strong>Эффект:</strong> укрепление мышц, улучшение кровообращения, снижение веса, антицеллюлитный эффект, улучшение настроения.</p>
                    <p><strong>Продолжительность:</strong> 45 минут.</p>
                    <p><strong>Особенность:</strong> подходит для беременных и людей с ограничениями по здоровью.</p>
                `
            },
            'kids-swimming': {
                title: 'Детское плавание',
                content: `
                    <p><strong>Детское плавание</strong> — это обучение плаванию детей в игровой форме. Мы принимаем детей от 3 лет и делим их на группы по возрасту и уровню подготовки.</p>
                    <p>На занятиях дети осваивают технику всех стилей плавания, учатся правильно дышать в воде, развивают координацию и уверенность в воде.</p>
                    <p><strong>Группы:</strong></p>
                    <ul>
                        <li>3-5 лет — адаптация к воде, базовые навыки</li>
                        <li>6-10 лет — освоение стилей плавания</li>
                        <li>11-14 лет — совершенствование техники, подготовка к соревнованиям</li>
                    </ul>
                    <p><strong>Продолжительность:</strong> 30-45 минут (в зависимости от возраста).</p>
                    <p><strong>Тренеры:</strong> Лукьянова Екатерина, Санькова Ирина — специалисты по работе с детьми.</p>
                `
            },
            'water-polo': {
                title: 'Водное поло',
                content: `
                    <p><strong>Водное поло</strong> — это динамичная командная игра в воде, сочетающая плавание, броски и тактическое мышление. Один из самых зрелищных водных видов спорта.</p>
                    <p>На занятиях вы освоите технику плавания в водном поло, броски мяча, игру в защите и нападении, а также командное взаимодействие.</p>
                    <p><strong>Для кого:</strong> для взрослых и подростков от 14 лет с хорошим уровнем плавания.</p>
                    <p><strong>Эффект:</strong> развитие выносливости, силы, скорости, командного духа. Сжигание до 700 ккал за игру.</p>
                    <p><strong>Продолжительность:</strong> 60 минут.</p>
                    <p><strong>Формат:</strong> командные тренировки и товарищеские игры.</p>
                `
            },
            'aqua-yoga': {
                title: 'Аква-йога',
                content: `
                    <p><strong>Аква-йога</strong> — это сочетание классических йога-асан и упражнений в воде. Водная среда усиливает эффект растяжки и снижает нагрузку на позвоночник.</p>
                    <p>Занятия проходят в спокойном темпе с акцентом на дыхание, растяжку и расслабление. Идеально подходит для снятия стресса после рабочего дня.</p>
                    <p><strong>Для кого:</strong> для всех, особенно полезно при болях в спине, стрессе, проблемах со сном.</p>
                    <p><strong>Эффект:</strong> улучшение гибкости, снятие мышечного напряжения, гармонизация тела и ума, улучшение сна.</p>
                    <p><strong>Продолжительность:</strong> 45 минут.</p>
                `
            },
            'mom-baby': {
                title: 'Мама + малыш',
                content: `
                    <p><strong>Мама + малыш</strong> — это специальные занятия для мам с детьми от 6 месяцев в тёплом бассейне. Уникальная возможность укрепить здоровье малыша и восстановить форму после родов.</p>
                    <p>Занятия включают в себя упражнения на адаптацию ребёнка к воде, развивающие игры, плавание с поддержкой и гимнастику для мамы.</p>
                    <p><strong>Для кого:</strong> для мам с детьми от 6 месяцев до 3 лет.</p>
                    <p><strong>Эффект для малыша:</strong> укрепление иммунитета, развитие координации, улучшение сна и аппетита.</p>
                    <p><strong>Эффект для мамы:</strong> восстановление после родов, укрепление мышц, снятие стресса.</p>
                    <p><strong>Продолжительность:</strong> 30 минут.</p>
                    <p><strong>Температура воды:</strong> 30-32°C.</p>
                    <p><strong>Тренер:</strong> Лукьянова Екатерина — сертифицированный специалист по раннему плаванию.</p>
                `
            },
            'sport-swimming': {
                title: 'Спортивное плавание',
                content: `
                    <p><strong>Спортивное плавание</strong> — это тренировки для тех, кто хочет плавать быстро и технично. Подготовка к соревнованиям, сдаче норм ГТО и улучшение личных результатов.</p>
                    <p>Тренировки включают в себя интервальные серии, работу над техникой всех стилей, стартовые прыжки и повороты, а также развитие выносливости и скорости.</p>
                    <p><strong>Для кого:</strong> для подростков и взрослых с хорошим уровнем плавания.</p>
                    <p><strong>Эффект:</strong> улучшение спортивных результатов, развитие всех физических качеств, подготовка к соревнованиям.</p>
                    <p><strong>Продолжительность:</strong> 60-90 минут.</p>
                    <p><strong>Тренер:</strong> Нефедов Данил — КМС по плаванию, судья 1 категории.</p>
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
                position: 'Персональный тренер бассейна, специалист по раннему плаванию',
                photo: 'image/lukyanova.png',
                awards: [],
                education: [
                    { degree: '', years: '', institution: 'Диплом АлтГПУ по направлению детской психологии, факультет психологии и педагогики' },
                    { degree: '', years: '', institution: 'Диплом АлтГПУ по направлению физкультурно-управленческой деятельности, факультет физической культуры и спорта' },
                    { degree: '', years: '', institution: 'Опыт работы 4 года' },
                    { degree: '', years: '', institution: 'Сертификат о курсе повышения квалификации «Формирование правильных двигательных навыков 4 месяца — 3 года»' },
                    { degree: '', years: '', institution: 'Сертификат о курсе повышения квалификации «Осознанное погружение 0+»' }
                ],
                about: 'Имеется опыт работы с людьми после компрессионного перелома. Обучение двигательным навыкам детей от рождения, с консультацией родителей. Работа с детьми от рождения и до 3 лет по методике "Осознанное погружение". Постановка техники детям и взрослым. Работа со страхами и фобиями в бассейне. Проведение групповых программ «Мама + малыш».'
            },
            {
                name: 'Нефедов Данил',
                position: 'Персональный тренер бассейна, спортивное плавание',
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
                about: 'Обучение плаванию с 4 лет и старше, проведение персональных и групповых занятий, индивидуальный подход к каждому клиенту. Подготовка к соревнованиям любого уровня.'
            },
            {
                name: 'Санькова Ирина',
                position: 'Персональный тренер бассейна, водное поло',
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
                about: 'Обучение плаванию и баскетболу с нуля, корректировка техники. Восстановление и реабилитация организма после травм, операций, профилактика. Девиз: Спорт-Движение-Жизнь. Делай всё от души и люди к тебе потянутся. Люблю свою работу и детей.'
            }
        ];

        function showTrainer(index) {
            const trainer = trainers[index];
            
            document.getElementById('trainerPhoto').src = trainer.photo;
            document.getElementById('trainerPhoto').onerror = function() {
                this.src = 'https://via.placeholder.com/200x200/89CAC7/333?text=' + encodeURIComponent(trainer.name.split(' ')[0]);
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