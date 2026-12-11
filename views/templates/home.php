<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomTroc</title>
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
                <li><a class="active" href="#">Accueil</a></li>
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
        <section class="hero">
            <div class="heroText">
                <h1>Rejoignez nos lecteurs passionnés</h1>
                <p>Donnez une nouvelle vie à vos livres en les échangeant avec d'autres amoureux de la lecture. Nous
                    croyons en la magie du partage de connaissances et d'histoires à travers les livres.</p>
                <a class="btn btnFull" href="#">Découvrir</a>
            </div>
            <figure class="heroPicture">
                <img src="/images/hero.jpg" alt="Un libraire lisant au milieu de piles de livres">
                <figcaption>Hamza</figcaption>
            </figure>
        </section>

        <section class="lastAddBooksSection">
            <h2>Les derniers livres ajoutés</h2>
            <div class="bookList">
                <article class="bookCard">
                    <a href="#">
                        <img src="/images/books/book-1.jpg" alt="">
                        <h3 class="titleBook">Titre du livre</h3>
                        <p class="author">Auteur</p>
                        <p class="sellBy">Vendu par :</p>
                    </a>
                </article>
                <article class="bookCard">
                    <a href="#">
                        <img src="/images/books/book-2.jpg" alt="">
                        <h3 class="titleBook">Titre du livre</h3>
                        <p class="author">Auteur</p>
                        <p class="sellBy">Vendu par :</p>
                    </a>
                </article>
                <article class="bookCard">
                    <a href="#">
                        <img src="/images/books/book-3.jpg" alt="">
                        <h3 class="titleBook">Titre du livre</h3>
                        <p class="author">Auteur</p>
                        <p class="sellBy">Vendu par :</p>
                    </a>
                </article>
                <article class="bookCard">
                    <a href="#">
                        <img src="/images/books/book-4.jpg" alt="">
                        <h3 class="titleBook">Titre du livre</h3>
                        <p class="author">Auteur</p>
                        <p class="sellBy">Vendu par :</p>
                    </a>
                </article>
            </div>
            <a class="btn btnFull" href="#">Voir tous les livres</a>
        </section>

        <section class="howDoesItWorkSection">
            <h2>Comment ça marche ?</h2>
            <p>Échanger des livres avec TomTroc c’est simple et amusant ! Suivez ces étapes pour commencer :</p>
            <ol class="howDoesItWork">
                <li class="howDoesItWorkCard">Inscrivez-vous gratuitement sur notre plateforme.</li>
                <li class="howDoesItWorkCard">Ajoutez les livres que vous souhaitez échanger à votre profil.</li>
                <li class="howDoesItWorkCard">Parcourez les livres disponibles chez d'autres membres.</li>
                <li class="howDoesItWorkCard">Proposez un échange et discutez avec d'autres passionnés de lecture.</li>
            </ol>
            <a class="btn btnEmpty" href="#">Voir tous les livres</a>
        </section>

        <div class="bannerPicture">
            <img src="/images/banner.jpg" alt="">
        </div>

        <section class="ourValues">
            <h2>Nos valeurs</h2>
            <p>Chez Tom Troc, nous mettons l'accent sur le partage, la découverte et la communauté. Nos valeurs sont
                ancrées dans notre passion pour les livres et notre désir de créer des liens entre les lecteurs. Nous
                croyons en la puissance des histoires pour rassembler les gens et inspirer des conversations
                enrichissantes.</p>
            <p>Notre association a été fondée avec une conviction profonde : chaque livre mérite d'être lu et partagé.
            </p>
            <p>Nous sommes passionnés par la création d'une plateforme conviviale qui permet aux lecteurs de se
                connecter, de partager leurs découvertes littéraires et d'échanger des livres qui attendent patiemment
                sur les étagères.</p>
            <div class="ourValuesSignature">
                <p>L’équipe Tom Troc</p>
                <img src="/images/heart.png" alt="">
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
