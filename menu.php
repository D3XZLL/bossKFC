<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC - Menüü</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><a class="brand-link" href="index.php" aria-label="Boss KFC avaleht">Boss KFC</a></h1>
            <p>Sirvi kogu KFC menüüd.</p>
            <nav>
                <a href="index.php">Avaleht</a>
                <a href="locations.php">Asukohad</a>
                <a href="menu.php">Menüü</a>
                <a href="about.php">Info</a>
                <a href="contact.php">Kontakt</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div class="hero-content">
                <h2>Boss KFC menüü</h2>
                <p>Otsi tooteid, filtreeri kategooria järgi ja leia oma lemmik.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=500&q=80" alt="Burger" class="hero-image">
        </section>

        <section class="section">
            <h2>Otsi ja filtreeri</h2>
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
            <p id="loadingStatus" class="loading-message">Laen menüüd...</p>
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
