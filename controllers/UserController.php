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
}
