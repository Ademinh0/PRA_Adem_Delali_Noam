<?php
namespace App\Controllers;

// login(), logout(), tableauDeBord , session_destroy()

use App\Models\UserModel;

class UserController
{
    public function login(): void
    {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'] ?? '';
            $motDePasse = $_POST['password'] ?? '';

            $userModel = new UserModel();
            $user = $userModel->findByLogin($login);
            // On stocke dans la session les informations de la personne connectée pour éviter la reconnexion au changement de page.
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['login']   = $user['login'];
                $_SESSION['role']    = $user['role'];

                // On stocke également le prénom et le nom pour les afficher dans la page acceuil .
                $_SESSION['firstname'] = $user['firstname'];
                $_SESSION['lastname'] = $user['lastname'];

            // Seuls les employés et les administrateurs peuvent accéder au tableau de bord.
            // On vérifie le mot de passe avec password_verify().
           if ( $user && password_verify($motDePasse, $user['password'])) {
                

                // Si c'est un user( client ), on retourne à l'accueil.
                if ($user['role'] === 'user') {

                header('Location: index.php?page=bikes');

                } else {
    // Sinon, on ouvre le tableau de bord.
    header('Location: index.php?page=admin/reservations');

}

            exit;
            }}

            // on charge la vue 
            render(
            'users/login',
            [
                'erreur' => $erreur,
                'title' => 'Connexion'
            ]
            );
        } 
    
    
    public function logout(): void
    {
        // On vide les informations de session.
        $_SESSION = [];

        // On détruit la session.
        session_destroy();

        header('Location: index.php?page=login');
        exit;
    }


// Affiche la liste des comptes utilisateurs.
public function index(): void
{
    // Seuls les employés et les administrateurs peuvent consulter les comptes.
    exigerEmploye();

    $userModel = new UserModel();
    $users = $userModel->findAll();

    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']); // en le supprimant de la session on ne le fais afficher qu'1 seule fois 

    render(
        'users/index',
        [
            'users' => $users,
            'message' => $message,
            'title' => 'Gestion des comptes'
        ]
    );
}

// Supprimer un compte utilisateur.
public function delete(): void
{
    // seulement un admin peut supprimer un compte.
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: index.php?page=admin/comptes');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $userId = (int) ($_POST['user_id'] ?? 0);

        // On empêche l'administrateur de supprimer son propre compte.
        if ($userId <= 0 || $userId === (int) $_SESSION['user_id']) {

            $_SESSION['message'] = 'Ce compte ne peut pas être supprimé.';

        } else {

            $userModel = new UserModel();

            if ($userModel->delete($userId)) {
                $_SESSION['message'] = 'Compte et réservations associées supprimés.';
            } else {
                $_SESSION['message'] = 'Compte introuvable.';
            }
        }
    }

    header('Location: index.php?page=admin/comptes');
    exit;
}

}
