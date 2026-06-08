<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);
    $full_name = trim($_POST['full_name']);
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    
    if (empty($login) || empty($password) || empty($full_name)) {
        $error = 'Заполните все обязательные поля';
    } elseif (strlen($login) < 3) {
        $error = 'Логин должен содержать минимум 3 символа';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
            $stmt->execute(array($login));
            
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким логином уже существует';
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (login, password, full_name, email, phone, role) VALUES (?, ?, ?, ?, ?, 'user')");
                $result = $stmt->execute(array(
                    $login,
                    md5($password),
                    $full_name,
                    $email ? $email : null,
                    $phone ? $phone : null
                ));
                
                if ($result) {
                    $success = 'Регистрация прошла успешно! Теперь вы можете войти в систему.';
                } else {
                    $error = 'Ошибка при регистрации';
                }
            }
        } catch (PDOException $e) {
            $error = 'Ошибка БД: ' . $e->getMessage();
        }
    }
}

$full_name_val = isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '';
$login_val = isset($_POST['login']) ? htmlspecialchars($_POST['login']) : '';
$email_val = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
$phone_val = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Lili</title>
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
        }
        .register-container {
            background: white;
            border-radius: 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 950px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            overflow: hidden;
        }
        .register-brand {
            background: linear-gradient(135deg, #7AFD68 0%, #89CAC7 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
        }
        .brand-logo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            font-style: italic;
            transform: rotate(-5deg);
            margin-bottom: 0.5rem;
        }
        .brand-logo p { font-size: 1.1rem; font-weight: 500; margin-left: 0.5rem; }
        .brand-text h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .brand-text p { font-size: 1rem; line-height: 1.6; opacity: 0.95; }
        .register-form-section { padding: 2.5rem; }
        .form-header { margin-bottom: 1.5rem; }
        .form-header h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .form-header p { color: #666; font-size: 0.95rem; }
        .success-message {
            background: #e8f8e8;
            color: #2d7a2d;
            padding: 0.9rem 1.2rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            border-left: 3px solid #2d7a2d;
        }
        .error-message {
            background: #ffe5e5;
            color: #c0392b;
            padding: 0.9rem 1.2rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            border-left: 3px solid #c0392b;
        }
        .input-group { margin-bottom: 1rem; }
        .input-group label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 600;
            font-size: 0.85rem;
            font-family: 'Montserrat', sans-serif;
        }
        .input-group label .required { color: #c0392b; }
        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e5e5;
            border-radius: 14px;
            font-size: 0.95rem;
            background: #fafafa;
        }
        .input-field:focus {
            outline: none;
            border-color: #89CAC7;
            background: white;
        }
        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .btn-register {
            width: 100%;
            padding: 0.9rem;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            margin-top: 0.5rem;
        }
        .btn-register:hover {
            background: #7AFD68;
            color: #1a1a1a;
        }
        .back-link, .login-link {
            text-align: center;
            margin-top: 1rem;
        }
        .back-link a, .login-link a {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .login-link a { color: #89CAC7; font-weight: 600; }
        @media (max-width: 768px) {
            .register-container { grid-template-columns: 1fr; }
            .register-brand { padding: 2rem; }
            .input-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-brand">
        <div class="brand-logo">
            <h1>Lili</h1>
            <p>клуб здоровья</p>
        </div>
        <div class="brand-text">
            <h2>Присоединяйтесь к нам!</h2>
            <p>Создайте аккаунт, чтобы получить доступ ко всем возможностям клуба Lili.</p>
        </div>
    </div>

    <div class="register-form-section">
        <div class="form-header">
            <h2>Регистрация</h2>
            <p>Заполните форму для создания аккаунта</p>
        </div>

        <?php if ($success): ?>
            <div class="success-message">✓ <?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>ФИО <span class="required">*</span></label>
                <input type="text" name="full_name" class="input-field" placeholder="Иванов Иван Иванович" 
                       value="<?php echo $full_name_val; ?>" required>
            </div>

            <div class="input-group">
                <label>Логин <span class="required">*</span></label>
                <input type="text" name="login" class="input-field" placeholder="Мин. 3 символа" 
                       value="<?php echo $login_val; ?>" required minlength="3">
            </div>

            <div class="input-row">
                <div class="input-group">
                    <label>Пароль <span class="required">*</span></label>
                    <input type="password" name="password" class="input-field" placeholder="Мин. 6 символов" required minlength="6">
                </div>
                <div class="input-group">
                    <label>Подтвердите пароль <span class="required">*</span></label>
                    <input type="password" name="password_confirm" class="input-field" placeholder="Повторите пароль" required>
                </div>
            </div>

            <div class="input-row">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" class="input-field" placeholder="example@mail.ru"
                           value="<?php echo $email_val; ?>">
                </div>
                <div class="input-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" class="input-field" placeholder="+7 (999) 123-45-67"
                           value="<?php echo $phone_val; ?>">
                </div>
            </div>
            
            <button type="submit" class="btn-register">Зарегистрироваться</button>
        </form>

        <div class="back-link">
            <a href="index.php">← Вернуться на главную</a>
        </div>
        <div class="login-link">
            <a href="login.php">Уже есть аккаунт? Войти</a>
        </div>
    </div>
</div>

</body>
</html>