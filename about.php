<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss KFC - Meist</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1>Boss KFC</h1>
            <p>Suurepärane KFC kogemus Eestis.</p>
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
        <section class="hero">
            <div class="hero-content">
                <h2>Boss KFC – Meie Lugu</h2>
                <p>Aastaid kestev traditsioon maitsete maailmas. Boss KFC toob Eestisse parima KFC kogemuse.</p>
            </div>
            <img src="https://via.placeholder.com/400x320/1a1a2e/ff4500?text=Boss+KFC+Story" alt="Boss KFC" class="hero-image">
        </section>

        <section class="section">
            <h2>Kes me oleme?</h2>
            <div class="info-grid">
                <div class="info-card">
                    <h3>Meie Missioon</h3>
                    <p>Boss KFC on pühendatud kõrgekvaliteetse, maitsva ja soodsa KFC toidu pakkumisele Eesti perekondadele ja sõpradele. Me usume, et igaüks väärib paremat toitu.</p>
                </div>
                <div class="info-card">
                    <h3>Meie Visioon</h3>
                    <p>Olla Eesti juhtiv KFC restoran, mis on kuulus oma suurepärase teenuse, värske toidu ja sõbraliku õhkkonna poolest. Iga külastus on mälestus.</p>
                </div>
                <div class="info-card">
                    <h3>Meie Väärtused</h3>
                    <p>Kvaliteet, aus tegelikkus ja kohalik armastus. Me teeme kogu tööd südamega, kasutades parimaid koostisosi ja tehnikaid.</p>
                </div>
            </div>
        </section>

        <section class="section about-card">
            <h2>Miks valida Boss KFC?</h2>
            <ul>
                <li><strong>Värske Toit:</strong> Iga toiduaine on valitud hoolikalt, et garanteerida parim maitse.</li>
                <li><strong>Kiiritatud Teenindus:</strong> Kiire ja sõbralik personal, kes soovib teha teie kogemust suurepäraseks.</li>
                <li><strong>Kohalikud Restoranid:</strong> Kolm paikust Tallinnas, Tartus ja Pärnus, mis on mugavalt ligipääsetavad.</li>
                <li><strong>Paremuselt Tunnustatud:</strong> Meie menüü on regulaarselt täiendatud sesoonsete spetsiaalidega.</li>
                <li><strong>Perekonnasõbralik Keskkond:</strong> Iga vanusegrupi jaoks sobiv priiskus.</li>
                <li><strong>Suvalist Tellimine:</strong> Veebis tellimine, kohaletoimetamine ja kiire teenindus saadaval.</li>
            </ul>
        </section>

        <section class="section">
            <h2>Meie Ajalugu</h2>
            <p>Boss KFC alustas oma teekonda 2015. aastal väikesemal kohtumisel Tallinnas. Tänu meie külastajate armastusele ja usaldusse oleme kasvanud kolmeks harulduseks restoraniks üle Eesti. Iga päev töötatakse selleks, et teha parima maitsega KFC toit.</p>
            <p>Meie tiim koosneb professionaalsetest kokadest ja teenindajatest, kes on pühendatud teie rahulolule. Me kuuljame teid ja pidevalt parandame oma teenusvõimalusi.</p>
        </section>

        <section class="section">
            <h2>Meie Tiim</h2>
            <div class="team-grid">
                <div class="team-member">
                    <h3>Aleksei Gelfarb</h3>
                    <p class="role">Juhataja</p>
                    <p>Aleksei on juhtinud Boss KFC-d alates selle asutamisest. Tema kirg toidu vastu ja kohalike kommuuniteedega sidemed on meie edu alus.</p>
                </div>
                <div class="team-member">
                    <h3>Aleksei Gelfarb</h3>
                    <p class="role">Peavale</p>
                    <p>Aleksei on KFC-küpsetamise meister 12 aasta kogemusega. Tema innovaatilised retseptid teevad meie menüüst unikaalse.</p>
                </div>
                <div class="team-member">
                    <h3>Aleksei Gelfarb</h3>
                    <p class="role">Operasioonide Juht</p>
                    <p>Aleksei tagab, et kõik kolm restorani töötavad sujuvalt ja meie teenindus on alati tipptasemel.</p>
                </div>
            </div>
        </section>

        <section class="section about-card">
            <h2>Jätkusuutlikkus</h2>
            <p>Boss KFC on pühendatud vastutustundlikule äritoimele. Me kasutame jätkusuutlikke pakendeid, omandame kohalikult võimalusel ja toetame kohalikke farmereid. Iga ostus aitab luua paremat tulevikku Eestis.</p>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Boss KFC &copy; <?= date('Y') ?>. Kõik õigused reserveeritud.</p>
        </div>
    </footer>
</body>
</html>

