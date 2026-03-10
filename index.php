<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CyberQuiz - Initiation SI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4/dist/css/splide.min.css">
</head>
<body>

    <main class="container">
        <header>
            <h1>🎓 Thème 1 : Utilisation des ordinateurs</h1>
            <p>Apprenez les bases avant de passer au quiz !</p>
        </header>

        <section id="diaporama" class="splide" aria-label="Cours">
          <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide">
                        <article>
                            <h3>Connexion au domaine</h3>
                            <p>Utilisez votre login et mot de passe fournis. Cela définit vos droits d'accès.</p>
                        </article>
                    </li>
                    <li class="splide__slide">
                        <article>
                            <h3>Changement de mot de passe</h3>
                            <p>Ne gardez pas le mot de passe par défaut. La sécurité, c'est l'affaire de tous !</p>
                        </article>
                    </li>
                </ul>
          </div>
        </section>

        <hr>

        <section id="quiz">
            <h2>Prêt pour le défi ?</h2>
            <form action="correction.php" method="POST">
                <fieldset>
                    <legend>Quelle application utiliser pour vos mots de passe ?</legend>
                    <label><input type="radio" name="q1" value="1"> Bitwarden</label>
                    <label><input type="radio" name="q1" value="0"> Un post-it sur l'écran</label>
                </fieldset>
                <button type="submit">Valider mes réponses</button>
            </form>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4/dist/js/splide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Splide('.splide').mount();
        });
    </script>
</body>
</html>