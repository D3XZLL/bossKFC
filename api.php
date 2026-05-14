<?php
header('Content-Type: application/json; charset=utf-8');
$dbFile = __DIR__ . '/data/kfc.sqlite';
$needInit = !file_exists($dbFile);
$db = new PDO('sqlite:' . $dbFile);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($needInit) {
    $db->exec("CREATE TABLE locations (
        id INTEGER PRIMARY KEY,
        name TEXT,
        address TEXT,
        hours TEXT,
        rating REAL
    )");

    $db->exec("CREATE TABLE menu (
        id INTEGER PRIMARY KEY,
        title TEXT,
        description TEXT,
        category TEXT,
        price REAL,
        rating REAL
    )");

    $locations = [
        ['Boss KFC Tallinna Keskus', 'Viru 10, Tallinn', '10:00–22:00', 4.5],
        ['Boss KFC Tartu', 'Rüütli 5, Tartu', '09:30–21:30', 4.3],
        ['Boss KFC Pärnu', 'Rüütli 15, Pärnu', '10:00–22:00', 4.4],
    ];

    $menu = [
        ['Klassikaline KFC kanaburger', 'Krõbedalt praetud kanaliha, sai, salat ja kaste.', 'Burgerid', 5.50, 4.6],
        ['KFC krõbeda kanatiivad', 'Särtsakad tiivad koos küüslaugukastmega.', 'Eelroad', 6.90, 4.7],
        ['KFC kartulikrõpsud', 'Soojad maitsestatud krõpsud.', 'Kõrvased', 2.50, 4.2],
        ['KFC BBQ kanaribi', 'Soe ja marinaadis kanarib', 'Põhiroog', 8.90, 4.5],
        ['KFC kolmekordne burger', 'Rasvaselt hea triple burger', 'Burgerid', 7.20, 4.3],
        ['KFC Caesari salat', 'Värske salat kana ja Caesar-kastmega.', 'Salatid', 5.80, 4.4],
        ['KFC magus jäätis', 'Vaniljejäätis šokolaadiga.', 'Magustoidud', 2.90, 4.1],
    ];

    $locationStmt = $db->prepare('INSERT INTO locations (name, address, hours, rating) VALUES (?, ?, ?, ?)');
    foreach ($locations as $location) {
        $locationStmt->execute($location);
    }

    $menuStmt = $db->prepare('INSERT INTO menu (title, description, category, price, rating) VALUES (?, ?, ?, ?, ?)');
    foreach ($menu as $item) {
        $menuStmt->execute($item);
    }
}

$action = $_GET['action'] ?? 'all';

function fetchAll(PDO $db, string $table, string $orderBy)
{
    return $db->query("SELECT * FROM {$table} ORDER BY {$orderBy}")->fetchAll(PDO::FETCH_ASSOC);
}

switch ($action) {
    case 'locations':
        echo json_encode(fetchAll($db, 'locations', 'id'), JSON_UNESCAPED_UNICODE);
        break;
    case 'menu':
        echo json_encode(fetchAll($db, 'menu', 'category, title'), JSON_UNESCAPED_UNICODE);
        break;
    case 'categories':
        echo json_encode($db->query('SELECT DISTINCT category FROM menu ORDER BY category')->fetchAll(PDO::FETCH_COLUMN), JSON_UNESCAPED_UNICODE);
        break;
    case 'all':
        echo json_encode([
            'locations' => fetchAll($db, 'locations', 'id'),
            'menu' => fetchAll($db, 'menu', 'category, title'),
            'categories' => $db->query('SELECT DISTINCT category FROM menu ORDER BY category')->fetchAll(PDO::FETCH_COLUMN),
        ], JSON_UNESCAPED_UNICODE);
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action. Use action=locations, menu, categories, or all.'], JSON_UNESCAPED_UNICODE);
}
