<?php
session_start();
include 'autoryzacja.php';

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn) {
    die("Błąd połączenia z bazą danych");
}

$page = $_GET['page'] ?? 'produkty';

/* ===== LOGOWANIE KLIENTA ===== */
if (isset($_POST['login_klient'])) {
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $haslo = mysqli_real_escape_string($conn, $_POST['haslo']);

    $q = mysqli_query($conn,
        "SELECT ID_klient FROM klienci 
         WHERE login='$login' AND haslo='$haslo'"
    );

    if (mysqli_num_rows($q) == 1) {
        $row = mysqli_fetch_assoc($q);
        $_SESSION['klient_id'] = $row['ID_klient'];
    }
}

/* ===== LOGOWANIE PRACOWNIKA ===== */
if (isset($_POST['login_pracownik'])) {
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $haslo = mysqli_real_escape_string($conn, $_POST['haslo']);

    $q = mysqli_query($conn,
        "SELECT ID_pracownik FROM pracownicy 
         WHERE login='$login' AND haslo='$haslo'"
    );

    if (mysqli_num_rows($q) == 1) {
        $row = mysqli_fetch_assoc($q);
        $_SESSION['pracownik_id'] = $row['ID_pracownik'];
    }
}

/* ===== WYLOGOWANIE ===== */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: sklep.php");
    exit;
}

/* ===== DODAWANIE PRODUKTU ===== */
if (isset($_POST['dodaj_produkt']) && isset($_SESSION['pracownik_id'])) {
    $nazwa = mysqli_real_escape_string($conn, $_POST['nazwa']);
    $opis = mysqli_real_escape_string($conn, $_POST['opis']);
    $ilosc = (int)$_POST['ilosc'];
    $cena = (float)$_POST['cena'];

    mysqli_query($conn,
        "INSERT INTO produkt (nazwa, opis, ilosc_na_stanie, cena)
         VALUES ('$nazwa', '$opis', $ilosc, $cena)"
    );
}

