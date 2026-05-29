<?php
// ============================================================
//  Konfiguracja połączenia z bazą danych
//  Plik: includes/polaczenie.php
// ============================================================

define('DB_HOST',     'localhost');
define('DB_UZYTKOWNIK', 'root');        // zmień na swojego użytkownika MySQL
define('DB_HASLO',    '');              // zmień na swoje hasło MySQL
define('DB_NAZWA',    'rezerwacje');
define('DB_KODOWANIE', 'utf8mb4');

// Nawiązujemy połączenie proceduralnie przez mysqli
$polaczenie = mysqli_connect(DB_HOST, DB_UZYTKOWNIK, DB_HASLO, DB_NAZWA);

if (!$polaczenie) {
    // W trybie produkcyjnym zamiast die() warto logować błąd do pliku
    die('Błąd połączenia z bazą danych: ' . mysqli_connect_error());
}

// Ustawiamy kodowanie znaków – ważne dla polskich liter
mysqli_set_charset($polaczenie, DB_KODOWANIE);
