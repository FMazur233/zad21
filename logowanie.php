<?php
// ============================================================
//  Logowanie administratora
//  Plik: logowanie.php
// ============================================================

session_start();

// Jeżeli już zalogowany – idź od razu do panelu
if (isset($_SESSION['admin_zalogowany']) && $_SESSION['admin_zalogowany'] === true) {
    header('Location: panel.php');
    exit;
}

require 'includes/polaczenie.php';

$blad = '';

// ---------- Obsługa logowania ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $haslo = trim($_POST['haslo'] ?? '');

    if (empty($login) || empty($haslo)) {
        $blad = 'Wypełnij wszystkie pola.';
    } else {
        // Szukamy admina o podanym loginie
        $stmt = mysqli_prepare($polaczenie, "SELECT id, login, haslo FROM administratorzy WHERE login = ?");
        mysqli_stmt_bind_param($stmt, 's', $login);
        mysqli_stmt_execute($stmt);
        $wynik = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($wynik);
        mysqli_stmt_close($stmt);

        // Weryfikujemy hasło przez password_verify (hash bcrypt)
        if ($admin && password_verify($haslo, $admin['haslo'])) {
            // Regenerujemy ID sesji (ochrona przed session fixation)
            session_regenerate_id(true);
            $_SESSION['admin_zalogowany'] = true;
            $_SESSION['admin_login']      = $admin['login'];
            $_SESSION['admin_id']         = $admin['id'];

            header('Location: panel.php');
            exit;
        } else {
            // Celowo nie mówimy, które pole jest złe
            $blad = 'Nieprawidłowy login lub hasło.';
        }
    }
}

mysqli_close($polaczenie);

$tytul_strony = 'Logowanie';
require 'includes/naglowek.php';
?>

<div class="logowanie-kontener">

    <div class="logowanie-naglowek">
        <span class="logo-duze">🔐</span>
        <h1>Panel admina</h1>
        <p>Zaloguj się, aby zarządzać rezerwacjami.</p>
    </div>

    <?php if ($blad): ?>
        <div class="alert alert-blad">
            <span class="alert-ikona">⚠️</span>
            <?php echo htmlspecialchars($blad); ?>
        </div>
    <?php endif; ?>

    <form class="formularz" method="post" action="logowanie.php">

        <div class="pole">
            <label for="login">Login</label>
            <input
                type="text"
                id="login"
                name="login"
                placeholder="Twój login"
                autocomplete="username"
                maxlength="50"
            >
        </div>

        <div class="pole">
            <label for="haslo">Hasło</label>
            <input
                type="password"
                id="haslo"
                name="haslo"
                placeholder="••••••••"
                autocomplete="current-password"
            >
        </div>

        <div class="formularz-akcje">
            <button type="submit" class="btn btn-glowny">Zaloguj się</button>
            <a href="index.php" class="btn btn-drugorzedny">Powrót</a>
        </div>

    </form>

    <p style="margin-top:20px; font-size:.83rem; color:var(--szary); text-align:center;">
        Domyślne dane testowe: login <strong>admin</strong>, hasło <strong>admin123</strong>
    </p>

</div>

<?php require 'includes/stopka.php'; ?>
