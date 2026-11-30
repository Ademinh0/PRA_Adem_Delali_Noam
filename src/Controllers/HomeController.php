<?php
// Dans cette page : HomeController avec la méthode index, affiche la page d'accueil avec un titre.

namespace App\Controllers;

require_once __DIR__ . "/../Helper/fonction.php";

class HomeController
{
    public function index(): void
    {
        render('home', ['title'=>'Accueil']);
    }
}