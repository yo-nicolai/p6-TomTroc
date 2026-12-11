<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomTroc - Titre du livre</title>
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
                <li><a class="active" href="#">Nos livres à l’échange</a></li>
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
                    <a href="#">
                        <img src="/images/icon-account.svg" alt="">
                        Mon compte
                    </a>
                </li>
                <li><a href="#">Connexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <p class="breadcrumb"><a href="#">Nos livres</a> > Titre du livre</p>

        <section class="detailBookSection">
            <div class="detailBookPicture">
                <img src="/images/books/book-2.jpg" alt="">
            </div>

            <div class="detailBookText">
                <h1>Titre du livre</h1>
                <p class="authorBook">par Auteur</p>

                <hr>

                <h2 class="smallTitle">Description</h2>
                <div class="descriptionBook">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam, voluptatum. Officiis
                        dolorum quae, praesentium nesciunt ipsa, molestias dicta accusantium architecto illum fugit
                        reiciendis incidunt?</p>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores ducimus sequi, nostrum
                        repudiandae impedit minus vitae corporis quasi laborum, aperiam voluptas quibusdam magni
                        ratione.</p>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ea eaque nisi quos sunt.</p>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat, nam? Laudantium
                        perspiciatis cupiditate minima, temporibus odit atque ipsam fugiat quas eos voluptatem soluta
                        sapiente!</p>
                </div>

                <h2 class="smallTitle">Propriétaire</h2>
                <a class="ownerBook" href="#">
                    <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                    Jack
                </a>

                <a class="btn btnFull" href="#">Envoyer un message</a>
            </div>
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