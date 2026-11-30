// point d'entrée avec match()
'/' => $homeController->index(),
'/login'  => $userController->login(),
'/logout' => $userController->logout(),
<?php 

require __DIR__ . '/../vendor/autoload.php';
use App\Controllers\UserController;
use App\Controllers\HomeController;

session_start();

$userController = new UserController();
$homeController = new HomeController();

$url = $_SERVER['REQUEST_URI'];

match ($url) {
    $url        => $homeController->index(), // $url TEMPORAIRE : REQUEST_URI retourne le chemin complet du projet. Si on mets juste '/' on à une erreur de chemin
    '/login'              => $userController->login(),
    '/logout'             => $userController->logout(),
    '/admin/reservations' => $userController->tableauDeBord(),
    // default               => $userController->page404()
};


