<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomTroc - Mon compte</title>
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
        <section class="myAccountSection">
            <h1>Mon compte</h1>

            <div class="myAccountTop">
                <div class="profileCard whiteCard">
                    <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                    <a class="changeAvatar" href="#">modifier</a>
                    <hr>
                    <h2 class="pseudo">Pseudo</h2>
                    <p class="memberSince">Membre depuis 1 an</p>
                    <p class="smallTitle">Bibliothèque</p>
                    <p class="library"><img src="/images/icon-library.svg" alt=""> 4 livres</p>
                </div>

                <form class="infoCard whiteCard formGrey" method="post" action="#">
                    <h2 class="infoTitle">Vos informations personnelles</h2>

                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="adresse@mail.com">

                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" value="motdepasse">

                    <label for="pseudo">Pseudo</label>
                    <input type="text" id="pseudo" name="pseudo" value="Pseudo">

                    <button class="btn btnEmpty" type="submit">Enregistrer</button>
                </form>
            </div>

            <table class="bookTable whiteCard">
                <thead>
                    <tr>
                        <th class="smallTitle">Photo</th>
                        <th class="smallTitle">Titre</th>
                        <th class="smallTitle">Auteur</th>
                        <th class="smallTitle">Description</th>
                        <th class="smallTitle">Disponibilité</th>
                        <th class="smallTitle">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                        <td><span class="tag available">disponible</span></td>
                        <td>
                            <a class="editLink" href="#">Éditer</a>
                            <a class="deleteLink" href="#">Supprimer</a>
                        </td>
                    </tr>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                        <td><span class="tag notAvailable">non dispo.</span></td>
                        <td>
                            <a class="editLink" href="#">Éditer</a>
                            <a class="deleteLink" href="#">Supprimer</a>
                        </td>
                    </tr>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                        <td><span class="tag available">disponible</span></td>
                        <td>
                            <a class="editLink" href="#">Éditer</a>
                            <a class="deleteLink" href="#">Supprimer</a>
                        </td>
                    </tr>
                    <tr>
                        <td><img src="/images/books/book-2.jpg" alt=""></td>
                        <td>Titre du livre</td>
                        <td>Auteur</td>
                        <td class="descriptionTable">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum p...</td>
                        <td><span class="tag notAvailable">non dispo.</span></td>
                        <td>
                            <a class="editLink" href="#">Éditer</a>
                            <a class="deleteLink" href="#">Supprimer</a>
                        </td>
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
