<?php
// ============================================================
//  Strona główna
//  Plik: index.php
// ============================================================

$tytul_strony = 'Strona główna';
require 'includes/naglowek.php';
?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-tekst">
        <h1>Umów wizytę<br><em>bez kolejki</em></h1>
        <p>
            RezerWizyta to prosty system rezerwacji online. Wybierz usługę,
            wskaż termin i gotowe &mdash; potwierdzenie masz od razu.
        </p>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="rezerwacja.php" class="btn btn-glowny">
                ✦ Zarezerwuj wizytę
            </a>
            <a href="lista.php" class="btn btn-drugorzedny">
                Zobacz wszystkie wizyty
            </a>
        </div>
    </div>

    <div class="hero-ilustracja">
        <span>📅</span>
        <p>Twój termin, Twoje zasady</p>
    </div>
</section>

<!-- Dostępne usługi -->
<section class="uslugi-sekcja">
    <h2>Dostępne usługi</h2>
    <div class="uslugi-siatka">

        <div class="usluga-karta">
            <span class="ikona">✂️</span>
            <h3>Fryzjer</h3>
            <p>Strzyżenie, farbowanie, stylizacja</p>
        </div>

        <div class="usluga-karta">
            <span class="ikona">🔧</span>
            <h3>Mechanik</h3>
            <p>Serwis, naprawy, przeglądy</p>
        </div>

        <div class="usluga-karta">
            <span class="ikona">📚</span>
            <h3>Korepetytor</h3>
            <p>Matematyka, języki, nauki ścisłe</p>
        </div>

        <div class="usluga-karta">
            <span class="ikona">💆</span>
            <h3>Masażysta</h3>
            <p>Relaks, rehabilitacja, sportowy</p>
        </div>

        <div class="usluga-karta">
            <span class="ikona">🦷</span>
            <h3>Dentysta</h3>
            <p>Kontrola, leczenie, wybielanie</p>
        </div>

        <div class="usluga-karta">
            <span class="ikona">👁️</span>
            <h3>Okulista</h3>
            <p>Badanie wzroku, dobór szkieł</p>
        </div>

    </div>
</section>

<?php require 'includes/stopka.php'; ?>
