<?php
// ============================================================
//  Stopka strony – wspólna dla wszystkich podstron
//  Plik: includes/stopka.php
// ============================================================
?>
</main>

<footer class="stopka">
    <div class="stopka-wnetrze">
        <p class="stopka-logo">✦ RezerWizyta</p>
        <p class="stopka-tekst">
            Prosty system rezerwacji wizyt &mdash; projekt edukacyjny PHP &amp; MySQL
        </p>
        <p class="stopka-rok">&copy; <?php echo date('Y'); ?></p>
    </div>
</footer>

<script>
    // Hamburger menu – toggle dla urządzeń mobilnych
    const hamburger = document.getElementById('hamburger');
    const menu      = document.getElementById('menu');

    hamburger.addEventListener('click', function () {
        const otwarte = menu.classList.toggle('otwarte');
        hamburger.setAttribute('aria-expanded', otwarte);
    });
</script>

</body>
</html>
