<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC - Asukohad</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><a class="brand-link" href="index.php" aria-label="Boss KFC avaleht">Boss KFC</a></h1>
            <p>Vaata meie restorani asukohti.</p>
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
                <h2>Boss KFC asukohad</h2>
                <p>Leia meie parimad KFC restoranid Tallinnas, Tartus ja Pärnus.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561018?auto=format&fit=crop&w=500&q=80" alt="Restoran" class="hero-image">
        </section>

        <section class="section card-list">
            <h2>Restorani asukohad</h2>
            <p id="loadingStatus" class="loading-message">Laen asukohti...</p>
            <div id="locationsList" class="cards"></div>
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
