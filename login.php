<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && md5($password) === $user['password']) {
        // Сохраняем все данные в сессию
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_balance'] = $user['balance'];
        
        // ВСЕГДА редирект на главную (по новой логике)
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Lili - клуб здоровья</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #FDF6E5;
            color: #2d2d2d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            z-index: 0;
        }

        body::before {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(137, 202, 199, 0.3) 0%, transparent 70%);
            top: -100px; right: -100px;
        }

        body::after {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(122, 253, 104, 0.2) 0%, transparent 70%);
            bottom: -80px; left: -80px;
        }

        .login-container {
            position: relative; z-index: 1;
            background: white;
            border-radius: 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
            width: 100%; max-width: 900px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            min-height: 550px;
        }

        .login-brand {
            background: linear-gradient(135deg, #89CAC7 0%, #7AFD68 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-brand::before {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -50px; right: -50px;
        }

        .login-brand::after {
            content: '';
            position: absolute;
            width: 150px; height: 150px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -30px; left: -30px;
        }

        .brand-logo { position: relative; z-index: 1; }

        .brand-logo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            font-style: italic;
            color: white;
            transform: rotate(-5deg);
            transform-origin: left top;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.1);
        }

        .brand-logo p {
            color: white;
            font-size: 1.1rem;
            font-weight: 500;
            margin-left: 0.5rem;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
        }

        .brand-text {
            position: relative;
            z-index: 1;
            color: white;
        }

        .brand-text h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .brand-text p {
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.95;
        }

        .login-form-section {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header { margin-bottom: 2rem; }

        .form-header h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .form-header p { color: #666; font-size: 0.95rem; }

        .error-message {
            background: #ffe5e5;
            color: #c0392b;
            padding: 0.9rem 1.2rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-left: 3px solid #c0392b;
        }

        .input-group { margin-bottom: 1.2rem; }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d2d2d;
            font-size: 0.9rem;
            font-family: 'Montserrat', sans-serif;
        }

        .input-field {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 2px solid #e5e5e5;
            border-radius: 16px;
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #fafafa;
        }

        .input-field:focus {
            outline: none;
            border-color: #89CAC7;
            background: white;
            box-shadow: 0 0 0 4px rgba(137, 202, 199, 0.15);
        }

        .input-field::placeholder { color: #aaa; }

        .btn-login {
            width: 100%;
            padding: 1rem;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
            margin-top: 0.5rem;
        }

        .btn-login:hover {
            background: #89CAC7;
            color: #1a1a1a;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(137, 202, 199, 0.3);
        }

        .btn-login:active { transform: translateY(0); }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-link a {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .back-link a:hover { color: #1a1a1a; }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            .login-brand { padding: 2rem; min-height: 250px; }
            .brand-logo h1 { font-size: 3rem; }
            .brand-text h2 { font-size: 1.4rem; }
            .login-form-section { padding: 2rem; }
            .form-header h2 { font-size: 1.6rem; }
        }

        @media (max-width: 480px) {
            .brand-logo h1 { font-size: 2.5rem; }
            .brand-text h2 { font-size: 1.2rem; }
            .login-form-section { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-brand">
        <div class="brand-logo">
            <h1>Lili</h1>
            <p>клуб здоровья</p>
        </div>
        
        <div class="brand-text">
            <h2>Добро пожаловать!</h2>
            <p>Войдите в личный кабинет, чтобы управлять абонементом, записываться на тренировки и следить за прогрессом.</p>
        </div>
    </div>

    <div class="login-form-section">
        <div class="form-header">
            <h2>Вход в аккаунт</h2>
            <p>Введите данные для входа в систему</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <span>⚠️</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label for="login">Логин</label>
                <input 
                    type="text" 
                    id="login" 
                    name="login" 
                    class="input-field" 
                    placeholder="Введите ваш логин" 
                    required 
                    autofocus
                >
            </div>
            
            <div class="input-group">
                <label for="password">Пароль</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="input-field" 
                    placeholder="Введите пароль" 
                    required
                >
            </div>
            
            <button type="submit" class="btn-login">Войти</button>
        </form>
        
        <div class="back-link">
            <a href="index.php">← Вернуться на главную</a>
        </div>
        <div class="back-link" style="margin-top: 0.8rem;">
            <a href="register.php" style="color: #89CAC7; font-weight: 600;">Нет аккаунта? Зарегистрироваться →</a>
        </div>
    </div>
</div>

</body>
</html>