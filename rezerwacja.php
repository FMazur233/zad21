<?php

require 'includes/polaczenie.php';

$bledy        = [];        
$sukces       = false;
$stare_dane   = [];        

$dostepne_uslugi = ['Fryzjer', 'Mechanik', 'Korepetytor', 'Masażysta', 'Dentysta', 'Okulista'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $imie_nazwisko  = trim(strip_tags($_POST['imie_nazwisko']  ?? ''));
    $email          = trim(strip_tags($_POST['email']          ?? ''));
    $data_wizyty    = trim(strip_tags($_POST['data_wizyty']    ?? ''));
    $godzina_wizyty = trim(strip_tags($_POST['godzina_wizyty'] ?? ''));
    $usluga         = trim(strip_tags($_POST['usluga']         ?? ''));

    $stare_dane = compact('imie_nazwisko', 'email', 'data_wizyty', 'godzina_wizyty', 'usluga');


    if (empty($imie_nazwisko)) {
        $bledy['imie_nazwisko'] = 'Imię i nazwisko jest wymagane.';
    } elseif (mb_strlen($imie_nazwisko) < 3) {
        $bledy['imie_nazwisko'] = 'Imię i nazwisko musi mieć co najmniej 3 znaki.';
    } elseif (mb_strlen($imie_nazwisko) > 100) {
        $bledy['imie_nazwisko'] = 'Imię i nazwisko jest zbyt długie (max 100 znaków).';
    }

    if (empty($email)) {
        $bledy['email'] = 'Adres e-mail jest wymagany.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bledy['email'] = 'Podaj prawidłowy adres e-mail.';
    }

    if (empty($data_wizyty)) {
        $bledy['data_wizyty'] = 'Data wizyty jest wymagana.';
    } else {
        $data_obj = DateTime::createFromFormat('Y-m-d', $data_wizyty);
        $dzisiaj  = new DateTime('today');
        if (!$data_obj || $data_obj->format('Y-m-d') !== $data_wizyty) {
            $bledy['data_wizyty'] = 'Podaj datę w poprawnym formacie.';
        } elseif ($data_obj < $dzisiaj) {
            $bledy['data_wizyty'] = 'Data wizyty nie może być w przeszłości.';
        }
    }

    if (empty($godzina_wizyty)) {
        $bledy['godzina_wizyty'] = 'Godzina wizyty jest wymagana.';
    } else {
        $godz_obj = DateTime::createFromFormat('H:i', $godzina_wizyty);
        if (!$godz_obj) {
            $bledy['godzina_wizyty'] = 'Podaj godzinę w poprawnym formacie (GG:MM).';
        }
    }

    if (empty($usluga)) {
        $bledy['usluga'] = 'Wybierz rodzaj usługi.';
    } elseif (!in_array($usluga, $dostepne_uslugi, true)) {
        $bledy['usluga'] = 'Wybrana usługa jest niedozwolona.';
    }

    if (empty($bledy)) {
        $zapytanie = "INSERT INTO wizyty
                        (imie_nazwisko, email, data_wizyty, godzina_wizyty, usluga)
                      VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($polaczenie, $zapytanie);
        mysqli_stmt_bind_param($stmt, 'sssss',
            $imie_nazwisko,
            $email,
            $data_wizyty,
            $godzina_wizyty,
            $usluga
        );

        if (mysqli_stmt_execute($stmt)) {
            $sukces    = true;
            $stare_dane = [];
        } else {
            $bledy['ogolny'] = 'Wystąpił błąd podczas zapisu. Spróbuj ponownie.';
        }

        mysqli_stmt_close($stmt);
    }
}

$tytul_strony = 'Rezerwacja wizyty';
require 'includes/naglowek.php';
?>

