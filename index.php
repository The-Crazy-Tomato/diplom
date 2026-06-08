<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lili - клуб здоровья | Главная</title>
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
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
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

        /* ===== УВЕДОМЛЕНИЕ О ПОКУПКЕ ===== */
        .purchase-notice {
            background: #e8f8e8;
            color: #2d7a2d;
            padding: 1rem 2rem;
            margin: 0 2rem 2rem;
            border-radius: 16px;
            border-left: 4px solid #2d7a2d;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ===== ГЛАВНЫЙ СЛАЙДЕР ===== */
        .hero-section {
            padding: 2rem;
            display: flex;
            gap: 2rem;
            margin-bottom: 3rem;
            align-items: stretch;
        }

        .hero-left {
            flex: 1;
            position: relative;
            border-radius: var(--border-radius);
            overflow: hidden;
            min-height: 400px;
        }

        .hero-left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-overlay {
            position: absolute;
            top: 2rem;
            left: 2rem;
            color: white;
            z-index: 10;
            transform: rotate(-5deg);
            transform-origin: left top;
        }

        .logo-overlay h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            font-style: italic;
        }

        .logo-overlay p {
            font-size: 1.1rem;
            font-weight: 500;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
            margin-left: 0.5rem;
        }

        .hero-right {
            flex: 1;
            background: var(--green-primary);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            position: relative;
            transition: background 0.3s ease;
        }

        .hero-right.active-slide-2 {
            background: var(--green-secondary);
        }

        .hero-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 2rem;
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

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--black);
            margin-bottom: 0.5rem;
            font-family: 'Montserrat', sans-serif;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--black);
            margin-bottom: 2rem;
            opacity: 0.8;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-detail, .btn-schedule {
            background: transparent;
            border: 2px solid var(--black);
            color: var(--black);
            padding: 0.8rem 2rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-detail:hover, .btn-schedule:hover {
            background: var(--black);
            color: white;
        }

        .slider-arrows {
            display: flex;
            gap: 0.5rem;
            margin-left: auto;
        }

        .arrow-btn {
            background: transparent;
            color: var(--black);
            border: 2px solid var(--black);
            width: 45px;
            height: 45px;
            cursor: pointer;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 700;
        }

        .arrow-btn:hover {
            background: var(--black);
            color: white;
            transform: scale(1.1);
        }

        .detail-view {
            display: none;
            background: white;
            border-radius: var(--border-radius);
            padding: 2.5rem;
            position: relative;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .detail-view h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--black);
        }

        .detail-view ul {
            margin: 1.5rem 0;
            padding-left: 2rem;
        }

        .detail-view li {
            margin-bottom: 0.8rem;
            line-height: 1.6;
        }

        .detail-view p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .back-btn {
            position: absolute;
            bottom: 2rem;
            right: 2rem;
            background: var(--black);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* ===== КЛУБНЫЕ КАРТЫ ===== */
        .cards-section {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin-bottom: 3rem;
        }

        .cards-header {
            color: white;
            margin-bottom: 2rem;
        }

        .cards-header h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .filters {
            margin-bottom: 2rem;
        }

        .filter-row {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-label {
            color: white;
            font-weight: 600;
            min-width: 100px;
        }

        .filter-options {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: white;
            color: var(--black);
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .card-item {
            border-radius: var(--border-radius);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            min-height: auto;
            position: relative;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .card-item.expanded {
            grid-row: span 2;
            min-height: auto;
        }

        .card-blue {
            background: #0066FF;
            color: white;
        }

        .card-green {
            background: #00FF99;
            color: var(--black);
        }

        .card-cyan {
            background: #00E5FF;
            color: var(--black);
        }

        .card-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .card-price {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }

        .card-features {
            display: flex;
            gap: 2rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .card-details {
            margin: 1.5rem 0;
            padding-top: 1rem;
            border-top: 1px solid rgba(0,0,0,0.2);
            display: none;
        }

        .card-item.expanded .card-details {
            display: block;
        }

        .card-details ul {
            list-style: none;
            padding: 0;
        }

        .card-details li {
            margin-bottom: 0.8rem;
            padding-left: 1.5rem;
            position: relative;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .card-details li::before {
            content: "•";
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 2rem 0 1rem 0;
        }

        .duration-text {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .btn-card-detail {
            background: transparent;
            border: 2px solid var(--black);
            color: inherit;
            padding: 0.5rem 1.5rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-card-detail:hover {
            background: var(--black);
            color: white;
        }

        .btn-buy {
            background: white;
            border: none;
            color: var(--black);
            padding: 1rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-buy:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            background: var(--green-primary);
        }

        /* ===== РАСПИСАНИЕ ===== */
        .schedule-section {
            background: var(--black);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin-bottom: 3rem;
            color: white;
        }

        .schedule-header {
            margin-bottom: 2rem;
        }

        .schedule-header h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .schedule-filters {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .schedule-filter-btn {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 0.7rem 1.8rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 500;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .schedule-filter-btn:hover, .schedule-filter-btn.active {
            background: white;
            color: var(--black);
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
            transition: all 0.3s ease;
            cursor: pointer;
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

        .schedule-cell.tall {
            min-height: 120px;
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

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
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

        /* ===== МОДАЛЬНОЕ ОКНО ПОКУПКИ ===== */
        .buy-modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1001;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .buy-modal-content {
            background: white;
            border-radius: 32px;
            max-width: 500px;
            width: 100%;
            padding: 2.5rem;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        .buy-modal h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--black);
        }

        .buy-card-info {
            background: #f9f9f9;
            padding: 1.5rem;
            border-radius: 16px;
            border-left: 4px solid var(--green-secondary);
            margin: 1.5rem 0;
        }

        .buy-card-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--black);
        }

        .buy-card-duration {
            color: #666;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .buy-card-price {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--green-primary);
            font-family: 'Montserrat', sans-serif;
        }

        .buy-warning {
            color: #c0392b;
            margin-top: 1rem;
            font-size: 0.9rem;
            display: none;
            padding: 0.8rem;
            background: #ffe5e5;
            border-radius: 12px;
            border-left: 3px solid #c0392b;
        }

        .buy-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn-cancel {
            flex: 1;
            padding: 1rem;
            background: #e0e0e0;
            color: var(--black);
            border: none;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: #ccc;
        }

        .btn-confirm {
            flex: 1;
            padding: 1rem;
            background: var(--black);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-confirm:hover {
            background: var(--green-primary);
            color: var(--black);
        }

        .btn-confirm:disabled {
            background: #999;
            cursor: not-allowed;
        }

        /* ===== КАРТА ЭТАЖЕЙ ===== */
        .map-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 3rem 2rem;
            margin-bottom: 3rem;
            text-align: center;
        }

        .map-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 2rem;
        }

        .map-container {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }

        .map-floor-selector {
            position: absolute;
            top: 2rem;
            left: 2rem;
            display: flex;
            gap: 1rem;
            z-index: 10;
        }

        .map-floor-btn {
            background: var(--black);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .map-floor-btn:hover, .map-floor-btn.active {
            background: var(--blue);
        }

        .map-image {
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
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
            .hero-section {
                flex-direction: column;
            }
            
            .hero-left {
                min-height: 300px;
            }
            
            .cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .schedule-grid {
                grid-template-columns: 80px repeat(6, minmax(120px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .header {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                align-items: flex-end;
            }
            
            .hero-section {
                padding: 1rem;
            }
            
            .hero-right {
                padding: 1.5rem;
            }
            
            .hero-title {
                font-size: 1.8rem;
            }
            
            .logo-overlay h1 {
                font-size: 2.5rem;
            }
            
            .cards-section, .schedule-section {
                padding: 1.5rem;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
            }
            
            .schedule-grid {
                grid-template-columns: 60px repeat(6, 100px);
                font-size: 0.8rem;
            }
            
            .schedule-header-cell, .time-cell {
                padding: 0.6rem;
                font-size: 0.8rem;
            }
            
            .card-name {
                font-size: 1.5rem;
            }
            
            .card-price {
                font-size: 1.6rem;
            }
            
            .footer-container {
                flex-direction: column;
            }
            
            .footer-nav {
                grid-template-columns: repeat(2, 1fr);
            }

            .buy-modal-content {
                padding: 1.5rem;
            }

            .buy-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <!-- Шапка -->
    <header class="header">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="user-badge">
                <div class="user-avatar">
                    <?php 
                    $first_name = explode(' ', $_SESSION['user_name'])[0];
                    echo mb_strtoupper(mb_substr($first_name, 0, 1, 'UTF-8'), 'UTF-8');
                    ?>
                </div>
                <span class="user-name">
                    <?php if ($_SESSION['user_role'] === 'teacher' || $_SESSION['user_role'] === 'admin'): ?>
                        <a href="trainer.php" style="color: var(--black); text-decoration: none;"><?= htmlspecialchars($_SESSION['user_name']) ?></a>
                    <?php else: ?>
                        <a href="account.php" style="color: var(--black); text-decoration: none;"><?= htmlspecialchars($_SESSION['user_name']) ?></a>
                    <?php endif; ?>
                </span>
            </div>
            <a href="logout.php" class="login-btn">ВЫХОД</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">вход</a>
        <?php endif; ?>
    </header>

    <!-- Уведомление о покупке -->
    <?php if (isset($_GET['purchase']) && $_GET['purchase'] === 'success'): ?>
        <div class="purchase-notice">
            ✅ Карта успешно куплена! Проверьте свой аккаунт.
        </div>
    <?php endif; ?>

    <!-- Главный слайдер -->
    <section class="hero-section">
        <div class="hero-left">
            <div class="logo-overlay">
                <h1>Lili</h1>
                <p>клуб здоровья</p>
            </div>
            <img id="slideImage" src="image/photo1.png" alt="Fitness" onerror="this.src='https://via.placeholder.com/600x400/333/fff?text=Lili+Fitness'">
        </div>
        
        <div class="hero-right" id="heroRight">
            <!-- Навигация внутри hero-right -->
            <nav class="hero-nav">
                <div class="nav-row">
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
            </nav>
            
            <div id="slide1Content">
                <h2 class="hero-title">Personal Fitness</h2>
                <p class="hero-subtitle">новый формат клубного членства</p>
                
                <div class="hero-buttons">
                    <button class="btn-detail" onclick="showDetail(1)">подробнее</button>
                    <button class="btn-schedule" onclick="document.querySelector('.schedule-section').scrollIntoView({behavior: 'smooth'})">расписание</button>
                    <div class="slider-arrows">
                        <button class="arrow-btn" onclick="prevSlide()">←</button>
                        <button class="arrow-btn" onclick="nextSlide()">→</button>
                    </div>
                </div>
                
                <div id="detail1" class="detail-view">
                    <h2>«Personal Fitness» — новый формат клубного членства!</h2>
                    <p>Клубная карта даст вам возможность заниматься спортом индивидуально с тренером, включает в себя:</p>
                    <ul>
                        <li>30 персональных тренировок в течение 90 дней,</li>
                        <li>душ и сухую финскую сауну в раздевалках.</li>
                    </ul>
                    <p><strong>Подробная информация по телефону +7 999999999999</strong></p>
                    <button class="back-btn" onclick="hideDetail(1)">назад</button>
                </div>
            </div>
            
            <div id="slide2Content" style="display: none;">
                <h2 class="hero-title">Делим карты по полам</h2>
                
                <div class="hero-buttons">
                    <button class="btn-detail" onclick="showDetail(2)">подробнее</button>
                    <button class="btn-schedule" onclick="document.querySelector('.schedule-section').scrollIntoView({behavior: 'smooth'})">расписание</button>
                    <div class="slider-arrows">
                        <button class="arrow-btn" onclick="prevSlide()">←</button>
                        <button class="arrow-btn" onclick="nextSlide()">→</button>
                    </div>
                </div>
                
                <div id="detail2" class="detail-view">
                    <h2>Делим карты пополам</h2>
                    <p>Весь июнь делим карты пополам #этоТВОЙшанс на выгоду до 30%</p>
                    <p>А еще… Приведи друга и получи риверсы* на свой счет</p>
                    <p><strong>Подробная информация по телефону +7 999999</strong></p>
                    <p>Количество абонементов ограничено.<br>
                    Акция действует с 01 по 30 июня 2026 года.<br>
                    <em>*1 риверс=1 рублю</em></p>
                    <button class="back-btn" onclick="hideDetail(2)">назад</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Клубные карты -->
    <section class="cards-section" id="cards-section">
        <div class="cards-header">
            <h2>Клубные карты</h2>
            
            <div class="filters">
                <div class="filter-row">
                    <span class="filter-label">время</span>
                    <div class="filter-options">
                        <button class="filter-btn active" data-filter="time" data-value="all">все</button>
                        <button class="filter-btn" data-filter="time" data-value="morning">утро</button>
                        <button class="filter-btn" data-filter="time" data-value="day">день</button>
                        <button class="filter-btn" data-filter="time" data-value="evening">вечер</button>
                        <button class="filter-btn" data-filter="time" data-value="weekend">выходной</button>
                    </div>
                </div>
                
                <div class="filter-row">
                    <span class="filter-label">мне нужно</span>
                    <div class="filter-options">
                        <button class="filter-btn active" data-filter="type" data-value="all">все</button>
                        <button class="filter-btn" data-filter="type" data-value="vip">vip</button>
                        <button class="filter-btn" data-filter="type" data-value="gym">Тренажёрный зал</button>
                        <button class="filter-btn" data-filter="type" data-value="group">Групповые занятия</button>
                        <button class="filter-btn" data-filter="type" data-value="pool">Бассейн</button>
                        <button class="filter-btn" data-filter="type" data-value="sauna">Банный комплекс</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="cards-grid" id="cardsGrid">
            <!-- Карта 1 - ПРЕМИУМ -->
            <div class="card-item card-blue" id="card1" data-time="all" data-type="vip gym group pool sauna">
                <div class="card-name">Карта ПРЕМИУМ</div>
                <div class="card-price">96 750 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                    <span class="feature">БАННЫЙ КОМПЛЕКС</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует всё время работы клуба</li>
                        <li>тренажёрный зал, групповые программы по расписанию, бассейн</li>
                        <li>оздоровительные услуги в аквазоне</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card1')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта ПРЕМИУМ', 96750, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 2 -->
            <div class="card-item card-green" id="card2" data-time="all" data-type="gym group">
                <div class="card-name">Карта полного дня (суша)</div>
                <div class="card-price">41 350 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует всё время работы клуба</li>
                        <li>тренажерный зал, групповые программы по расписанию</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card2')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта полного дня (суша)', 41350, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 3 -->
            <div class="card-item card-cyan" id="card3" data-time="day" data-type="gym group">
                <div class="card-name">Дневная карта (суша)</div>
                <div class="card-price">31 013 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в дневное время</li>
                        <li>тренажерный зал, групповые программы</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card3')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Дневная карта (суша)', 31013, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 4 -->
            <div class="card-item card-blue" id="card4" data-time="weekend" data-type="gym group">
                <div class="card-name">Карта выходного дня (суша)</div>
                <div class="card-price">22 500 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в выходные дни</li>
                        <li>тренажерный зал, групповые программы</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card4')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта выходного дня (суша)', 22500, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 5 -->
            <div class="card-item card-green" id="card5" data-time="all" data-type="gym group pool">
                <div class="card-name">Карта полного дня (суша+бассейн)</div>
                <div class="card-price">53 635 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                    <span class="feature">БАССЕЙН</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует всё время работы клуба</li>
                        <li>тренажерный зал, групповые программы, бассейн</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card5')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта полного дня (суша+бассейн)', 53635, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 6 -->
            <div class="card-item card-cyan" id="card6" data-time="day" data-type="gym group pool">
                <div class="card-name">Дневная карта (суша+бассейн)</div>
                <div class="card-price">40 404 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                    <span class="feature">БАССЕЙН</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в дневное время</li>
                        <li>тренажерный зал, групповые программы, бассейн</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card6')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Дневная карта (суша+бассейн)', 40404, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 7 -->
            <div class="card-item card-cyan" id="card7" data-time="morning" data-type="gym group">
                <div class="card-name">Карта утро (суша)</div>
                <div class="card-price">20 200 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в утреннее время</li>
                        <li>тренажерный зал, групповые программы</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card7')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта утро (суша)', 20200, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 8 -->
            <div class="card-item card-blue" id="card8" data-time="morning" data-type="gym group pool">
                <div class="card-name">Карта утро (суша+бассейн)</div>
                <div class="card-price">26 100 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                    <span class="feature">БАССЕЙН</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в утреннее время</li>
                        <li>тренажерный зал, групповые программы, бассейн</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card8')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта утро (суша+бассейн)', 26100, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 9 -->
            <div class="card-item card-green" id="card9" data-time="evening" data-type="gym group">
                <div class="card-name">Карта вечер (суша)</div>
                <div class="card-price">28 000 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в вечернее время</li>
                        <li>тренажерный зал, групповые программы</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card9')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта вечер (суша)', 28000, 9)">КУПИТЬ КАРТУ</button>
            </div>
            
            <!-- Карта 10 -->
            <div class="card-item card-cyan" id="card10" data-time="weekend" data-type="gym group pool">
                <div class="card-name">Карта выходного дня (суша+бассейн)</div>
                <div class="card-price">35 000 ₽</div>
                <div class="card-features">
                    <span class="feature">ФИТНЕС</span>
                    <span class="feature">БАССЕЙН</span>
                </div>
                <div class="card-details">
                    <ul>
                        <li>действует в выходные дни</li>
                        <li>тренажерный зал, групповые программы, бассейн</li>
                    </ul>
                </div>
                <div class="card-bottom">
                    <span class="duration-text">9 месяцев</span>
                    <button class="btn-card-detail" onclick="toggleCard('card10')">подробнее</button>
                </div>
                <button class="btn-buy" onclick="buyCard('Карта выходного дня (суша+бассейн)', 35000, 9)">КУПИТЬ КАРТУ</button>
            </div>
        </div>
    </section>

    <!-- Расписание -->
    <section class="schedule-section">
        <div class="schedule-header">
            <h2>Расписание</h2>
            
            <div class="schedule-filters">
                <button class="schedule-filter-btn active" data-filter="all">все занятия</button>
                <button class="schedule-filter-btn" data-filter="strength">силовые уроки</button>
                <button class="schedule-filter-btn" data-filter="soft">мягкий фитнес</button>
                <button class="schedule-filter-btn" data-filter="pool">бассейн</button>
                <button class="schedule-filter-btn" data-filter="dance">танцевальные уроки</button>
                <button class="schedule-filter-btn" data-filter="mini">мини группы</button>
            </div>
        </div>
        
        <div class="schedule-grid" id="scheduleGrid">
            <div class="schedule-header-cell">Время</div>
            <div class="schedule-header-cell">Понедельник</div>
            <div class="schedule-header-cell">Вторник</div>
            <div class="schedule-header-cell">Среда</div>
            <div class="schedule-header-cell">Четверг</div>
            <div class="schedule-header-cell">Пятница</div>
            <div class="schedule-header-cell">Суббота</div>
            
            <!-- 7:00 -->
            <div class="time-cell">7:00</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Водное поло" data-desc="Урок для умеющих плавать. Для активных и азартных." data-start="07:10" data-end="07:55" data-duration="45мин" data-category="pool">Водное поло *</div>
            <div class="schedule-cell"></div>
            
            <!-- 8:00 -->
            <div class="time-cell">8:00</div>
            <div class="schedule-cell filled blue tall" data-name="Плавание. Профи" data-desc="Интенсивное занятие для продвинутых пловцов." data-start="08:00" data-end="09:00" data-duration="60мин" data-category="pool mini">Плавание. Профи *<br>$ Cross Fit (минигруппа) *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Cross Fit (минигруппа)" data-desc="Функциональная тренировка в малой группе." data-start="08:00" data-end="09:00" data-duration="60мин" data-category="strength mini">$ Cross Fit (минигруппа) *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green tall" data-name="Cross Fit + Плавание" data-desc="Комбинированная тренировка." data-start="08:00" data-end="09:00" data-duration="60мин" data-category="strength pool mini">$ Cross Fit (минигруппа) *<br>Плавание. Профи *</div>
            <div class="schedule-cell"></div>
            
            <!-- 8:30 -->
            <div class="time-cell">8:30</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green tall" data-name="МФР + Йогатерапия" data-desc="Миофасциальный релиз и терапевтическая йога." data-start="08:30" data-end="09:30" data-duration="60мин" data-category="soft">МФР*<br>$ Йогатерапия</div>
            <div class="schedule-cell filled cyan" data-name="Мобилити" data-desc="Тренировка на подвижность суставов." data-start="08:30" data-end="09:30" data-duration="60мин" data-category="soft">Мобилити *</div>
            <div class="schedule-cell filled blue" data-name="Йога 80" data-desc="Йога для всех уровней подготовки." data-start="08:30" data-end="09:30" data-duration="60мин" data-category="soft">Йога 80 *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            
            <!-- 9:00 -->
            <div class="time-cell">9:00</div>
            <div class="schedule-cell filled blue" data-name="Формула осанки" data-desc="Упражнения для улучшения осанки." data-start="09:00" data-end="10:00" data-duration="60мин" data-category="soft">Формула осанки *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            
            <!-- 9:30 -->
            <div class="time-cell">9:30</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue" data-name="Йога 80" data-desc="Йога для всех уровней подготовки." data-start="09:30" data-end="10:30" data-duration="60мин" data-category="soft">Йога 80 *</div>
            
            <!-- 10:00 -->
            <div class="time-cell">10:00</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Плавание" data-desc="Свободное плавание." data-start="10:00" data-end="11:00" data-duration="60мин" data-category="pool">Плавание *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue" data-name="Интервальный ФТ" data-desc="Интервальная функциональная тренировка." data-start="10:00" data-end="11:00" data-duration="60мин" data-category="strength">Интервальный ФТ*</div>
            <div class="schedule-cell filled green" data-name="Сайкл (минигруппа)" data-desc="Велотренировка в малой группе." data-start="10:00" data-end="11:00" data-duration="60мин" data-category="strength mini">$ Сайкл (минигруппа)</div>
            <div class="schedule-cell filled cyan tall" data-name="Баскетбол + Плавание" data-desc="Комбинированное занятие." data-start="10:00" data-end="11:00" data-duration="60мин" data-category="strength pool">Баскетбол № 305 (12-14)<br>Плавание. Ласты *<br>Памп *</div>
            
            <!-- 11:00 -->
            <div class="time-cell">11:00</div>
            <div class="schedule-cell filled blue" data-name="Интервальный ФТ" data-desc="Интервальная функциональная тренировка." data-start="11:00" data-end="12:00" data-duration="60мин" data-category="strength">Интервальный ФТ*</div>
            <div class="schedule-cell filled green" data-name="Пилатес" data-desc="Тренировка для укрепления мышц кора." data-start="11:00" data-end="12:00" data-duration="60мин" data-category="soft">Пилатес*</div>
            <div class="schedule-cell filled cyan" data-name="Степ ФТ" data-desc="Степ-аэробика с функциональными элементами." data-start="11:00" data-end="12:00" data-duration="60мин" data-category="strength">Степ ФТ *</div>
            <div class="schedule-cell filled blue" data-name="Сайкл" data-desc="Велотренировка." data-start="11:00" data-end="12:00" data-duration="60мин" data-category="strength">Сайкл *</div>
            <div class="schedule-cell filled green tall" data-name="ФТ + TRX" data-desc="Функциональная тренировка с петлями TRX." data-start="11:00" data-end="12:00" data-duration="60мин" data-category="strength mini">$ ФТ (минигруппа)*<br>TRX *</div>
            <div class="schedule-cell filled cyan" data-name="МФР" data-desc="Миофасциальный релиз." data-start="11:00" data-end="12:00" data-duration="60мин" data-category="soft">МФР*</div>
            
            <!-- 11:30 -->
            <div class="time-cell">11:30</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Баскетбол" data-desc="Командная игра в баскетбол." data-start="11:30" data-end="12:30" data-duration="60мин" data-category="strength">Баскетбол*</div>
            
            <!-- 12:00 -->
            <div class="time-cell">12:00</div>
            <div class="schedule-cell filled blue tall" data-name="TRX + Hot Iron" data-desc="Силовая тренировка с петлями и штангой." data-start="12:00" data-end="13:00" data-duration="60мин" data-category="strength">TRX *<br>Hot Iron 1*</div>
            <div class="schedule-cell filled green tall" data-name="Интервальный ФТ + Латина + Аква" data-desc="Комбинированное занятие." data-start="12:00" data-end="13:00" data-duration="60мин" data-category="strength dance pool">Интервальный ФТ*<br>Латина *<br>Аква *</div>
            <div class="schedule-cell filled cyan tall" data-name="Большой теннис + Hot Iron" data-desc="Теннис и силовая тренировка." data-start="12:00" data-end="13:00" data-duration="60мин" data-category="strength">Большой теннис *<br>Hot Iron 2*</div>
            <div class="schedule-cell filled blue" data-name="Фитбол" data-desc="Тренировка с мячом." data-start="12:00" data-end="13:00" data-duration="60мин" data-category="soft">Фитбол *</div>
            <div class="schedule-cell filled green tall" data-name="Интервальный ФТ + Растяжка + Аква" data-desc="Комбинированное занятие." data-start="12:00" data-end="13:00" data-duration="60мин" data-category="strength soft pool mini">Интервальный ФТ*<br>Растяжка *<br>$ Аква (минигруппа) *</div>
            <div class="schedule-cell filled cyan" data-name="Пилатес" data-desc="Тренировка для укрепления мышц кора." data-start="12:00" data-end="13:00" data-duration="60мин" data-category="soft">Пилатес*</div>
            
            <!-- 12:15 -->
            <div class="time-cell">12:15</div>
            <div class="schedule-cell filled blue" data-name="Водная гимнастика (минигруппа)" data-desc="Гимнастика в воде в малой группе." data-start="12:15" data-end="13:15" data-duration="60мин" data-category="pool mini">$ Водная гимнастика (минигруппа)</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            
            <!-- 12:30 -->
            <div class="time-cell">12:30</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Волейбол" data-desc="Командная игра в волейбол." data-start="12:30" data-end="13:30" data-duration="60мин" data-category="strength">Волейбол*</div>
            <div class="schedule-cell"></div>
            
            <!-- 13:00 -->
            <div class="time-cell">13:00</div>
            <div class="schedule-cell filled blue" data-name="Воздушный танец. Профи" data-desc="Продвинутый уровень воздушной акробатики." data-start="13:00" data-end="14:00" data-duration="60мин" data-category="dance">Воздушный танец. Профи *</div>
            <div class="schedule-cell filled green" data-name="Памп" data-desc="Силовая тренировка со штангой." data-start="13:00" data-end="14:00" data-duration="60мин" data-category="strength">Памп *</div>
            <div class="schedule-cell filled cyan tall" data-name="Водная гимнастика + Растяжка" data-desc="Комбинированное занятие." data-start="13:00" data-end="14:00" data-duration="60мин" data-category="pool soft">Водная гимнастика *<br>Растяжка *</div>
            <div class="schedule-cell filled blue" data-name="Воздушный танец" data-desc="Танцы на воздушных полотнах." data-start="13:00" data-end="14:00" data-duration="60мин" data-category="dance">Воздушный танец *</div>
            <div class="schedule-cell filled green" data-name="Силовой верх" data-desc="Тренировка для мышц верхней части тела." data-start="13:00" data-end="14:00" data-duration="60мин" data-category="strength">Силовой верх *</div>
            <div class="schedule-cell filled blue" data-name="Хай Хилс + Пресс и гибкость" data-desc="Тренировка на каблуках и растяжка." data-start="13:00" data-end="14:00" data-duration="60мин" data-category="dance soft">Хай Хилс *<br>Пресс и гибкость *</div>
            
            <!-- 14:00 -->
            <div class="time-cell">14:00</div>
            <div class="schedule-cell filled blue" data-name="Йога" data-desc="Классическая йога." data-start="14:00" data-end="15:00" data-duration="60мин" data-category="soft">Йога *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled green" data-name="Пилатес" data-desc="Тренировка для укрепления мышц кора." data-start="14:00" data-end="15:00" data-duration="60мин" data-category="soft">Пилатес*</div>
            <div class="schedule-cell"></div>
            
            <!-- 18:00 -->
            <div class="time-cell">18:00</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue" data-name="Настольный теннис" data-desc="Игра в настольный теннис." data-start="18:00" data-end="19:00" data-duration="60мин" data-category="strength">Настольный теннис*</div>
            <div class="schedule-cell filled green" data-name="Аква" data-desc="Аэробика в воде." data-start="18:00" data-end="19:00" data-duration="60мин" data-category="pool">Аква *</div>
            <div class="schedule-cell"></div>
            
            <!-- 18:30 -->
            <div class="time-cell">18:30</div>
            <div class="schedule-cell filled blue tall" data-name="Функционал + МФР" data-desc="Функциональная тренировка и миофасциальный релиз." data-start="18:30" data-end="19:30" data-duration="60мин" data-category="strength soft">Функционал *<br>МФР*</div>
            <div class="schedule-cell filled green tall" data-name="Йога 80 + Силовой низ" data-desc="Йога и тренировка для ног." data-start="18:30" data-end="19:30" data-duration="60мин" data-category="soft strength">Йога 80 *<br>Силовой низ *</div>
            <div class="schedule-cell filled cyan tall" data-name="Фитбол + Пилатес" data-desc="Тренировка с мячом и пилатес." data-start="18:30" data-end="19:30" data-duration="60мин" data-category="soft">Фитбол *<br>Пилатес*</div>
            <div class="schedule-cell filled blue tall" data-name="Step + Силовая Йога + Латина" data-desc="Степ-аэробика, йога и латина." data-start="18:30" data-end="19:30" data-duration="60мин" data-category="strength soft dance">Step*<br>$ Силовая Йога<br>Латина *</div>
            <div class="schedule-cell filled green tall" data-name="TRX + Стрип пластика" data-desc="Тренировка с петлями и танцевальная пластика." data-start="18:30" data-end="19:30" data-duration="60мин" data-category="strength dance">TRX *<br>Стрип пластика *</div>
            <div class="schedule-cell"></div>
            
            <!-- 19:00 -->
            <div class="time-cell">19:00</div>
            <div class="schedule-cell filled blue" data-name="Кикбоксинг" data-desc="Единоборство с элементами бокса и кикбоксинга." data-start="19:00" data-end="20:00" data-duration="60мин" data-category="strength">Кикбоксинг*</div>
            <div class="schedule-cell filled green" data-name="Танец на пилоне (минигруппа)" data-desc="Танцы на пилоне в малой группе." data-start="19:00" data-end="20:00" data-duration="60мин" data-category="dance mini">$ Танец на пилоне (минигруппа)*</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            
            <!-- 19:30 -->
            <div class="time-cell">19:30</div>
            <div class="schedule-cell filled blue" data-name="Растяжка" data-desc="Тренировка на гибкость." data-start="19:30" data-end="20:30" data-duration="60мин" data-category="soft">Растяжка *</div>
            <div class="schedule-cell filled green tall" data-name="Hot Iron 1" data-desc="Силовая тренировка со штангой." data-start="19:30" data-end="20:30" data-duration="60мин" data-category="strength">Hot Iron 1*</div>
            <div class="schedule-cell filled cyan tall" data-name="Сайкл + Воздушный танец + Растяжка + Cross Fit Леди" data-desc="Комбинированное занятие." data-start="19:30" data-end="20:30" data-duration="60мин" data-category="strength dance soft">Сайкл *<br>Воздушный танец *<br>Растяжка *<br>Cross Fit Леди *</div>
            <div class="schedule-cell filled blue tall" data-name="Hot Iron 2 + Пилатес" data-desc="Силовая тренировка и пилатес." data-start="19:30" data-end="20:30" data-duration="60мин" data-category="strength soft">Hot Iron 2*<br>Пилатес*</div>
            <div class="schedule-cell filled green tall" data-name="Танец на пилоне 30 + Мобилити" data-desc="Танцы и тренировка на подвижность." data-start="19:30" data-end="20:30" data-duration="60мин" data-category="dance soft">Танец на пилоне 30 *<br>Мобилити *</div>
            <div class="schedule-cell"></div>
            
            <!-- 20:00 -->
            <div class="time-cell">20:00</div>
            <div class="schedule-cell filled blue" data-name="Танец на пилоне (минигруппа)" data-desc="Танцы на пилоне в малой группе." data-start="20:00" data-end="21:00" data-duration="60мин" data-category="dance mini">$ Танец на пилоне (минигруппа)*</div>
            <div class="schedule-cell filled green" data-name="Йога Нидра" data-desc="Медитативная практика глубокого расслабления." data-start="20:00" data-end="21:00" data-duration="60мин" data-category="soft">Йога Нидра*</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue tall" data-name="Танец на пилоне + Бокс" data-desc="Танцы и единоборство." data-start="20:00" data-end="21:00" data-duration="60мин" data-category="dance strength mini">$ Танец на пилоне (минигруппа)*<br>Бокс *</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            
            <!-- 20:30 -->
            <div class="time-cell">20:30</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled cyan" data-name="Танец на пилоне (минигруппа)" data-desc="Танцы на пилоне в малой группе." data-start="20:30" data-end="21:30" data-duration="60мин" data-category="dance mini">$ Танец на пилоне (минигруппа)*</div>
            <div class="schedule-cell filled blue" data-name="Релакс" data-desc="Расслабляющая тренировка." data-start="20:30" data-end="21:30" data-duration="60мин" data-category="soft">Релакс **</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            
            <!-- 21:00 -->
            <div class="time-cell">21:00</div>
            <div class="schedule-cell filled blue tall" data-name="Волейбол + Плавание" data-desc="Командная игра и плавание." data-start="21:00" data-end="22:00" data-duration="60мин" data-category="strength pool">Волейбол*<br>Плавание *</div>
            <div class="schedule-cell filled green" data-name="Плавание (минигруппа)" data-desc="Плавание в малой группе." data-start="21:00" data-end="22:00" data-duration="60мин" data-category="pool mini">$ Плавание (минигруппа)*</div>
            <div class="schedule-cell filled cyan" data-name="Плавание. Ласты" data-desc="Плавание с ластами." data-start="21:00" data-end="22:00" data-duration="60мин" data-category="pool">Плавание. Ласты *</div>
            <div class="schedule-cell filled blue" data-name="Плавание (минигруппа)" data-desc="Плавание в малой группе." data-start="21:00" data-end="22:00" data-duration="60мин" data-category="pool mini">$ Плавание (минигруппа)*</div>
            <div class="schedule-cell filled green" data-name="Плавание" data-desc="Свободное плавание." data-start="21:00" data-end="22:00" data-duration="60мин" data-category="pool">Плавание *</div>
            <div class="schedule-cell"></div>
            
            <!-- 21:15 -->
            <div class="time-cell">21:15</div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell"></div>
            <div class="schedule-cell filled blue" data-name="Растяжка" data-desc="Тренировка на гибкость." data-start="21:15" data-end="22:15" data-duration="60мин" data-category="soft">Растяжка *</div>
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

    <!-- Модальное окно покупки карты -->
    <div id="buyModal" class="buy-modal">
        <div class="buy-modal-content">
            <button class="schedule-modal-close" onclick="closeBuyModal()">×</button>
            <h2>🛒 Подтверждение покупки</h2>
            <p style="margin-bottom: 1rem;">Вы собираетесь купить:</p>
            <div class="buy-card-info">
                <div class="buy-card-name" id="buyCardName"></div>
                <div class="buy-card-duration" id="buyCardDuration"></div>
                <div class="buy-card-price" id="buyCardPrice"></div>
            </div>
            <div class="buy-warning" id="buyWarning"></div>
            <div class="buy-buttons">
                <button class="btn-cancel" onclick="closeBuyModal()">Отмена</button>
                <button class="btn-confirm" id="confirmBuyBtn" onclick="confirmPurchase()">Подтвердить</button>
            </div>
        </div>
    </div>

    <!-- Карта этажей -->
    <section class="map-section">
        <h2>Карта</h2>
        <div class="map-container">
            <div class="map-floor-selector">
                <button class="map-floor-btn active" onclick="showFloor(1)">Этаж: 1</button>
                <button class="map-floor-btn" onclick="showFloor(2)">2</button>
            </div>
            <img id="floorMap" src="image/floor1.png" alt="Карта этажа" class="map-image" onerror="this.src='https://via.placeholder.com/900x600/89CAC7/333?text=Карта+этажа+1'">
        </div>
    </section>

    <!-- Подвал -->
    <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <h1>Lili</h1>
                <p>+799999999</p>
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
        // ===== СЛАЙДЕР =====
        let currentSlide = 1;
        const totalSlides = 2;
        
        const slideImages = [
            'image/photo1.png',
            'image/photo2.png'
        ];
        
        function nextSlide() {
            currentSlide = currentSlide === totalSlides ? 1 : currentSlide + 1;
            updateSlide();
        }
        
        function prevSlide() {
            currentSlide = currentSlide === 1 ? totalSlides : currentSlide - 1;
            updateSlide();
        }
        
        function updateSlide() {
            const heroRight = document.getElementById('heroRight');
            const slide1Content = document.getElementById('slide1Content');
            const slide2Content = document.getElementById('slide2Content');
            const slideImage = document.getElementById('slideImage');
            
            if (currentSlide === 1) {
                heroRight.classList.remove('active-slide-2');
                slide1Content.style.display = 'block';
                slide2Content.style.display = 'none';
                slideImage.src = slideImages[0];
            } else {
                heroRight.classList.add('active-slide-2');
                slide1Content.style.display = 'none';
                slide2Content.style.display = 'block';
                slideImage.src = slideImages[1];
            }
            
            hideDetail(1);
            hideDetail(2);
        }
        
        function showDetail(slideNum) {
            const detail = document.getElementById('detail' + slideNum);
            if (slideNum === 1) {
                document.getElementById('slide1Content').querySelector('.hero-buttons').style.display = 'none';
            } else {
                document.getElementById('slide2Content').querySelector('.hero-buttons').style.display = 'none';
            }
            detail.style.display = 'block';
        }
        
        function hideDetail(slideNum) {
            const detail = document.getElementById('detail' + slideNum);
            if (slideNum === 1) {
                document.getElementById('slide1Content').querySelector('.hero-buttons').style.display = 'flex';
            } else {
                document.getElementById('slide2Content').querySelector('.hero-buttons').style.display = 'flex';
            }
            detail.style.display = 'none';
        }
        
        // ===== РАСКРЫТИЕ КАРТОЧЕК =====
        function toggleCard(cardId) {
            const card = document.getElementById(cardId);
            const btn = card.querySelector('.btn-card-detail');
            
            if (card.classList.contains('expanded')) {
                card.classList.remove('expanded');
                btn.textContent = 'подробнее';
            } else {
                document.querySelectorAll('.card-item.expanded').forEach(c => {
                    c.classList.remove('expanded');
                    c.querySelector('.btn-card-detail').textContent = 'подробнее';
                });
                
                card.classList.add('expanded');
                btn.textContent = 'СВЕРНУТЬ';
            }
        }
        
        // ===== ФИЛЬТРЫ КЛУБНЫХ КАРТ =====
        let activeTimeFilter = 'all';
        let activeTypeFilter = 'all';
        
        document.querySelectorAll('.filter-btn[data-filter="time"]').forEach(btn => {
            btn.addEventListener('click', function() {
                // Убираем active у всех кнопок времени
                document.querySelectorAll('.filter-btn[data-filter="time"]').forEach(b => b.classList.remove('active'));
                // Добавляем active нажатой кнопке
                this.classList.add('active');
                // Обновляем фильтр
                activeTimeFilter = this.dataset.value;
                applyCardFilters();
            });
        });
        
        document.querySelectorAll('.filter-btn[data-filter="type"]').forEach(btn => {
            btn.addEventListener('click', function() {
                // Убираем active у всех кнопок типа
                document.querySelectorAll('.filter-btn[data-filter="type"]').forEach(b => b.classList.remove('active'));
                // Добавляем active нажатой кнопке
                this.classList.add('active');
                // Обновляем фильтр
                activeTypeFilter = this.dataset.value;
                applyCardFilters();
            });
        });
        
        function applyCardFilters() {
            const cards = document.querySelectorAll('.card-item');
            
            cards.forEach(card => {
                const cardTime = card.dataset.time;
                const cardType = card.dataset.type;
                
                let showTime = (activeTimeFilter === 'all') || (cardTime === activeTimeFilter);
                let showType = (activeTypeFilter === 'all') || (cardType.includes(activeTypeFilter));
                
                if (showTime && showType) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        // ===== ФИЛЬТРЫ РАСПИСАНИЯ =====
        document.querySelectorAll('.schedule-filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Убираем active у всех кнопок
                document.querySelectorAll('.schedule-filter-btn').forEach(b => b.classList.remove('active'));
                // Добавляем active нажатой кнопке
                this.classList.add('active');
                // Применяем фильтр
                const filter = this.dataset.filter;
                applyScheduleFilter(filter);
            });
        });
        
        function applyScheduleFilter(filter) {
            const cells = document.querySelectorAll('.schedule-cell.filled');
            
            cells.forEach(cell => {
                const categories = cell.dataset.category || '';
                
                if (filter === 'all' || categories.includes(filter)) {
                    cell.style.display = 'flex';
                } else {
                    cell.style.display = 'none';
                }
            });
        }
        
        // ===== МОДАЛЬНОЕ ОКНО РАСПИСАНИЯ =====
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
        
        // ===== ПОКУПКА КАРТЫ =====
        let pendingPurchase = null;
        const isAuthorized = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
        const isTrainer = <?= (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], array('teacher', 'admin'))) ? 'true' : 'false' ?>;

        function buyCard(name, price, duration) {
            // Проверка авторизации
            if (!isAuthorized) {
                if (confirm('Для покупки необходимо войти в аккаунт. Перейти на страницу входа?')) {
                    window.location.href = 'login.php';
                }
                return;
            }

            // Проверка роли
            if (isTrainer) {
                alert('Тренеры и администраторы не могут покупать карты');
                return;
            }

            pendingPurchase = { name: name, price: price, duration: duration };
            
            document.getElementById('buyCardName').textContent = name;
            document.getElementById('buyCardDuration').textContent = 'Срок действия: ' + duration + ' мес.';
            document.getElementById('buyCardPrice').textContent = price.toLocaleString('ru-RU') + ' ₽';
            document.getElementById('buyWarning').style.display = 'none';
            document.getElementById('confirmBuyBtn').disabled = false;
            document.getElementById('confirmBuyBtn').textContent = 'Подтвердить';
            
            document.getElementById('buyModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeBuyModal() {
            document.getElementById('buyModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            pendingPurchase = null;
        }

        function confirmPurchase() {
            if (!pendingPurchase) return;

            const btn = document.getElementById('confirmBuyBtn');
            btn.disabled = true;
            btn.textContent = 'Покупка...';

            const formData = new FormData();
            formData.append('card_name', pendingPurchase.name);
            formData.append('card_price', pendingPurchase.price);
            formData.append('duration', pendingPurchase.duration);

            fetch('buy_card.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    closeBuyModal();
                    window.location.href = 'account.php';
                } else {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        document.getElementById('buyWarning').textContent = '⚠️ ' + data.error;
                        document.getElementById('buyWarning').style.display = 'block';
                        btn.disabled = false;
                        btn.textContent = 'Подтвердить';
                    }
                }
            })
            .catch(error => {
                document.getElementById('buyWarning').textContent = '⚠️ Ошибка соединения. Попробуйте ещё раз.';
                document.getElementById('buyWarning').style.display = 'block';
                btn.disabled = false;
                btn.textContent = 'Подтвердить';
            });
        }

        // ===== КАРТА ЭТАЖЕЙ =====
        function showFloor(floor) {
            const mapImage = document.getElementById('floorMap');
            const buttons = document.querySelectorAll('.map-floor-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            buttons[floor - 1].classList.add('active');
            
            mapImage.src = `image/floor${floor}.png`;
            mapImage.onerror = function() {
                this.src = `https://via.placeholder.com/900x600/89CAC7/333?text=Карта+этажа+${floor}`;
            };
        }

        // ===== ЗАКРЫТИЕ МОДАЛОК ПО КЛИКУ ВНЕ =====
        window.addEventListener('click', function(event) {
            const scheduleModal = document.getElementById('scheduleModal');
            const buyModal = document.getElementById('buyModal');
            
            if (event.target === scheduleModal) {
                closeScheduleModal();
            }
            if (event.target === buyModal) {
                closeBuyModal();
            }
        });
    </script>

</body>
</html>