<section class="connectionSection">
    <div class="connectionText">
        <h1>Inscription</h1>
        <form class="connectionForm" method="post" action="index.php?action=register">
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" required>

            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>

            <button class="btn btnFull" type="submit">S’inscrire</button>
        </form>
        <?php if (!empty($errorMessage)) : ?>
            <p class="error"><?= $errorMessage ?></p>
        <?php endif; ?>
        <p class="connectionLink">Déjà inscrit ? <a href="#">Connectez-vous</a></p>
    </div>
    <div class="connectionPicture">
        <img src="/images/library.jpg" alt="">
    </div>
</section>