<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог инвентаря | Lili - клуб здоровья</title>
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
        .catalog-hero {
            background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-secondary) 100%);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .catalog-hero::before {
            content: '🏋️';
            position: absolute;
            font-size: 15rem;
            opacity: 0.1;
            top: -3rem;
            right: -2rem;
        }

        .catalog-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .catalog-hero p {
            font-size: 1.2rem;
            color: var(--black);
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ===== КОНТЕЙНЕР ===== */
        .catalog-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem 3rem;
        }

        /* ===== РАЗДЕЛЫ ===== */
        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 3rem 0 2rem;
            color: var(--black);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 3px;
            background: linear-gradient(90deg, var(--black), transparent);
            opacity: 0.2;
        }

        .section-icon {
            font-size: 2.5rem;
        }

        /* ===== СЕТКА ТОВАРОВ ===== */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .item-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .item-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .item-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            position: relative;
            overflow: hidden;
        }

        .item-image::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .item-card:hover .item-image::before {
            opacity: 1;
        }

        .item-content {
            padding: 1.5rem;
        }

        .item-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 0.5rem;
        }

        .item-specs {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .item-description {
            font-size: 0.85rem;
            color: #888;
            line-height: 1.5;
        }

        .item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .item-weight {
            font-size: 0.9rem;
            color: #999;
            font-weight: 500;
        }

        .item-btn {
            background: var(--black);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .item-btn:hover {
            background: var(--green-primary);
            color: var(--black);
        }

        /* ===== МОДАЛЬНОЕ ОКНО ===== */
        .modal {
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

        .modal-content {
            background: white;
            border-radius: 32px;
            max-width: 600px;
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
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: var(--black);
        }

        .modal-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            margin-bottom: 1.5rem;
        }

        .modal-description {
            font-size: 1rem;
            line-height: 1.7;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .modal-specs {
            background: #f9f9f9;
            border-radius: 16px;
            padding: 1.5rem;
        }

        .modal-specs h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--black);
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 0.6rem 0;
            border-bottom: 1px solid #eee;
        }

        .spec-item:last-child { border-bottom: none; }

        .spec-label { color: #666; }
        .spec-value { font-weight: 600; color: var(--black); }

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
            .catalog-container { padding: 0 1rem 2rem; }
            .catalog-hero { margin: 0 1rem 2rem; padding: 2rem; }
            .catalog-hero h1 { font-size: 2.2rem; }
        }

        @media (max-width: 768px) {
            .nav-links { gap: 1rem; }
            .catalog-hero h1 { font-size: 1.8rem; }
            .items-grid { grid-template-columns: 1fr; }
            .footer-container { flex-direction: column; }
            .footer-nav { grid-template-columns: repeat(2, 1fr); }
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
                <a href="catalog.php" class="active">каталог</a>
                <a href="news.php">новости</a>
            </div>
        </div>
    </nav>

    <!-- Герой -->
    <section class="catalog-hero">
        <h1>🏋️ Каталог инвентаря</h1>
        <p>Профессиональное оборудование и инвентарь для ваших тренировок. Всё, что нужно для эффективных занятий в нашем клубе.</p>
    </section>

    <div class="catalog-container">

        <!-- ШТАНГИ И БЛИНЫ -->
        <h2 class="section-title"><span class="section-icon">🏋️</span> Штанги и блины</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('barbell-olympic')">
                <div class="item-image">🏋️</div>
                <div class="item-content">
                    <h3 class="item-name">Олимпийская штанга</h3>
                    <p class="item-specs">20 кг, 220 см, хромированная сталь</p>
                    <p class="item-description">Профессиональная олимпийская штанга с игольчатыми подшипниками</p>
                    <div class="item-footer">
                        <span class="item-weight">20 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('barbell-womens')">
                <div class="item-image" style="background: linear-gradient(135deg, #FD79A8, #FDCB6E);">🏋️♀️</div>
                <div class="item-content">
                    <h3 class="item-name">Женская штанга</h3>
                    <p class="item-specs">15 кг, 205 см, диаметр 25 мм</p>
                    <p class="item-description">Специальная женская штанга с уменьшенным диаметром грифа</p>
                    <div class="item-footer">
                        <span class="item-weight">15 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('plates-olympic')">
                <div class="item-image" style="background: linear-gradient(135deg, #6C5CE7, #A29BFE);">⚫</div>
                <div class="item-content">
                    <h3 class="item-name">Олимпийские блины</h3>
                    <p class="item-specs">2.5, 5, 10, 15, 20, 25 кг</p>
                    <p class="item-description">Чугунные блины с обрезиненным покрытием</p>
                    <div class="item-footer">
                        <span class="item-weight">до 25 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('bumper-plates')">
                <div class="item-image" style="background: linear-gradient(135deg, #00E5FF, #89CAC7);">🔵</div>
                <div class="item-content">
                    <h3 class="item-name">Бамперные блины</h3>
                    <p class="item-specs">10, 15, 20, 25 кг, цветные</p>
                    <p class="item-description">Резиновые блины для кроссфита и тяжёлой атлетики</p>
                    <div class="item-footer">
                        <span class="item-weight">до 25 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ГАНТЕЛИ -->
        <h2 class="section-title"><span class="section-icon">💪</span> Гантели</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('dumbbells-fixed')">
                <div class="item-image">🏋️</div>
                <div class="item-content">
                    <h3 class="item-name">Гантели фиксированные</h3>
                    <p class="item-specs">2-50 кг, шаг 2 кг</p>
                    <p class="item-description">Профессиональные гантели с обрезиненными головками</p>
                    <div class="item-footer">
                        <span class="item-weight">2-50 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('dumbbells-adjustable')">
                <div class="item-image" style="background: linear-gradient(135deg, #00FF99, #89CAC7);">🎯</div>
                <div class="item-content">
                    <h3 class="item-name">Гантели разборные</h3>
                    <p class="item-specs">2-24 кг, быстросъёмные замки</p>
                    <p class="item-description">Регулируемые гантели с набором блинов</p>
                    <div class="item-footer">
                        <span class="item-weight">до 24 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('dumbbells-neoprene')">
                <div class="item-image" style="background: linear-gradient(135deg, #FD79A8, #E84393);">💗</div>
                <div class="item-content">
                    <h3 class="item-name">Неопреновые гантели</h3>
                    <p class="item-specs">0.5-5 кг, цветные</p>
                    <p class="item-description">Лёгкие гантели для аэробики и фитнеса</p>
                    <div class="item-footer">
                        <span class="item-weight">0.5-5 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ГИРИ -->
        <h2 class="section-title"><span class="section-icon">⚫</span> Гири</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('kettlebell-cast')">
                <div class="item-image">🏋️</div>
                <div class="item-content">
                    <h3 class="item-name">Гири чугунные</h3>
                    <p class="item-specs">8, 12, 16, 20, 24, 32 кг</p>
                    <p class="item-description">Классические гири с порошковым покрытием</p>
                    <div class="item-footer">
                        <span class="item-weight">до 32 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('kettlebell-competition')">
                <div class="item-image" style="background: linear-gradient(135deg, #FFD93D, #FF6B6B);">🥇</div>
                <div class="item-content">
                    <h3 class="item-name">Гири соревновательные</h3>
                    <p class="item-specs">12, 16, 20, 24, 28, 32 кг</p>
                    <p class="item-description">Стандартные гири одинакового размера для гиревого спорта</p>
                    <div class="item-footer">
                        <span class="item-weight">до 32 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ТРЕНАЖЁРЫ -->
        <h2 class="section-title"><span class="section-icon">🏃</span> Кардио-тренажёры</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('treadmill')">
                <div class="item-image">🏃</div>
                <div class="item-content">
                    <h3 class="item-name">Беговые дорожки Technogym</h3>
                    <p class="item-specs">Скорость до 22 км/ч, наклон 0-15%</p>
                    <p class="item-description">Профессиональные дорожки с амортизацией</p>
                    <div class="item-footer">
                        <span class="item-weight">180 кг макс.</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('bike')">
                <div class="item-image" style="background: linear-gradient(135deg, #00E5FF, #89CAC7);">🚴</div>
                <div class="item-content">
                    <h3 class="item-name">Велотренажёры</h3>
                    <p class="item-specs">Магнитное сопротивление, 18 кг маховик</p>
                    <p class="item-description">Сайкл-байки для групповых и индивидуальных тренировок</p>
                    <div class="item-footer">
                        <span class="item-weight">150 кг макс.</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('rower')">
                <div class="item-image" style="background: linear-gradient(135deg, #6C5CE7, #A29BFE);">🚣</div>
                <div class="item-content">
                    <h3 class="item-name">Гребной тренажёр Concept2</h3>
                    <p class="item-specs">Воздушное сопротивление, монитор PM5</p>
                    <p class="item-description">Профессиональный гребной тренажёр</p>
                    <div class="item-footer">
                        <span class="item-weight">225 кг макс.</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('elliptical')">
                <div class="item-image" style="background: linear-gradient(135deg, #FD79A8, #FDCB6E);">🦵</div>
                <div class="item-content">
                    <h3 class="item-name">Эллиптические тренажёры</h3>
                    <p class="item-specs">Длина шага 50 см, 20 уровней</p>
                    <p class="item-description">Низкоударная кардио-тренировка</p>
                    <div class="item-footer">
                        <span class="item-weight">160 кг макс.</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ФУНКЦИОНАЛЬНЫЙ ТРЕНАЖЁРЫ -->
        <h2 class="section-title"><span class="section-icon">🎯</span> Функциональное оборудование</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('trx')">
                <div class="item-image">🔗</div>
                <div class="item-content">
                    <h3 class="item-name">TRX-петли</h3>
                    <p class="item-specs">Профессиональные, до 180 кг</p>
                    <p class="item-description">Петли для функционального тренинга</p>
                    <div class="item-footer">
                        <span class="item-weight">8 комплектов</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('battle-ropes')">
                <div class="item-image" style="background: linear-gradient(135deg, #00FF99, #89CAC7);">🔗</div>
                <div class="item-content">
                    <h3 class="item-name">Боевые канаты</h3>
                    <p class="item-specs">Диаметр 38 мм, длина 9 и 15 м</p>
                    <p class="item-description">Канаты для высокоинтенсивных тренировок</p>
                    <div class="item-footer">
                        <span class="item-weight">до 15 м</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('medicine-ball')">
                <div class="item-image" style="background: linear-gradient(135deg, #FF6B35, #F7931E);">⚽</div>
                <div class="item-content">
                    <h3 class="item-name">Медицинские мячи</h3>
                    <p class="item-specs">2-10 кг, прорезиненные</p>
                    <p class="item-description">Мячи для функциональных упражнений</p>
                    <div class="item-footer">
                        <span class="item-weight">до 10 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('plyo-box')">
                <div class="item-image" style="background: linear-gradient(135deg, #A29BFE, #6C5CE7);">📦</div>
                <div class="item-content">
                    <h3 class="item-name">Плиометрические тумбы</h3>
                    <p class="item-specs">50/60/75 см, мягкое покрытие</p>
                    <p class="item-description">Тумбы для прыжков и функциональных тренировок</p>
                    <div class="item-footer">
                        <span class="item-weight">8 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('sandbag')">
                <div class="item-image" style="background: linear-gradient(135deg, #FD79A8, #E84393);">🎒</div>
                <div class="item-content">
                    <h3 class="item-name">Сэндбэги (мешки с песком)</h3>
                    <p class="item-specs">10-30 кг, регулируемый вес</p>
                    <p class="item-description">Многофункциональные тренировочные мешки</p>
                    <div class="item-footer">
                        <span class="item-weight">до 30 кг</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('agility-ladder')">
                <div class="item-image" style="background: linear-gradient(135deg, #00E5FF, #89CAC7);">🔗</div>
                <div class="item-content">
                    <h3 class="item-name">Координационные лестницы</h3>
                    <p class="item-specs">Длина 6 м, 12 ступеней</p>
                    <p class="item-description">Лестницы для развития координации и скорости</p>
                    <div class="item-footer">
                        <span class="item-weight">4 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ЕДИНОБОРСТВА -->
        <h2 class="section-title"><span class="section-icon">🥊</span> Единоборства</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('punching-bag')">
                <div class="item-image">🥊</div>
                <div class="item-content">
                    <h3 class="item-name">Боксёрские мешки</h3>
                    <p class="item-specs">120 см, 40 кг, натуральная кожа</p>
                    <p class="item-description">Профессиональные набивные мешки</p>
                    <div class="item-footer">
                        <span class="item-weight">6 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('boxing-ring')">
                <div class="item-image" style="background: linear-gradient(135deg, #FF6B35, #F7931E);">🥊</div>
                <div class="item-content">
                    <h3 class="item-name">Боксёрский ринг</h3>
                    <p class="item-specs">6×6 м, 4 каната, маты 5 см</p>
                    <p class="item-description">Профессиональный ринг для тренировок и спаррингов</p>
                    <div class="item-footer">
                        <span class="item-weight">1 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('focus-mitts')">
                <div class="item-image" style="background: linear-gradient(135deg, #6C5CE7, #A29BFE);">🥊</div>
                <div class="item-content">
                    <h3 class="item-name">Лапы боксёрские</h3>
                    <p class="item-specs">Разные размеры, кожа</p>
                    <p class="item-description">Тренировочные лапы для работы с тренером</p>
                    <div class="item-footer">
                        <span class="item-weight">10 пар</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ЙОГА И РАСТЯЖКА -->
        <h2 class="section-title"><span class="section-icon">🧘</span> Йога и растяжка</h2>
        <div class="items-grid">
            <div class="item-card" onclick="openModal('yoga-mat')">
                <div class="item-image">🧘</div>
                <div class="item-content">
                    <h3 class="item-name">Коврики для йоги</h3>
                    <p class="item-specs">183×61 см, толщина 6 мм</p>
                    <p class="item-description">Нескользящие коврики из натурального каучука</p>
                    <div class="item-footer">
                        <span class="item-weight">30 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('fitball')">
                <div class="item-image" style="background: linear-gradient(135deg, #00FF99, #89CAC7);">⚪</div>
                <div class="item-content">
                    <h3 class="item-name">Фитболы</h3>
                    <p class="item-specs">Диаметр 65 см, антиразрывные</p>
                    <p class="item-description">Гимнастические мячи для пилатеса и йоги</p>
                    <div class="item-footer">
                        <span class="item-weight">20 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('foam-roller')">
                <div class="item-image" style="background: linear-gradient(135deg, #FD79A8, #FDCB6E);">🌀</div>
                <div class="item-content">
                    <h3 class="item-name">МФР-роллеры</h3>
                    <p class="item-specs">Длина 90 см, разная плотность</p>
                    <p class="item-description">Ролики для миофасциального релиза</p>
                    <div class="item-footer">
                        <span class="item-weight">15 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('yoga-blocks')">
                <div class="item-image" style="background: linear-gradient(135deg, #A29BFE, #6C5CE7);">🧱</div>
                <div class="item-content">
                    <h3 class="item-name">Йога-блоки</h3>
                    <p class="item-specs">23×15×10 см, EVA-пена</p>
                    <p class="item-description">Блоки для поддержки в асанах</p>
                    <div class="item-footer">
                        <span class="item-weight">20 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>

            <div class="item-card" onclick="openModal('yoga-straps')">
                <div class="item-image" style="background: linear-gradient(135deg, #00E5FF, #89CAC7);">🎗️</div>
                <div class="item-content">
                    <h3 class="item-name">Ремни для йоги</h3>
                    <p class="item-specs">Длина 2.5 м, хлопок</p>
                    <p class="item-description">Ремни для растяжки и сложных асан</p>
                    <div class="item-footer">
                        <span class="item-weight">15 шт</span>
                        <button class="item-btn">Подробнее</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Модальное окно -->
    <div id="itemModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div id="modalContent"></div>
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
        const itemsData = {
            'barbell-olympic': {
                name: 'Олимпийская штанга',
                emoji: '🏋️',
                description: 'Профессиональная олимпийская штанга весом 20 кг и длиной 220 см. Изготовлена из хромированной стали с игольчатыми подшипниками для плавного вращения. Выдерживает нагрузку до 700 кг. Используется для приседаний, жима лёжа, становой тяги и олимпийских упражнений.',
                specs: {
                    'Вес': '20 кг',
                    'Длина': '220 см',
                    'Диаметр грифа': '28 мм',
                    'Макс. нагрузка': '700 кг',
                    'Материал': 'Хромированная сталь',
                    'Подшипники': 'Игольчатые'
                }
            },
            'barbell-womens': {
                name: 'Женская штанга',
                emoji: '🏋️‍♀️',
                description: 'Специальная женская олимпийская штанга весом 15 кг и длиной 205 см. Уменьшенный диаметр грифа (25 мм) для удобного хвата. Идеальна для женских тренировок и олимпийских упражнений.',
                specs: {
                    'Вес': '15 кг',
                    'Длина': '205 см',
                    'Диаметр грифа': '25 мм',
                    'Макс. нагрузка': '500 кг',
                    'Материал': 'Хромированная сталь'
                }
            },
            'plates-olympic': {
                name: 'Олимпийские блины',
                emoji: '⚫',
                description: 'Чугунные олимпийские блины с обрезиненным покрытием. Диаметр отверстия 51 мм. Доступны в весах от 2.5 до 25 кг. Покрытие защищает пол и снижает шум.',
                specs: {
                    'Веса': '2.5, 5, 10, 15, 20, 25 кг',
                    'Диаметр отверстия': '51 мм',
                    'Материал': 'Чугун с резиной',
                    'Количество': 'Более 100 шт'
                }
            },
            'bumper-plates': {
                name: 'Бамперные блины',
                emoji: '🔵',
                description: 'Резиновые бамперные блины для кроссфита и тяжёлой атлетики. Можно ронять с высоты без повреждения пола и блинов. Цветная маркировка по весу (красный-25, синий-20, жёлтый-15, зелёный-10 кг).',
                specs: {
                    'Веса': '10, 15, 20, 25 кг',
                    'Диаметр': '450 мм (стандарт)',
                    'Материал': 'Резина высокой плотности',
                    'Цвет': 'По международному стандарту'
                }
            },
            'dumbbells-fixed': {
                name: 'Гантели фиксированные',
                emoji: '🏋️',
                description: 'Профессиональные гантели с фиксированным весом от 2 до 50 кг. Обрезиненные головки защищают пол и снижают шум. Хромированные грифы с насечкой для надёжного хвата.',
                specs: {
                    'Диапазон': '2-50 кг',
                    'Шаг': '2 кг',
                    'Покрытие': 'Обрезиненное',
                    'Гриф': 'Хромированный',
                    'Количество пар': '25 пар'
                }
            },
            'dumbbells-adjustable': {
                name: 'Гантели разборные',
                emoji: '🎯',
                description: 'Регулируемые гантели с быстросъёмными замками. Позволяют быстро менять вес от 2 до 24 кг. В комплекте набор обрезиненных блинов. Экономят место в зале.',
                specs: {
                    'Диапазон': '2-24 кг',
                    'Шаг': '2 кг',
                    'Замок': 'Быстросъёмный',
                    'Покрытие блинов': 'Обрезиненное',
                    'Количество пар': '6 пар'
                }
            },
            'dumbbells-neoprene': {
                name: 'Неопреновые гантели',
                emoji: '💗',
                description: 'Лёгкие гантели с неопреновым покрытием для аэробики, фитнеса и реабилитации. Удобный хват, не скользят в руках. Яркие цвета для разных весов.',
                specs: {
                    'Веса': '0.5, 1, 1.5, 2, 3, 4, 5 кг',
                    'Покрытие': 'Неопрен',
                    'Цвет': 'Разные цвета по весам',
                    'Количество': 'Более 50 пар'
                }
            },
            'kettlebell-cast': {
                name: 'Гири чугунные',
                emoji: '🏋️',
                description: 'Классические чугунные гири с порошковым покрытием. Используются для махов, тяг, приседаний и других функциональных упражнений. Развивают взрывную силу и выносливость.',
                specs: {
                    'Веса': '8, 12, 16, 20, 24, 32 кг',
                    'Материал': 'Чугун',
                    'Покрытие': 'Порошковое',
                    'Количество': '12 шт'
                }
            },
            'kettlebell-competition': {
                name: 'Гири соревновательные',
                emoji: '🥇',
                description: 'Стандартные соревновательные гири одинакового размера независимо от веса. Изготовлены из стали с цветным покрытием. Используются в гиревом спорте.',
                specs: {
                    'Веса': '12, 16, 20, 24, 28, 32 кг',
                    'Материал': 'Сталь',
                    'Размер': 'Стандартный (одинаковый)',
                    'Цвет': 'По международному стандарту'
                }
            },
            'treadmill': {
                name: 'Беговые дорожки Technogym',
                emoji: '🏃',
                description: 'Профессиональные беговые дорожки премиум-класса Technogym Excite Run. Амортизационная система снижает нагрузку на суставы. Встроенный экран с тренировочными программами, пульсометр.',
                specs: {
                    'Скорость': '0-22 км/ч',
                    'Наклон': '0-15%',
                    'Полотно': '150×55 см',
                    'Двигатель': '4.0 л.с.',
                    'Макс. вес': '180 кг',
                    'Количество': '8 шт'
                }
            },
            'bike': {
                name: 'Велотренажёры',
                emoji: '🚴',
                description: 'Профессиональные сайкл-байки с магнитной системой сопротивления. Бесшумный ход, регулируемое сиденье и руль, пульсометр. Идеальны для сайкл-тренировок и кардио-сессий.',
                specs: {
                    'Сопротивление': 'Магнитное',
                    'Маховик': '18 кг',
                    'Регулировки': 'Сиденье, руль',
                    'Пульсометр': 'Да',
                    'Макс. вес': '150 кг',
                    'Количество': '12 шт'
                }
            },
            'rower': {
                name: 'Гребной тренажёр Concept2',
                emoji: '🚣',
                description: 'Профессиональный гребной тренажёр Concept2 Model D с воздушным сопротивлением. Задействует 85% мышц тела. Встроенный монитор PM5 с тренировочными программами.',
                specs: {
                    'Тип': 'Воздушное сопротивление',
                    'Монитор': 'PM5',
                    'Длина': '244 см',
                    'Вес': '26 кг',
                    'Макс. вес': '225 кг',
                    'Количество': '4 шт'
                }
            },
            'elliptical': {
                name: 'Эллиптические тренажёры',
                emoji: '🦵',
                description: 'Эллиптические тренажёры для низкоударной кардио-тренировки. Длина шага 50 см, 20 уровней сопротивления. Задействуют все основные группы мышц без нагрузки на суставы.',
                specs: {
                    'Длина шага': '50 см',
                    'Уровни': '20',
                    'Пульсометр': 'Да',
                    'Макс. вес': '160 кг',
                    'Количество': '6 шт'
                }
            },
            'trx': {
                name: 'TRX-петли',
                emoji: '🔗',
                description: 'Профессиональные TRX-петли для функциональных тренировок. Позволяют выполнять более 300 упражнений на все группы мышц. Крепятся к потолку или стене. Используются в групповых и персональных тренировках.',
                specs: {
                    'Материал': 'Нейлон',
                    'Длина': '2.3 м',
                    'Макс. нагрузка': '180 кг',
                    'Крепление': 'Потолок/стена',
                    'Количество': '8 комплектов'
                }
            },
            'battle-ropes': {
                name: 'Боевые канаты',
                emoji: '🔗',
                description: 'Тяжёлые тренировочные канаты для высокоинтенсивных интервальных тренировок. Развивают выносливость, силу хвата и координацию. Длина 9 и 15 метров, диаметр 38 мм.',
                specs: {
                    'Диаметр': '38 мм',
                    'Длина': '9 м и 15 м',
                    'Материал': 'Полипропилен',
                    'Количество': '4 шт'
                }
            },
            'medicine-ball': {
                name: 'Медицинские мячи',
                emoji: '⚽',
                description: 'Прорезиненные медицинские мячи для функциональных упражнений, бросков и работы с партнёром. Не отскакивают от пола. Используются для развития взрывной силы.',
                specs: {
                    'Веса': '2, 4, 6, 8, 10 кг',
                    'Диаметр': '25-35 см',
                    'Покрытие': 'Прорезиненное',
                    'Количество': '20 шт'
                }
            },
            'plyo-box': {
                name: 'Плиометрические тумбы',
                emoji: '📦',
                description: 'Трёхуровневые плиометрические тумбы с мягкой поверхностью. Используются для бокс-прыжков, зашагиваний, отжиманий и других функциональных упражнений. Размеры: 50/60/75 см.',
                specs: {
                    'Размеры': '50/60/75 см',
                    'Покрытие': 'Пена + винил',
                    'Каркас': 'Фанера 18 мм',
                    'Макс. нагрузка': '150 кг',
                    'Количество': '8 шт'
                }
            },
            'sandbag': {
                name: 'Сэндбэги (мешки с песком)',
                emoji: '🎒',
                description: 'Многофункциональные тренировочные мешки с регулируемым весом. Используются для переноски, бросков, приседаний и других функциональных упражнений. Развивают силу хвата и кора.',
                specs: {
                    'Вес': '10, 20, 30 кг',
                    'Регулировка': 'Съёмные мешки с песком',
                    'Материал': 'Прочный нейлон',
                    'Ручки': '4-6 шт',
                    'Количество': '6 шт'
                }
            },
            'agility-ladder': {
                name: 'Координационные лестницы',
                emoji: '🔗',
                description: 'Координационные лестницы для развития скорости, ловкости и работы ног. Длина 6 метров, 12 ступеней. Используются в футболе, боксе, кроссфите и других видах спорта.',
                specs: {
                    'Длина': '6 м',
                    'Ступени': '12',
                    'Материал': 'Нейлоновые ремни',
                    'Количество': '4 шт'
                }
            },
            'punching-bag': {
                name: 'Боксёрские мешки',
                emoji: '🥊',
                description: 'Набивные боксёрские мешки из натуральной кожи высотой 120 см. Используются для отработки ударной техники в боксе, кикбоксинге и ММА. Крепятся на цепях к потолку.',
                specs: {
                    'Высота': '120 см',
                    'Диаметр': '35 см',
                    'Вес': '40 кг',
                    'Материал': 'Натуральная кожа',
                    'Количество': '6 шт'
                }
            },
            'boxing-ring': {
                name: 'Боксёрский ринг',
                emoji: '🥊',
                description: 'Профессиональный боксёрский ринг размером 6×6 метров с четырьмя канатами. Используется для тренировок и спаррингов по боксу, кикбоксингу и ММА. Соответствует международным стандартам.',
                specs: {
                    'Размер': '6×6 м',
                    'Высота': '1 м',
                    'Канаты': '4 шт',
                    'Покрытие': 'Маты 5 см',
                    'Стандарт': 'Международный'
                }
            },
            'focus-mitts': {
                name: 'Лапы боксёрские',
                emoji: '🥊',
                description: 'Тренировочные лапы для работы с тренером. Изготовлены из натуральной кожи с плотной набивкой. Разные размеры для взрослых и детей.',
                specs: {
                    'Размеры': 'S, M, L',
                    'Материал': 'Натуральная кожа',
                    'Набивка': 'Плотная пена',
                    'Количество': '10 пар'
                }
            },
            'yoga-mat': {
                name: 'Коврики для йоги',
                emoji: '🧘',
                description: 'Нескользящие коврики из натурального каучука толщиной 6 мм. Идеальны для йоги, пилатеса и растяжки. Гипоаллергенный материал, легко моется.',
                specs: {
                    'Размер': '183×61 см',
                    'Толщина': '6 мм',
                    'Материал': 'Натуральный каучук',
                    'Вес': '2.5 кг',
                    'Количество': '30 шт'
                }
            },
            'fitball': {
                name: 'Фитболы',
                emoji: '⚪',
                description: 'Антиразрывной фитбол диаметром 65 см. Используется в пилатесе, йоге, реабилитационных тренировках и для развития баланса. Выдерживает нагрузку до 300 кг.',
                specs: {
                    'Диаметр': '65 см',
                    'Материал': 'ПВХ антиразрывной',
                    'Макс. нагрузка': '300 кг',
                    'Насос': 'В комплекте',
                    'Количество': '20 шт'
                }
            },
            'foam-roller': {
                name: 'МФР-роллеры',
                emoji: '🌀',
                description: 'Ролики для миофасциального релиза (самомассажа). Разная плотность для различных уровней подготовки. Снимают мышечное напряжение, улучшают кровообращение.',
                specs: {
                    'Длина': '90 см',
                    'Диаметр': '15 см',
                    'Плотность': 'Средняя и высокая',
                    'Материал': 'EVA-пена',
                    'Количество': '15 шт'
                }
            },
            'yoga-blocks': {
                name: 'Йога-блоки',
                emoji: '🧱',
                description: 'Блоки из EVA-пены для поддержки в асанах и улучшения растяжки. Облегчают выполнение сложных поз. Лёгкие и прочные.',
                specs: {
                    'Размер': '23×15×10 см',
                    'Материал': 'EVA-пена',
                    'Вес': '150 г',
                    'Количество': '20 шт'
                }
            },
            'yoga-straps': {
                name: 'Ремни для йоги',
                emoji: '🎗️',
                description: 'Хлопковые ремни длиной 2.5 метра для растяжки и выполнения сложных асан. Помогают увеличить амплитуду движений. Прочная металлическая пряжка.',
                specs: {
                    'Длина': '2.5 м',
                    'Ширина': '3.8 см',
                    'Материал': 'Хлопок',
                    'Пряжка': 'Металлическая',
                    'Количество': '15 шт'
                }
            }
        };

        function openModal(itemId) {
            const item = itemsData[itemId];
            if (item) {
                const specsHtml = Object.entries(item.specs).map(([key, value]) => `
                    <div class="spec-item">
                        <span class="spec-label">${key}</span>
                        <span class="spec-value">${value}</span>
                    </div>
                `).join('');

                document.getElementById('modalContent').innerHTML = `
                    <div class="modal-image">${item.emoji}</div>
                    <h2>${item.name}</h2>
                    <p class="modal-description">${item.description}</p>
                    <div class="modal-specs">
                        <h3>Характеристики</h3>
                        ${specsHtml}
                    </div>
                `;

                document.getElementById('itemModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal() {
            document.getElementById('itemModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('itemModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>