<div class="formularz-kontener">

    <div class="formularz-naglowek">
        <h1>Zarezerwuj wizytę</h1>
        <p>Wypełnij poniższy formularz – odpiszemy potwierdzeniem na podany adres e-mail.</p>
    </div>

    <?php if ($sukces): ?>
        <div class="alert alert-sukces">
            <span class="alert-ikona">✅</span>
            <div>
                <strong>Rezerwacja zapisana!</strong><br>
                Twoja wizyta została pomyślnie zarezerwowana. Do zobaczenia!
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($bledy['ogolny'])): ?>
        <div class="alert alert-blad">
            <span class="alert-ikona">⚠️</span>
            <?php echo htmlspecialchars($bledy['ogolny']); ?>
        </div>
    <?php endif; ?>

    <form class="formularz" method="post" action="rezerwacja.php" novalidate>

        <div class="pole">
            <label for="imie_nazwisko">Imię i nazwisko *</label>
            <input
                type="text"
                id="imie_nazwisko"
                name="imie_nazwisko"
                value="<?php echo htmlspecialchars($stare_dane['imie_nazwisko'] ?? ''); ?>"
                placeholder="np. Jan Kowalski"
                class="<?php echo isset($bledy['imie_nazwisko']) ? 'blad' : ''; ?>"
                maxlength="100"
            >
            <?php if (!empty($bledy['imie_nazwisko'])): ?>
                <span class="komunikat-bledu"><?php echo htmlspecialchars($bledy['imie_nazwisko']); ?></span>
            <?php endif; ?>
        </div>

        <div class="pole">
            <label for="email">Adres e-mail *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($stare_dane['email'] ?? ''); ?>"
                placeholder="np. jan@example.com"
                class="<?php echo isset($bledy['email']) ? 'blad' : ''; ?>"
                maxlength="150"
            >
            <?php if (!empty($bledy['email'])): ?>
                <span class="komunikat-bledu"><?php echo htmlspecialchars($bledy['email']); ?></span>
            <?php endif; ?>
        </div>

        <div class="pole-grupy">
            <div class="pole">
                <label for="data_wizyty">Data wizyty *</label>
                <input
                    type="date"
                    id="data_wizyty"
                    name="data_wizyty"
                    value="<?php echo htmlspecialchars($stare_dane['data_wizyty'] ?? ''); ?>"
                    min="<?php echo date('Y-m-d'); ?>"
                    class="<?php echo isset($bledy['data_wizyty']) ? 'blad' : ''; ?>"
                >
                <?php if (!empty($bledy['data_wizyty'])): ?>
                    <span class="komunikat-bledu"><?php echo htmlspecialchars($bledy['data_wizyty']); ?></span>
                <?php endif; ?>
            </div>

            <div class="pole">
                <label for="godzina_wizyty">Godzina wizyty *</label>
                <input
                    type="time"
                    id="godzina_wizyty"
                    name="godzina_wizyty"
                    value="<?php echo htmlspecialchars($stare_dane['godzina_wizyty'] ?? ''); ?>"
                    min="08:00"
                    max="20:00"
                    class="<?php echo isset($bledy['godzina_wizyty']) ? 'blad' : ''; ?>"
                >
                <?php if (!empty($bledy['godzina_wizyty'])): ?>
                    <span class="komunikat-bledu"><?php echo htmlspecialchars($bledy['godzina_wizyty']); ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="pole">
            <label for="usluga">Rodzaj usługi *</label>
            <select
                id="usluga"
                name="usluga"
                class="<?php echo isset($bledy['usluga']) ? 'blad' : ''; ?>"
            >
                <option value="">-- Wybierz usługę --</option>
                <?php foreach ($dostepne_uslugi as $u): ?>
                    <option
                        value="<?php echo htmlspecialchars($u); ?>"
                        <?php echo (($stare_dane['usluga'] ?? '') === $u) ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($u); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($bledy['usluga'])): ?>
                <span class="komunikat-bledu"><?php echo htmlspecialchars($bledy['usluga']); ?></span>
            <?php endif; ?>
        </div>

        <div class="formularz-akcje">
            <button type="submit" class="btn btn-glowny">✦ Zarezerwuj</button>
            <a href="index.php" class="btn btn-drugorzedny">Anuluj</a>
        </div>

    </form>

</div>

<?php
mysqli_close($polaczenie);
require 'includes/stopka.php';
?>
