<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomTroc - Modifier un livre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <header class="header">
        <nav class="nav">
            <a class="logo" href="#">
                <img src="/images/logo.png" alt="Tom Troc">
            </a>
            <ul class="navLeft">
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Nos livres à l’échange</a></li>
            </ul>
            <ul class="navRight">
                <li>
                    <a href="#">
                        <img src="/images/icon-message.svg" alt="">
                        Messagerie
                        <span class="badge">1</span>
                    </a>
                </li>
                <li>
                    <a class="active" href="#">
                        <img src="/images/icon-account.svg" alt="">
                        Mon compte
                    </a>
                </li>
                <li><a href="#">Connexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="editBookSection">
            <a class="backLink" href="#">← retour</a>
            <h1>Modifier les informations</h1>

            <form class="editBookCard whiteCard formGrey" method="post" action="#">
                <div class="editBookPicture">
                    <p class="labelPicture">Photo</p>
                    <img src="/images/books/book-2.jpg" alt="">
                    <a href="#">Modifier la photo</a>
                </div>

                <div class="editBookFields">
                    <label for="title">Titre</label>
                    <input type="text" id="title" name="title" value="Titre du livre">

                    <label for="author">Auteur</label>
                    <input type="text" id="author" name="author" value="Auteur">

                    <label for="description">Commentaire</label>
                    <textarea id="description" name="description" rows="14">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                         Natus libero harum deserunt corporis magnam nihil tempore minima, nam obcaecati ducimus accusantium illo,
                          laboriosam nesciunt nostrum et. Iusto aperiam rerum nobis! Lorem ipsum dolor sit amet consectetur adipisicing elit.
                           Earum, voluptatum numquam magnam iusto assumenda temporibus animi labore beatae repudiandae, officia,
                            doloremque porro. Adipisci ab illo aut, ipsum et fuga delectus. </textarea>

                    <label for="available">Disponibilité</label>
                    <select id="available" name="available">
                        <option value="1">disponible</option>
                        <option value="0">non dispo.</option>
                    </select>

                    <button class="btn btnFull" type="submit">Valider</button>
                </div>
            </form>
        </section>
    </main>

    <footer class="footer">
        <ul>
            <li><a href="#">Politique de confidentialité</a></li>
            <li><a href="#">Mentions légales</a></li>
            <li>Tom Troc©</li>
            <li><img src="/images/logo-small.png" alt=""></li>
        </ul>
    </footer>
</body>

</html>