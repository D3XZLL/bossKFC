<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
    session_start();
    include 'auth.php';
    ?>

    <header class="site-header">
        <div class="container">
            <h1><a class="brand-link" href="index.php" aria-label="Boss KFC avaleht">Boss KFC</a></h1>
            <nav>
                <a href="index.php">Avaleht</a>
                <a href="locations.php">Asukohad</a>
                <a href="menu.php">Menüü</a>
                <a href="about.php">Info</a>
                <a href="contact.php">Kontakt</a>
                <?php if (isLoggedIn()): ?>
                    <span style="color: #ffb347; font-weight: 600;">Kasutaja: <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php">Logi välja</a>
                <?php else: ?>
                    <a href="login.php">Logi sisse</a>
                    <a href="registreeru.php">Registreeru</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="restaurant-showcase">
            <img src="images/kfec.jpg" alt="Boss KFC Restoran">
        </section>

        <section class="hero">
            <div class="hero-content">
                <h2>Tere tulemast Boss KFC-sse</h2>
                <p>Vaata restorani asukohti, sirvi menüüd, otsi tooteid ja filtreeri vastavalt oma maitsele.</p>
                <div class="hero-buttons">
                    <a href="locations.php" class="button">Vaata asukohti</a>
                    <a href="menu.php" class="button button-secondary">Sirvi menüüd</a>
                </div>
            </div>
        </section>

        <section id="locations" class="section card-list">
            <h2>Restorani asukohad</h2>
            <div id="locationsList" class="cards"></div>
        </section>

        <section id="menu" class="section">
            <h2>Menüü</h2>
            <div class="menu-controls">
                <div class="search-box">
                    <label for="searchInput">Otsi tooteid</label>
                    <input id="searchInput" type="search" placeholder="Otsi burgerit, salatit või magustoitu...">
                </div>
                <div class="filter-box">
                    <label for="categoryFilter">Filtreeri kategooria järgi</label>
                    <select id="categoryFilter">
                        <option value="">Kõik kategooriad</option>
                    </select>
                </div>
            </div>
            <p id="loadingStatus" class="loading-message">Laen andmeid...</p>
            <div id="menuList" class="cards"></div>
        </section>

        
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Boss KFC &copy; <?= date('Y') ?>. Kõik õigused reserveeritud.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
