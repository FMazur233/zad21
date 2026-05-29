<?php
// ============================================================
//  Lista zarezerwowanych wizyt
//  Plik: lista.php
// ============================================================

require 'includes/polaczenie.php';

$komunikat = '';

// ---------- Usuwanie wizyty ----------
if (isset($_GET['usun']) && ctype_digit($_GET['usun'])) {
    $id_do_usuniecia = (int) $_GET['usun'];

    // Weryfikujemy, że rekord istnieje, zanim go usuniemy
    $sprawdz = mysqli_prepare($polaczenie, "SELECT id FROM wizyty WHERE id = ?");
    mysqli_stmt_bind_param($sprawdz, 'i', $id_do_usuniecia);
    mysqli_stmt_execute($sprawdz);
    mysqli_stmt_store_result($sprawdz);

    if (mysqli_stmt_num_rows($sprawdz) === 1) {
        mysqli_stmt_close($sprawdz);

        $usun = mysqli_prepare($polaczenie, "DELETE FROM wizyty WHERE id = ?");
        mysqli_stmt_bind_param($usun, 'i', $id_do_usuniecia);

        if (mysqli_stmt_execute($usun)) {
            $komunikat = 'sukces:Wizyta została pomyślnie usunięta.';
        } else {
            $komunikat = 'blad:Nie udało się usunąć wizyty. Spróbuj ponownie.';
        }
        mysqli_stmt_close($usun);
    } else {
        mysqli_stmt_close($sprawdz);
        $komunikat = 'blad:Wizyta o podanym identyfikatorze nie istnieje.';
    }
}

// ---------- Pobieranie wizyt (posortowanych wg daty i godziny) ----------
$wynik = mysqli_query(
    $polaczenie,
    "SELECT id, imie_nazwisko, email, data_wizyty, godzina_wizyty, usluga
     FROM wizyty
     ORDER BY data_wizyty ASC, godzina_wizyty ASC"
);

$wizyty = [];
while ($wiersz = mysqli_fetch_assoc($wynik)) {
    $wizyty[] = $wiersz;
}

mysqli_free_result($wynik);

// ---------- Pomocnicza funkcja: formatowanie daty po polsku ----------
function formatuj_date(string $data): string {
    $nazwy_miesiecy = [
        1 => 'stycznia', 2 => 'lutego', 3 => 'marca', 4 => 'kwietnia',
        5 => 'maja', 6 => 'czerwca', 7 => 'lipca', 8 => 'sierpnia',
        9 => 'września', 10 => 'października', 11 => 'listopada', 12 => 'grudnia'
    ];
    $ts = strtotime($data);
    $d  = (int) date('j', $ts);
    $m  = (int) date('n', $ts);
    $r  = date('Y', $ts);
    return "$d {$nazwy_miesiecy[$m]} $r";
}

$tytul_strony = 'Lista wizyt';
require 'includes/naglowek.php';
?>

<div class="lista-naglowek">
    <h1>Lista wizyt</h1>
    <a href="rezerwacja.php" class="btn btn-glowny btn-maly">+ Nowa rezerwacja</a>
</div>

<?php
// Wyświetlamy komunikat jeśli był
if ($komunikat) {
    [$typ, $tresc] = explode(':', $komunikat, 2);
    $klasa  = $typ === 'sukces' ? 'alert-sukces' : 'alert-blad';
    $ikona  = $typ === 'sukces' ? '✅' : '⚠️';
    echo "<div class=\"alert $klasa\">
            <span class=\"alert-ikona\">$ikona</span>
            " . htmlspecialchars($tresc) . "
          </div>";
}
?>

<?php if (empty($wizyty)): ?>

    <div class="brak-wizyt">
        <span class="duza-ikona">📅</span>
        <p>Nie ma jeszcze żadnych zarezerwowanych wizyt.</p>
        <a href="rezerwacja.php" class="btn btn-glowny">Zarezerwuj pierwszą wizytę</a>
    </div>

<?php else: ?>

    <div class="tabela-kontener">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Imię i nazwisko</th>
                    <th>E-mail</th>
                    <th>Data wizyty</th>
                    <th>Godzina</th>
                    <th>Usługa</th>
                    <th>Akcja</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($wizyty as $lp => $wizyta): ?>
                    <tr>
                        <td><?php echo $lp + 1; ?></td>
                        <td><?php echo htmlspecialchars($wizyta['imie_nazwisko']); ?></td>
                        <td>
                            <a href="mailto:<?php echo htmlspecialchars($wizyta['email']); ?>">
                                <?php echo htmlspecialchars($wizyta['email']); ?>
                            </a>
                        </td>
                        <td><?php echo formatuj_date($wizyta['data_wizyty']); ?></td>
                        <td><?php echo htmlspecialchars(substr($wizyta['godzina_wizyty'], 0, 5)); ?></td>
                        <td>
                            <span class="odznaka-usluga">
                                <?php echo htmlspecialchars($wizyta['usluga']); ?>
                            </span>
                        </td>
                        <td>
                            <a
                                href="lista.php?usun=<?php echo (int) $wizyta['id']; ?>"
                                class="btn btn-niebezpieczny"
                                onclick="return confirm('Czy na pewno chcesz usunąć tę wizytę?')"
                            >
                                Usuń
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:16px; font-size:.85rem; color:var(--szary);">
        Łącznie: <strong><?php echo count($wizyty); ?></strong>
        <?php echo count($wizyty) === 1 ? 'wizyta' : (count($wizyty) < 5 ? 'wizyty' : 'wizyt'); ?>
    </p>

<?php endif; ?>

<?php
mysqli_close($polaczenie);
require 'includes/stopka.php';
?>
