<?php
// ============================================================
//  Nagłówek strony – wspólny dla wszystkich podstron
//  Plik: includes/naglowek.php
// ============================================================

// Ustalamy, która strona jest aktywna, żeby podświetlić właściwy link w menu
$aktywna_strona = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($tytul_strony) ? htmlspecialchars($tytul_strony) . ' – ' : ''; ?>RezerWizyta</title>
    <link rel="stylesheet" href="assets/css/styl.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="naglowek-glowny">
    <div class="naglowek-wnetrze">
        <a href="index.php" class="logo">
            <span class="logo-ikona">✦</span>
            RezerWizyta
        </a>

        <!-- Hamburger menu dla urządzeń mobilnych -->
        <button class="hamburger" id="hamburger" aria-label="Otwórz menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="menu-nawigacyjne" id="menu">
            <a href="index.php"      class="<?php echo $aktywna_strona === 'index.php'      ? 'aktywny' : ''; ?>">Strona główna</a>
            <a href="rezerwacja.php" class="<?php echo $aktywna_strona === 'rezerwacja.php' ? 'aktywny' : ''; ?>">Rezerwacja</a>
            <a href="lista.php"      class="<?php echo $aktywna_strona === 'lista.php'      ? 'aktywny' : ''; ?>">Lista wizyt</a>
            <a href="logowanie.php"  class="<?php echo $aktywna_strona === 'logowanie.php'  ? 'aktywny' : ''; ?>">Logowanie</a>
        </nav>
    </div>
</header>

<main class="zawartosc">
