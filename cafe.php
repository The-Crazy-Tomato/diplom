<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кафе | Lili - клуб здоровья</title>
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
            --cafe-accent: #E8A87C;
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

        /* ===== ОПИСАНИЕ КАФЕ ===== */
        .cafe-description {
            background: var(--cafe-accent);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin: 0 2rem 3rem;
            color: white;
        }

        .cafe-description h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; }
        .cafe-description p { font-size: 1.05rem; line-height: 1.7; margin-bottom: 1rem; }
        .cafe-description ul { margin: 1.5rem 0; padding-left: 2rem; }
        .cafe-description li { margin-bottom: 0.8rem; line-height: 1.6; }
        .cafe-description h3 { font-size: 1.3rem; margin: 2rem 0 1rem; font-weight: 700; }

        /* ===== МЕНЮ ===== */
        .menu-section {
            padding: 0 2rem 3rem;
        }

        .menu-category {
            margin-bottom: 3rem;
        }

        .menu-category-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .menu-category-header::before {
            content: '';
            flex: 1;
            height: 2px;
            background: var(--black);
            opacity: 0.3;
        }

        .menu-category-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--black);
            white-space: nowrap;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .menu-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .menu-card-img {
            width: 100%;
            aspect-ratio: 1;
            background: #e5e5e5;
            overflow: hidden;
        }

        .menu-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .menu-card:hover .menu-card-img img {
            transform: scale(1.05);
        }

        .menu-card-content {
            padding: 1.2rem;
        }

        .menu-card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 0.5rem;
        }

        .menu-card-desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.8rem;
            line-height: 1.4;
        }

        .menu-card-price {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--cafe-accent);
        }

        .menu-card-weight {
            font-size: 0.8rem;
            color: #999;
            margin-top: 0.3rem;
        }

        /* ===== МОДАЛЬНОЕ ОКНО ===== */
        .dish-modal {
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

        .dish-modal-content {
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

        .dish-modal-close {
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

        .dish-modal-close:hover { transform: scale(1.1); }
        .dish-modal h2 { font-size: 2rem; color: var(--black); margin-bottom: 1.5rem; }
        .dish-modal p { line-height: 1.7; margin-bottom: 1rem; color: #333; }

        .dish-modal-img {
            width: 100%;
            height: 300px;
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 1.5rem;
            background: #e5e5e5;
        }

        .dish-modal-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dish-modal-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #eee;
        }

        .dish-modal-price {
            font-size: 2rem;
            font-weight: 800;
            color: var(--cafe-accent);
        }

        .dish-modal-weight {
            color: #666;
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
        .footer-copyright { width: 100%; text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(0,0,0,0.2); font-size: 0.85rem; }

        /* ===== АДАПТИВ ===== */
        @media (max-width: 992px) {
            .nav-bar { margin: 0 1rem 2rem; }
            .cafe-description, .menu-section { margin: 0 1rem 2rem; padding: 2rem; }
            .menu-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .nav-links { gap: 1rem; }
            .cafe-description h1 { font-size: 1.8rem; }
            .menu-grid { grid-template-columns: 1fr; }
            .menu-category-header h2 { font-size: 1.5rem; }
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
                <a href="cafe.php" class="active">Кафе</a>
                <a href="pool.php">Бассейн</a>
            </div>
            <div class="nav-row">
                <a href="adult_sports.php">Взрослый спорт клуб</a>
                <a href="catalog.php">каталог</a>
                <a href="news.php">новости</a>
            </div>
        </div>
    </nav>

    <!-- Описание кафе -->
    <section class="cafe-description">
        <h1>Кафе Lili</h1>
        <p>Кафе Lili — это уютное пространство для вкусного и полезного питания. Мы предлагаем свежие блюда из натуральных продуктов, приготовленные нашими шеф-поварами с любовью и заботой о вашем здоровье. Здесь можно перекусить до или после тренировки, провести время с семьёй или отметить День рождения ребёнка.</p>
        
        <p>Наше кафе расположено на первом этаже клуба и занимает более 200 м². Просторный зал с панорамными окнами, детская игровая зона, бесплатный Wi-Fi и приятная атмосфера делают каждое посещение приятным.</p>
        
        <p>Что мы предлагаем:</p>
        <ul>
            <li>разнообразное меню: супы, завтраки, обеды, салаты, десерты и напитки;</li>
            <li>только свежие и натуральные продукты от проверенных поставщиков;</li>
            <li>блюда для спортсменов: высокое содержание белка, сложные углеводы, минимум сахара;</li>
            <li>детское меню: полезные и вкусные блюда для маленьких гостей;</li>
            <li>вегетарианские и диетические блюда;</li>
            <li>свежая выпечка и десерты от нашего кондитера;</li>
            <li>ароматный кофе, чай, свежевыжатые соки и смузи;</li>
            <li>организация детских праздников и дней рождения;</li>
            <li>комфортная детская игровая зона с аниматором по выходным;</li>
            <li>бесплатная парковка для гостей кафе.</li>
        </ul>
        
        <p>Мы работаем ежедневно с 8:00 до 22:00. Завтраки подаём до 12:00, обеды — с 12:00 до 16:00, а вечером — лёгкие закуски и десерты. Приходите голодными — уходите довольными!</p>
        
        <h3>Для спортсменов:</h3>
        <p>Специальное меню для тех, кто следит за фигурой и результатами тренировок. Блюда с подсчётом КБЖУ, высокобелковые завтраки, сложные углеводы для энергии, полезные жиры. Наши повара проконсультируют по составу любого блюда.</p>
        
        <h3>Для детей:</h3>
        <p>Детское меню с полезными и вкусными блюдами: супы-пюре, паровые котлетки, каши, свежие фрукты. По выходным в кафе работает аниматор, а в игровой зоне дети могут весело провести время, пока родители отдыхают.</p>
        
        <h3>Праздники и мероприятия:</h3>
        <p>Организуем детские дни рождения, корпоративы и семейные праздники. Разработаем индивидуальное меню, украсим зал, предоставим аниматора и фотографа. Ваш праздник пройдёт незабываемо!</p>
    </section>

    <!-- Меню -->
    <section class="menu-section">
        
        <!-- СУПЫ -->
        <div class="menu-category">
            <div class="menu-category-header">
                <h2>Супы</h2>
            </div>
            <div class="menu-grid">
                <div class="menu-card" onclick="openDishModal('soup1')">
                    <div class="menu-card-img">
                        <img src="image/soup1.png" alt="Борщ" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Борщ'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Борщ классический</div>
                        <div class="menu-card-desc">Наваристый борщ с говядиной, сметаной и зеленью</div>
                        <div class="menu-card-price">280 ₽</div>
                        <div class="menu-card-weight">350 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('soup2')">
                    <div class="menu-card-img">
                        <img src="image/soup2.png" alt="Куриный суп" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Куриный+суп'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Куриный суп с лапшой</div>
                        <div class="menu-card-desc">Лёгкий бульон с домашней лапшой и овощами</div>
                        <div class="menu-card-price">240 ₽</div>
                        <div class="menu-card-weight">300 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('soup3')">
                    <div class="menu-card-img">
                        <img src="image/soup3.png" alt="Молочный суп" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Молочный+суп'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Молочный суп с лапшой</div>
                        <div class="menu-card-desc">Нежный молочный суп с домашней лапшой</div>
                        <div class="menu-card-price">200 ₽</div>
                        <div class="menu-card-weight">300 г</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ЗАВТРАК -->
        <div class="menu-category">
            <div class="menu-category-header">
                <h2>Завтрак</h2>
            </div>
            <div class="menu-grid">
                <div class="menu-card" onclick="openDishModal('breakfast1')">
                    <div class="menu-card-img">
                        <img src="image/breakfast1.png" alt="Геркулес" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Геркулес'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Геркулес</div>
                        <div class="menu-card-desc">Овсяная каша на молоке с мёдом, орехами или ягодами</div>
                        <div class="menu-card-price">220 ₽</div>
                        <div class="menu-card-weight">250 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('breakfast2')">
                    <div class="menu-card-img">
                        <img src="image/breakfast2.png" alt="Омлет" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Омлет'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Омлет с овощами</div>
                        <div class="menu-card-desc">Пышный омлет с помидорами, перцем и сыром</div>
                        <div class="menu-card-price">280 ₽</div>
                        <div class="menu-card-weight">220 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('breakfast3')">
                    <div class="menu-card-img">
                        <img src="image/breakfast3.png" alt="Йогурт" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Йогурт'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Йогурт с фруктами</div>
                        <div class="menu-card-desc">Натуральный греческий йогурт со свежими фруктами</div>
                        <div class="menu-card-price">240 ₽</div>
                        <div class="menu-card-weight">250 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('breakfast4')">
                    <div class="menu-card-img">
                        <img src="image/breakfast4.png" alt="Творог" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Творог'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Творог с фруктами</div>
                        <div class="menu-card-desc">Фермерский творог со свежими фруктами и ягодами</div>
                        <div class="menu-card-price">260 ₽</div>
                        <div class="menu-card-weight">200 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('breakfast5')">
                    <div class="menu-card-img">
                        <img src="image/breakfast5.png" alt="Салат" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Салат'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Салат с огурцом</div>
                        <div class="menu-card-desc">Свежий салат из огурцов с зеленью и оливковым маслом</div>
                        <div class="menu-card-price">180 ₽</div>
                        <div class="menu-card-weight">180 г</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('breakfast6')">
                    <div class="menu-card-img">
                        <img src="image/breakfast6.png" alt="Завтрак" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Завтрак'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Комплексный завтрак</div>
                        <div class="menu-card-desc">Яичница, тосты, овощи, сосиски и напиток на выбор</div>
                        <div class="menu-card-price">420 ₽</div>
                        <div class="menu-card-weight">380 г</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- НАПИТКИ -->
        <div class="menu-category">
            <div class="menu-category-header">
                <h2>Напитки</h2>
            </div>
            <div class="menu-grid">
                <div class="menu-card" onclick="openDishModal('drink1')">
                    <div class="menu-card-img">
                        <img src="image/drink1.png" alt="Чай" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Чай'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Чай с лимоном</div>
                        <div class="menu-card-desc">Ароматный чай с долькой свежего лимона</div>
                        <div class="menu-card-price">150 ₽</div>
                        <div class="menu-card-weight">350 мл</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('drink2')">
                    <div class="menu-card-img">
                        <img src="image/drink2.png" alt="Кофе" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Кофе'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Кофе</div>
                        <div class="menu-card-desc">Латте, раф, капучино, латте на банане, с орехами</div>
                        <div class="menu-card-price">180-220 ₽</div>
                        <div class="menu-card-weight">300 мл</div>
                    </div>
                </div>
                
                <div class="menu-card" onclick="openDishModal('drink3')">
                    <div class="menu-card-img">
                        <img src="image/drink3.png" alt="Сок" onerror="this.src='https://via.placeholder.com/300x300/E8A87C/fff?text=Сок'">
                    </div>
                    <div class="menu-card-content">
                        <div class="menu-card-title">Свежевыжатый сок</div>
                        <div class="menu-card-desc">Апельсиновый, яблочный, морковный или микс</div>
                        <div class="menu-card-price">200 ₽</div>
                        <div class="menu-card-weight">300 мл</div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Модальное окно блюда -->
    <div id="dishModal" class="dish-modal">
        <div class="dish-modal-content">
            <button class="dish-modal-close" onclick="closeDishModal()">×</button>
            <div class="dish-modal-img">
                <img id="dishModalImg" src="" alt="">
            </div>
            <h2 id="dishModalTitle"></h2>
            <p id="dishModalDesc"></p>
            <div class="dish-modal-info">
                <div class="dish-modal-price" id="dishModalPrice"></div>
                <div class="dish-modal-weight" id="dishModalWeight"></div>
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
        const dishesData = {
            'soup1': {
                title: 'Борщ классический',
                desc: 'Классический наваристый борщ с говядиной, свёклой, капустой и картофелем. Подаётся со сметаной и зеленью. Сытное и полезное блюдо для восстановления сил после тренировки.',
                price: '280 ₽',
                weight: '350 г',
                img: 'image/soup1.png'
            },
            'soup2': {
                title: 'Куриный суп с лапшой',
                desc: 'Лёгкий и ароматный бульон из фермерской курицы с домашней лапшой, морковью и зеленью. Идеально подходит для обеда или когда хочется чего-то тёплого и уютного.',
                price: '240 ₽',
                weight: '300 г',
                img: 'image/soup2.png'
            },
            'soup3': {
                title: 'Молочный суп с лапшой',
                desc: 'Нежный молочный суп с домашней лапшой. Лёгкий и питательный, идеален для завтрака или ужина. Подаётся с кусочком сливочного масла.',
                price: '200 ₽',
                weight: '300 г',
                img: 'image/soup3.png'
            },
            'breakfast1': {
                title: 'Геркулес',
                desc: 'Овсяная каша на молоке или воде. Подаётся с мёдом, орехами или свежими ягодами на выбор. Полезный завтрак, богатый клетчаткой и медленными углеводами.',
                price: '220 ₽',
                weight: '250 г',
                img: 'image/breakfast1.png'
            },
            'breakfast2': {
                title: 'Омлет с овощами',
                desc: 'Пышный омлет из трёх яиц с свежими помидорами, болгарским перцем и сыром моцарелла. Готовится на сливочном масле. Подаётся с тостом из цельнозернового хлеба. Высокое содержание белка — идеально после тренировки.',
                price: '280 ₽',
                weight: '220 г',
                img: 'image/breakfast2.png'
            },
            'breakfast3': {
                title: 'Йогурт со свежими фруктами',
                desc: 'Натуральный греческий йогурт с сезонными свежими фруктами (клубника, банан, киви, яблоко). Лёгкий и полезный завтрак для тех, кто следит за фигурой.',
                price: '240 ₽',
                weight: '250 г',
                img: 'image/breakfast3.png'
            },
            'breakfast4': {
                title: 'Творог с фруктами',
                desc: 'Фермерский творог 5% или 9% со свежими фруктами и ягодами. Можно добавить мёд или орехи. Отличный источник белка и кальция.',
                price: '260 ₽',
                weight: '200 г',
                img: 'image/breakfast4.png'
            },
            'breakfast5': {
                title: 'Салат с огурцом',
                desc: 'Свежий салат из огурцов с зеленью, заправленный оливковым маслом или сметаной. Можно добавить помидоры, редис или пекинскую капусту. Лёгкий и витаминный.',
                price: '180 ₽',
                weight: '180 г',
                img: 'image/breakfast5.png'
            },
            'breakfast6': {
                title: 'Комплексный завтрак',
                desc: 'Сытный комплексный завтрак: яичница из двух яиц, поджаренные тосты, свежие овощи, молочные сосиски и напиток на выбор. Идеально для тех, кто проголодался после утренней тренировки.',
                price: '420 ₽',
                weight: '380 г',
                img: 'image/breakfast6.png'
            },
            'drink1': {
                title: 'Чай с лимоном',
                desc: 'Ароматный чёрный или зелёный чай с долькой свежего лимона. Можно заказать с мёдом или имбирём. Отлично согревает и тонизирует.',
                price: '150 ₽',
                weight: '350 мл',
                img: 'image/drink1.png'
            },
            'drink2': {
                title: 'Кофе',
                desc: 'Свежесваренный кофе из зёрен арабики. На выбор:\n• Латте — с молоком и нежной пенкой\n• Раф — сливочный кофе с ванилью\n• Капучино — классический с пенкой\n• Латте на банане — с банановым сиропом\n• Латте с орехами — с фундуком или миндалём',
                price: '180-220 ₽',
                weight: '300 мл',
                img: 'image/drink2.png'
            },
            'drink3': {
                title: 'Свежевыжатый сок',
                desc: 'Свежевыжатый сок из апельсинов, яблок, моркови или микс фруктов на выбор. Без добавления сахара и консервантов. Заряд витаминов на весь день!',
                price: '200 ₽',
                weight: '300 мл',
                img: 'image/drink3.png'
            }
        };

        function openDishModal(dishId) {
            const dish = dishesData[dishId];
            if (dish) {
                document.getElementById('dishModalTitle').textContent = dish.title;
                document.getElementById('dishModalDesc').textContent = dish.desc;
                document.getElementById('dishModalPrice').textContent = dish.price;
                document.getElementById('dishModalWeight').textContent = dish.weight;
                
                const img = document.getElementById('dishModalImg');
                img.src = dish.img;
                img.onerror = function() {
                    this.src = 'https://via.placeholder.com/700x300/E8A87C/fff?text=' + encodeURIComponent(dish.title);
                };
                
                document.getElementById('dishModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDishModal() {
            document.getElementById('dishModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const dishModal = document.getElementById('dishModal');
            if (event.target === dishModal) {
                closeDishModal();
            }
        }
    </script>

</body>
</html>