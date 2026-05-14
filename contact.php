<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC - Kontakt</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><a class="brand-link" href="index.php" aria-label="Boss KFC avaleht">Boss KFC</a></h1>
            <p>Võta meiega ühendust.</p>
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
            <h2>Kontakt</h2>
            <p>Kirjuta meile või tule külla mõnda Boss KFC restorani.</p>
        </section>

        <section class="section about-card">
            <h2>Kontaktandmed</h2>
            <p>Kui soovid rohkem infot või abi, kasuta allolevaid kontakte.</p>
            <ul>
                <li>E-post: info@bosskfc.ee</li>
                <li>Telefon: +372 5555 0000</li>
                <li>Aadress: Viru 10, Tallinn</li>
            </ul>
            <h2>Avaeg</h2>
            <p>Meie restorani tööaeg on tavaliselt 10:00–22:00.</p>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Boss KFC &copy; <?= date('Y') ?>. Kõik õigused reserveeritud.</p>
        </div>
    </footer>
</body>
</html>
