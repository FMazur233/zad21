<?php
// ============================================================
//  Panel administracyjny
//  Plik: panel.php
// ============================================================

session_start();

// Blokujemy dostęp niezalogowanym
if (!isset($_SESSION['admin_zalogowany']) || $_SESSION['admin_zalogowany'] !== true) {
    header('Location: logowanie.php');
    exit;
}

require 'includes/polaczenie.php';

$komunikat = '';

// ---------- Obsługa usunięcia wizyty ----------
if (isset($_GET['usun']) && ctype_digit($_GET['usun'])) {
    $id = (int) $_GET['usun'];

    $sprawdz = mysqli_prepare($polaczenie, "SELECT id FROM wizyty WHERE id = ?");
    mysqli_stmt_bind_param($sprawdz, 'i', $id);
    mysqli_stmt_execute($sprawdz);
    mysqli_stmt_store_result($sprawdz);

    if (mysqli_stmt_num_rows($sprawdz) === 1) {
        mysqli_stmt_close($sprawdz);

        $usun = mysqli_prepare($polaczenie, "DELETE FROM wizyty WHERE id = ?");
        mysqli_stmt_bind_param($usun, 'i', $id);
        mysqli_stmt_execute($usun) ? $komunikat = 'sukces:Wizyta usunięta.' : $komunikat = 'blad:Błąd usunięcia.';
        mysqli_stmt_close($usun);
    } else {
        mysqli_stmt_close($sprawdz);
        $komunikat = 'blad:Wizyta nie istnieje.';
    }
}

// ---------- Obsługa edycji (zapis zmian) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['akcja']) && $_POST['akcja'] === 'edytuj') {
    $id             = (int) ($_POST['id']             ?? 0);
    $imie_nazwisko  = trim(strip_tags($_POST['imie_nazwisko']  ?? ''));
    $email          = trim(strip_tags($_POST['email']          ?? ''));
    $data_wizyty    = trim(strip_tags($_POST['data_wizyty']    ?? ''));
    $godzina_wizyty = trim(strip_tags($_POST['godzina_wizyty'] ?? ''));
    $usluga         = trim(strip_tags($_POST['usluga']         ?? ''));

    $dostepne_uslugi = ['Fryzjer', 'Mechanik', 'Korepetytor', 'Masażysta', 'Dentysta', 'Okulista'];

    $ok = $id > 0
       && mb_strlen($imie_nazwisko) >= 3
       && filter_var($email, FILTER_VALIDATE_EMAIL)
       && DateTime::createFromFormat('Y-m-d', $data_wizyty)
       && DateTime::createFromFormat('H:i',   $godzina_wizyty)
       && in_array($usluga, $dostepne_uslugi, true);

    if ($ok) {
        $stmt = mysqli_prepare($polaczenie,
            "UPDATE wizyty SET imie_nazwisko=?, email=?, data_wizyty=?, godzina_wizyty=?, usluga=? WHERE id=?"
        );
        mysqli_stmt_bind_param($stmt, 'sssssi',
            $imie_nazwisko, $email, $data_wizyty, $godzina_wizyty, $usluga, $id
        );
        mysqli_stmt_execute($stmt) ? $komunikat = 'sukces:Wizyta zaktualizowana.' : $komunikat = 'blad:Błąd aktualizacji.';
        mysqli_stmt_close($stmt);
    } else {
        $komunikat = 'blad:Podano nieprawidłowe dane. Sprawdź formularz edycji.';
    }
}

// ---------- Pobieranie danych ----------
$wizyty = [];
$wynik  = mysqli_query($polaczenie,
    "SELECT id, imie_nazwisko, email, data_wizyty, godzina_wizyty, usluga
     FROM wizyty
     ORDER BY data_wizyty ASC, godzina_wizyty ASC"
);
while ($w = mysqli_fetch_assoc($wynik)) {
    $wizyty[] = $w;
}
mysqli_free_result($wynik);

// Statystyki
$liczba_wizyt     = count($wizyty);
$dzisiaj          = date('Y-m-d');
$wizyty_dzis      = count(array_filter($wizyty, fn($w) => $w['data_wizyty'] === $dzisiaj));
$wizyty_przyszle  = count(array_filter($wizyty, fn($w) => $w['data_wizyty'] >  $dzisiaj));

// Czy otwieramy modal edycji?
$edytuj_id = (isset($_GET['edytuj']) && ctype_digit($_GET['edytuj'])) ? (int) $_GET['edytuj'] : 0;
$edytowany = null;
if ($edytuj_id) {
    foreach ($wizyty as $w) {
        if ((int) $w['id'] === $edytuj_id) {
            $edytowany = $w;
            break;
        }
    }
}

$dostepne_uslugi = ['Fryzjer', 'Mechanik', 'Korepetytor', 'Masażysta', 'Dentysta', 'Okulista'];

function fmt_data(string $d): string {
    return date('d.m.Y', strtotime($d));
}

$tytul_strony = 'Panel administratora';
require 'includes/naglowek.php';
?>

