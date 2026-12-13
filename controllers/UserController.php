<?php

/**
 * Contrôleur de la partie utilisateur
 */

class UserController
{
    public function showRegister(): void
    {
        $view = new View("Inscription");
        $view->render("register");
    }

    /**
     * Traite le formulaire d'inscription.
     * @return void
     */
    public function register(): void
    {
        $pseudo = Utils::request('pseudo');
        $email = Utils::request('email');
        $password = Utils::request('password');

        if (empty($pseudo) || empty($email) || empty($password)) {
            $view = new View('Inscription');
            $view->render('register', ['errorMessage' => 'Tous les champs sont obligatoires.']);
            return;
        }

        $userManager = new UserManager();

        if ($userManager->getUserByEmail($email) !== null) {
            $view = new View('Inscription');
            $view->render('register', ['errorMessage' => 'Un compte existe déjà pour cet email.']);
            return;
        }

        if ($userManager->getUserByPseudo($pseudo) !== null) {
            $view = new View('Inscription');
            $view->render('register', ['errorMessage' => 'Le pseudo n\'est pas disponible.']);
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $user = new User();
        $user->setPseudo($pseudo);
        $user->setEmail($email);
        $user->setPassword($hashedPassword);

        $userManager->createUser($user);

        Utils::redirect('showRegister');
    }
}
