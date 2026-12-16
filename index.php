<?php 

$paginatitel = 'De Smaakmakers - Kookworkshops';
require 'header.php';

?>
    <main>
        <section class="hero">
            <h1>Leer koken als een chef</h1>
            <p>Kookworkshops in kleine groepen - voor iedereen die van eten houdt</p>
            <a href="#workshops" class="knop">Bekijk workshops</a>
        </section>

        <section class="container">
            <div id="uitgelicht"></div>
            <h2>Binnenkort</h2>
            <ul id="binnenkort">

            </ul>
        </section>

        <section id="workshops" class="container">
            <h2>Onze workshops</h2>
            <div class="filters">
                <button>Alle</button>
                <button>Italiaans</button>
                <button>Aziatisch</button>
                <button>Bakken</button>
                <button>Vegetarisch</button>
            </div>

            <div class="cards">

            </div>
        </section>

        <section id="inschrijven" class="container">
            <h2>Inschrijven</h2>
            <p id="gekozen"></p>

            <form action="verwerk.php" method="post">
                <fieldset>
                    <legend>Jouw gegevens</legend>
                    <div class="veld">
                        <label for="naam">Naam</label>
                        <input type="text" id="naam" name="naam" placeholder="Naam" required>
                    </div>
                    <div class="rij">
                        <div class="veld">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="E-mailadres" required>
                        </div>
                        <div class="veld">
                            <label for="telefoon">Telefoon <span class="optioneel">(optioneel)</span></label>
                            <input type="tel" id="telefoon" name="telefoon" placeholder="bijv. 0612345678" pattern="0[0-9]{9}" aria-describedby="hint-telefoon">
                            <p class="hint" id="hint-telefoon">10 cijfers, bijvoorbeeld 0612345678</p>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>Inschrijven Workshop</legend>
                    <div class="veld">
                        <label for="workshop">Workshop</label>
                        <select name="workshop" id="workshop">
                            <option value="">-- Kies een workshop --</option>
                        </select>
                    </div>
                    <div class="veld">
                        <label for="aantal">Aantal personen</label>
                        <input type="number" name="aantal" id="aantal" value="1" min="1" max="4" required>
                    </div>
                    <div class="veld">
                        <fieldset>
                            <legend>Dieetwens</legend>
                            <label class="keuze"><input type="radio" name="dieet" value="geen" checked> Geen</label>
                            <label class="keuze"><input type="radio" name="dieet" value="vegetarisch"> Vegetarisch</label>
                            <label class="keuze"><input type="radio" name="dieet" value="veganistisch"> Veganistisch</label>
                        </fieldset>
                    </div>
                    <div class="veld">
                        <label for="opmerkingen">Opmerkingen</label>
                        <textarea name="opmerking" id="opmerkingen" placeholder="Allergieën of opmerkingen"></textarea>
                    </div>
                    <div class="veld">
                        <label class="keuze">Ik ga akkoord met de voorwaarden
                            <input type="checkbox" name="akkoord" id="akkoord" required>
                        </label>
                    </div>
                </fieldset>
                <input type="hidden" name="prijs" id="prijs" value="0">
                <button type="submit" class="knop">Verstuur</button>
            </form>
        </section>
    </main>

    <footer id="contact">
        <div class="container">
            <p>De Smaakmakers - Pannenlaan 12, Haarlem</p>
            <p>info@desmaakmakers.nl</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>

</html>