<div class="panel-siatka">

    <!-- Boczny panel -->
    <aside class="panel-boczny">
        <h3>☰ Panel admina</h3>
        <nav class="panel-menu">
            <a href="panel.php" class="aktywny">📋 Wszystkie wizyty</a>
            <a href="rezerwacja.php">➕ Dodaj wizytę</a>
            <a href="lista.php">🔗 Widok publiczny</a>
            <a href="wylogowanie.php" style="color:var(--czerwony); margin-top:16px;">🚪 Wyloguj się</a>
        </nav>

        <div style="margin-top:24px; padding-top:16px; border-top:1px solid var(--szary-bg); font-size:.83rem; color:var(--szary);">
            Zalogowany jako:<br>
            <strong style="color:var(--czern);"><?php echo htmlspecialchars($_SESSION['admin_login']); ?></strong>
        </div>
    </aside>

    <!-- Główna treść -->
    <div>

        <h1 class="sekcja-tytul">Zarządzanie wizytami</h1>
        <p class="sekcja-podtytul">Przeglądaj, edytuj i usuwaj rezerwacje.</p>

        <!-- Statystyki -->
        <div class="statystyki-siatka">
            <div class="stat-karta">
                <div class="stat-liczba"><?php echo $liczba_wizyt; ?></div>
                <div class="stat-opis">Łącznie wizyt</div>
            </div>
            <div class="stat-karta">
                <div class="stat-liczba"><?php echo $wizyty_dzis; ?></div>
                <div class="stat-opis">Wizyty dziś</div>
            </div>
            <div class="stat-karta">
                <div class="stat-liczba"><?php echo $wizyty_przyszle; ?></div>
                <div class="stat-opis">Nadchodzące</div>
            </div>
        </div>

        <?php if ($komunikat): ?>
            <?php [$typ, $tresc] = explode(':', $komunikat, 2); ?>
            <div class="alert <?php echo $typ === 'sukces' ? 'alert-sukces' : 'alert-blad'; ?>">
                <span class="alert-ikona"><?php echo $typ === 'sukces' ? '✅' : '⚠️'; ?></span>
                <?php echo htmlspecialchars($tresc); ?>
            </div>
        <?php endif; ?>

        <!-- Formularz edycji (pojawia się tylko gdy kliknięto Edytuj) -->
        <?php if ($edytowany): ?>
            <div class="formularz" style="margin-bottom:32px;">
                <h2 style="font-family:var(--czcionka-tytul); margin-bottom:24px; font-size:1.4rem;">
                    ✏️ Edytuj wizytę #<?php echo $edytowany['id']; ?>
                </h2>
                <form method="post" action="panel.php">
                    <input type="hidden" name="akcja" value="edytuj">
                    <input type="hidden" name="id"    value="<?php echo (int) $edytowany['id']; ?>">

                    <div class="pole-grupy">
                        <div class="pole">
                            <label>Imię i nazwisko</label>
                            <input type="text" name="imie_nazwisko"
                                value="<?php echo htmlspecialchars($edytowany['imie_nazwisko']); ?>"
                                maxlength="100">
                        </div>
                        <div class="pole">
                            <label>E-mail</label>
                            <input type="email" name="email"
                                value="<?php echo htmlspecialchars($edytowany['email']); ?>"
                                maxlength="150">
                        </div>
                    </div>

                    <div class="pole-grupy">
                        <div class="pole">
                            <label>Data wizyty</label>
                            <input type="date" name="data_wizyty"
                                value="<?php echo htmlspecialchars($edytowany['data_wizyty']); ?>">
                        </div>
                        <div class="pole">
                            <label>Godzina wizyty</label>
                            <input type="time" name="godzina_wizyty"
                                value="<?php echo htmlspecialchars(substr($edytowany['godzina_wizyty'], 0, 5)); ?>">
                        </div>
                    </div>

                    <div class="pole">
                        <label>Usługa</label>
                        <select name="usluga">
                            <?php foreach ($dostepne_uslugi as $u): ?>
                                <option value="<?php echo htmlspecialchars($u); ?>"
                                    <?php echo $edytowany['usluga'] === $u ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($u); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="formularz-akcje">
                        <button type="submit" class="btn btn-glowny">Zapisz zmiany</button>
                        <a href="panel.php" class="btn btn-drugorzedny">Anuluj</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- Tabela wizyt -->
        <?php if (empty($wizyty)): ?>
            <div class="brak-wizyt">
                <span class="duza-ikona">📅</span>
                <p>Brak wizyt w systemie.</p>
                <a href="rezerwacja.php" class="btn btn-glowny">Dodaj pierwszą wizytę</a>
            </div>
        <?php else: ?>
            <div class="tabela-kontener">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Imię i nazwisko</th>
                            <th>E-mail</th>
                            <th>Data</th>
                            <th>Godz.</th>
                            <th>Usługa</th>
                            <th>Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($wizyty as $lp => $w): ?>
                            <tr>
                                <td><?php echo $lp + 1; ?></td>
                                <td><?php echo htmlspecialchars($w['imie_nazwisko']); ?></td>
                                <td><?php echo htmlspecialchars($w['email']); ?></td>
                                <td><?php echo fmt_data($w['data_wizyty']); ?></td>
                                <td><?php echo htmlspecialchars(substr($w['godzina_wizyty'], 0, 5)); ?></td>
                                <td>
                                    <span class="odznaka-usluga">
                                        <?php echo htmlspecialchars($w['usluga']); ?>
                                    </span>
                                </td>
                                <td style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="panel.php?edytuj=<?php echo (int) $w['id']; ?>"
                                       class="btn btn-drugorzedny btn-maly">
                                        ✏️ Edytuj
                                    </a>
                                    <a href="panel.php?usun=<?php echo (int) $w['id']; ?>"
                                       class="btn btn-niebezpieczny"
                                       onclick="return confirm('Na pewno usunąć tę wizytę?')">
                                        Usuń
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php
mysqli_close($polaczenie);
require 'includes/stopka.php';
?>
