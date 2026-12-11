<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomTroc - Messagerie</title>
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
                    <a class="active" href="#">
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
        <section class="messagesSection">
            <div class="conversationList">
                <h1>Messagerie</h1>
                <ul>
                    <li class="conversation conversationActive">
                        <a href="#">
                            <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                            <div class="conversationText">
                                <p class="conversationName">Pseudo <span>15:43</span></p>
                                <p class="conversationPreview">Lorem ipsum dolor sit amet,...</p>
                            </div>
                        </a>
                    </li>
                    <li class="conversation">
                        <a href="#">
                            <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                            <div class="conversationText">
                                <p class="conversationName">Pseudo <span>20.08</span></p>
                                <p class="conversationPreview">Lorem ipsum dolor sit amet,...</p>
                            </div>
                        </a>
                    </li>
                    <li class="conversation">
                        <a href="#">
                            <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                            <div class="conversationText">
                                <p class="conversationName">Pseudo <span>15.08</span></p>
                                <p class="conversationPreview">Lorem ipsum dolor sit amet,...</p>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="chat">
                <div class="chatHeader">
                    <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                    <p>Pseudo</p>
                </div>

                <div class="chatMessages">
                    <div class="message myMessage">
                        <p class="messageDate">21.08 15:44</p>
                        <p class="messageText">Lorem ipsum dolor sit amet, consectetur .adipiscing elit, sed do eiusmod
                            tempor</p>
                    </div>
                    <div class="message otherMessage">
                        <p class="messageDate">
                            <img class="avatar" src="/images/avatars/avatar-1.jpg" alt="">
                            21.08 15:48
                        </p>
                        <p class="messageText">Lorem ipsum dolor sit amet, consectetur .adipiscing elit, sed do eiusmod
                            tempor</p>
                    </div>
                </div>

                <form class="sendMessage" method="post" action="#">
                    <input type="text" name="content" placeholder="Tapez votre message ici"
                        aria-label="Votre message">
                    <button class="btn btnFull" type="submit">Envoyer</button>
                </form>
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
