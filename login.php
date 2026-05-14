<?php
include 'auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Palun sisestage kasutajanimi ja parool.';
    } else {
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: index.php');
            exit;
        }

        $error = 'Vale kasutajanimi või parool.';
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC - Sisselogimine</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .login-container {
            max-width: 420px;
            margin: 60px auto;
            padding: 40px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.22);
        }

        .login-container h2 {
            margin: 0 0 30px;
            text-align: center;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #d4d9e8;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text);
            border-radius: 12px;
            outline: none;
            font-size: 1rem;
            transition: border-color 0.2s ease;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: rgba(255, 69, 0, 0.45);
        }

        .login-buttons {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .login-buttons button {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .login-btn {
            background: linear-gradient(135deg, #ffb347, #ff4500);
            color: #111;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 36px rgba(255, 69, 0, 0.24);
        }

        .error {
            background: rgba(255, 69, 0, 0.15);
            border: 1px solid rgba(255, 69, 0, 0.4);
            color: #ff9999;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 0.95rem;
        }

        .auth-link,
        .back-link {
            text-align: center;
            margin-top: 18px;
            color: #d4d9e8;
        }

        .auth-link a,
        .back-link a {
            color: #ffb347;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link a:hover,
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><a class="brand-link" href="index.php" aria-label="Boss KFC avaleht">Boss KFC</a></h1>
            <nav>
                <a href="index.php">Avaleht</a>
                <a href="locations.php">Asukohad</a>
                <a href="menu.php">Menüü</a>
                <a href="about.php">Meist</a>
                <a href="contact.php">Kontakt</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="login-container">
            <h2>Sisselogimine</h2>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Kasutajanimi</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Parool</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="login-buttons">
                    <button type="submit" class="login-btn">Logi sisse</button>
                </div>
            </form>

            <div class="auth-link">
                Pole veel kontot? <a href="registreeru.php">Registreeru</a>
            </div>

            <div class="back-link">
                <a href="index.php">Tagasi avalehele</a>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Boss KFC &copy; <?= date('Y') ?>. Kõik õigused reserveeritud.</p>
        </div>
    </footer>
</body>
</html>
