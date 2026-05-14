<?php
include 'auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? 'client';

    if ($username === '' || $email === '' || $password === '' || $password_confirm === '') {
        $error = 'Palun täitke kõik väljad.';
    } elseif (strlen($password) < 6) {
        $error = 'Parool peab olema vähemalt 6 tähemärki pikk.';
    } elseif ($password !== $password_confirm) {
        $error = 'Paroolid ei ole samad.';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            $success = 'Konto edukalt loodud! <a href="login.php" style="color: #ffb347;">Logi nüüd sisse</a>';
        } catch (Exception $e) {
            $error = 'Kasutajanimi või e-posti aadress on juba kasutusel.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC - Registreerimine</title>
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

        .form-group input,
        .form-group select {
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

        .form-group input:focus,
        .form-group select:focus {
            border-color: rgba(255, 69, 0, 0.45);
        }

        .form-group select {
            cursor: pointer;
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

        .success {
            background: rgba(76, 175, 80, 0.15);
            border: 1px solid rgba(76, 175, 80, 0.4);
            color: #99ff99;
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
            <h2>Registreerimine</h2>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Kasutajanimi</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">E-posti aadress</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Parool</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Kinnitage parool</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>

                <div class="form-group">
                    <label for="role">Kasutaja tüüp</label>
                    <select id="role" name="role">
                        <option value="client">Klient</option>
                        <option value="manager">Juhataja</option>
                    </select>
                </div>

                <div class="login-buttons">
                    <button type="submit" class="login-btn">Registreeru</button>
                </div>
            </form>

            <div class="auth-link">
                Juba on konto? <a href="login.php">Logi sisse</a>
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
