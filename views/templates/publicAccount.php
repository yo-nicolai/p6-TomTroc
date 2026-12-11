<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomTroc - Profil de Pseudo</title>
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
        <section class="publicAccountSection">
            <div class="profileCard whiteCard">
                <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                <hr>
                <h1 class="pseudo">Pseudo</h1>
                <p class="memberSince">Membre depuis 1 an</p>
                <p class="smallTitle">Bibliothèque</p>
                <p class="library"><img src="/images/icon-library.svg" alt=""> 4 livres</p>
                <a class="btn btnEmpty" href="#">Écrire un message</a>
            </div>

            <table class="bookTable whiteCard">
                <thead>
                    <tr>
                        <th class="smallTitle">Photo</th>
                        <th class="smallTitle">Titre</th>
                        <th class="smallTitle">Auteur</th>
                        <th class="smallTitle">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                    </tr>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                    </tr>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                    </tr>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                    </tr>
                </tbody>
            </table>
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