/* ===== USUWANIE PRODUKTU ===== */
if (isset($_GET['usun']) && isset($_SESSION['pracownik_id'])) {
    $id = (int)$_GET['usun'];
    mysqli_query($conn, "DELETE FROM produkt WHERE ID_produkt=$id");
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Sklep internetowy</title>
<style>
<head>
<meta charset="UTF-8">
<title>Sklep internetowy</title>

<style>
/* ===== RESET ===== */
* {
    box-sizing: border-box;
    font-family: Helvetica;
}

/* ===== STRONA ===== */
body {
    margin: 0;
    background: #f4f6f8;
    color: #333;
	font-family: Helvetica;
}

/* ===== NAGŁÓWEK ===== */
h1 {
    background: #2c3e50;
    color: white;
    padding: 20px;
    margin: 0;
    text-align: center;
}

h2 {
    margin-top: 0;
    color: #2c3e50;
}

h3 {
    color: #34495e;
}

/* ===== NAWIGACJA ===== */
nav {
    background: #34495e;
    padding: 10px;
    text-align: center;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
    font-weight: bold;
}

nav a:hover {
    text-decoration: underline;
}

/* ===== GŁÓWNA ZAWARTOŚĆ ===== */
hr {
    border: none;
    height: 1px;
    background: #ddd;
    margin: 20px 0;
}

body > *:not(h1):not(nav) {
    max-width: 900px;
    margin: auto;
    padding: 15px;
}

/* ===== PRODUKTY ===== */
p {
    background: white;
    padding: 15px;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* ===== FORMULARZE ===== */
form {
    background: white;
    padding: 20px;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    max-width: 400px;
}

input[type="text"],
input[type="password"],
input[type="number"] {
    width: 100%;
    padding: 8px;
    margin: 6px 0 12px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[type="submit"] {
    background: #2c3e50;
    color: white;
    border: none;
    padding: 10px 15px;
    cursor: pointer;
    border-radius: 4px;
}

input[type="submit"]:hover {
    background: #1a252f;
}

/* ===== SIATKA PRODUKTÓW ===== */
.produkty {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

/* ===== LINKI AKCJI ===== */
a {
    color: #2c3e50;
}

a:hover {
    color: #000;
}

/* ===== PANEL PRACOWNIKA ===== */
form + h3 {
    margin-top: 30px;
}

/* ===== STOPKA (opcjonalnie) ===== */
footer {
    text-align: center;
    color: #777;
    font-size: 12px;
    margin: 40px 0 20px 0;
}
</style>
</head>

</style>
</head>
<body>

<h1>Sklep internetowy</h1>

<nav>
    <a href="sklep.php?page=produkty">Produkty</a> |
    <a href="sklep.php?page=status">Sprawdź zamówienie</a> |
    <a href="sklep.php?page=klient">Klient</a> |
    <a href="sklep.php?page=pracownik">Pracownik</a>
    <?php if (isset($_SESSION['klient_id']) || isset($_SESSION['pracownik_id'])): ?>
        | <a href="sklep.php?logout=1">Wyloguj</a>
    <?php endif; ?>
</nav>

<hr>

<!-- ===== PRODUKTY ===== -->
<?php if ($page == 'produkty'): ?>
<h2>Lista produktów</h2>
<div class="produkty">
<?php
$q = mysqli_query($conn, "SELECT * FROM produkt");
while ($p = mysqli_fetch_assoc($q)) {
    echo "<p>
        <b>{$p['nazwa']}</b><br>
        {$p['opis']}<br>
        Cena: {$p['cena']} zł<br>
        Ilość: {$p['ilosc_na_stanie']}
    </p>";
}
?>
</div>
<?php endif; ?>

<!-- ===== STATUS ZAMÓWIENIA ===== -->
<?php if ($page == 'status'): ?>
<h2>Sprawdź status zamówienia</h2>

<form method="GET">
    <input type="hidden" name="page" value="status">
    Numer zamówienia:
    <input type="number" name="id" required>
    <input type="submit" value="Sprawdź">
</form>

<?php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $q = mysqli_query($conn,
        "SELECT status_zamowienia FROM zamowienia WHERE ID_zamowienia=$id"
    );

    if (mysqli_num_rows($q) == 1) {
        $z = mysqli_fetch_assoc($q);
        echo "<p>Status zamówienia: <b>{$z['status_zamowienia']}</b></p>";
    } else {
        echo "<p>Zamówienie nie istnieje</p>";
    }
}
?>
<?php endif; ?>

<!-- ===== KLIENT ===== -->
<?php if ($page == 'klient'): ?>

<?php if (!isset($_SESSION['klient_id'])): ?>
<h2>Logowanie klienta</h2>
<form method="POST">
    Login: <input type="text" name="login" required><br>
    Hasło: <input type="password" name="haslo" required><br>
    <input type="submit" name="login_klient" value="Zaloguj">
</form>
<?php else: ?>

<h2>Moje zamówienia</h2>
<?php
$id = $_SESSION['klient_id'];
$q = mysqli_query($conn,
    "SELECT * FROM zamowienia WHERE ID_klient=$id"
);

if (mysqli_num_rows($q) == 0) {
    echo "<p>Brak zamówień</p>";
}

while ($z = mysqli_fetch_assoc($q)) {
    echo "<p>
        Zamówienie #{$z['ID_zamowienia']} – 
        Status: {$z['status_zamowienia']}
    </p>";
}
?>
<?php endif; ?>
<?php endif; ?>

<!-- ===== PRACOWNIK ===== -->
<?php if ($page == 'pracownik'): ?>

<?php if (!isset($_SESSION['pracownik_id'])): ?>
<h2>Logowanie pracownika</h2>
<form method="POST">
    Login: <input type="text" name="login" required><br>
    Hasło: <input type="password" name="haslo" required><br>
    <input type="submit" name="login_pracownik" value="Zaloguj">
</form>
<?php else: ?>

<h2>Panel pracownika</h2>

<h3>Dodaj produkt</h3>
<form method="POST">
    Nazwa: <input type="text" name="nazwa" required><br>
    Opis: <input type="text" name="opis" required><br>
    Ilość: <input type="number" name="ilosc" required><br>
    Cena: <input type="number" step="0.01" name="cena" required><br>
    <input type="submit" name="dodaj_produkt" value="Dodaj">
</form>

<h3>Usuń produkt</h3>
<?php
$q = mysqli_query($conn, "SELECT * FROM produkt");
while ($p = mysqli_fetch_assoc($q)) {
    echo "{$p['nazwa']} 
    <a href='sklep.php?page=pracownik&usun={$p['ID_produkt']}'>Usuń</a><br>";
}
?>
<?php endif; ?>
<?php endif; ?>

</body>
</html>
