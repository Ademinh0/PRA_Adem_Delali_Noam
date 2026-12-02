<?php
namespace App\Controllers;
use App\Models\BikeModel;
use App\Models\ReservationModel;

class ReservationController
{
    public function index(): void
    {
        exigerEmploye();

        $reservationModel = new ReservationModel();
        $recherche = $_GET['recherche'] ?? '';

        // L'administrateur voit toutes les réservations.
        // L'employé voit uniquement les réservations en attente.
        if ($_SESSION['role'] === 'admin') {
            $reservations = $reservationModel->findAll($recherche);
        } else {
            $reservations = $reservationModel->findPending($recherche);
        }

        // Récupération du message après une action.
        $message = $_SESSION['message'] ?? '';
        // puis on le supprime pour qu'il se n'affiche qu'une seule fois 
        unset($_SESSION['message']);

        render(
            'reservations/liste',
            [
                'reservations' => $reservations,
                'message' => $message,
                'title' => 'Réservations',
                'recherche' => $recherche
            ]
        );
    }


    // Affiche le formulaire et enregistre une réservation.
    public function create(): void
    {
        // On vérifie que l'utilisateur est connecté.
        exigerConnexion();

        // On récupère les vélos disponibles.
        $bikeModel = new BikeModel();
        $velos = $bikeModel->findAvailable();

        // On récupère les informations du formulaire.
        $erreur = '';// message d'erreur qu'on réutilisera plus tard

        $bikeId = $_POST['bike_id'] ?? $_GET['bike_id'] ?? 0; 
        // je rajoute $_GET comme ca on peut récuperer le vélo choisi depuis l'accueil avec son ID meme avant l'envoi du formulaire.

        $startInput = $_POST['start_date'] ?? ''; // recuperer depuis le forumalaire
        $endInput = $_POST['end_date'] ?? ''; // recuperer depuis le forumalaire

        // On vérifie si le formulaire a été envoyé.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // On transforme les dates en nombres pour pouvoir les comparer.
            $startDate = strtotime($startInput);
            $endDate = strtotime($endInput);

            // On vérifie que les dates sont correctes.
            if ( $bikeId <= 0 || $startDate === false || $endDate === false || date('Y-m-d\TH:i', $startDate) !== $startInput || date('Y-m-d\TH:i', $endDate) !== $endInput){
            $erreur = 'Choisissez un vélo et des dates valides.';
            }

            // La date de début ne doit pas être dans le passé.
            elseif ($startDate <= time()) {
            $erreur = 'Veuillez choisir une date de début valide.';
            }

            // La date de fin doit être après la date de début.
            elseif ($endDate <= $startDate) {
            $erreur = 'Veuillez choisir une date de fin valide.';
            }

            else {

                // On récupère l'identifiant de l'utilisateur connecté.
                $userId = (int) $_SESSION['user_id'];

                // On demande au modèle d'enregistrer la réservation.
                $reservationModel = new ReservationModel();

                //
                $reservationId = $reservationModel->create( $userId, $bikeId, date('Y-m-d H:i:s', $startDate), date('Y-m-d H:i:s', $endDate));

                // Si false est retourné, le vélo n'est pas disponible.
                if ($reservationId === false) {
                    $erreur = 'Ce vélo est déjà réservé sur cette période.';
                } else {
                    // On conserve le numéro pour l'afficher sur le message de confirmation dans la view
                    $_SESSION['reservation_confirmation'] = $reservationId;
                    // On redirige vers la page de confirmation.
                    header('Location: index.php?page=reservation/confirmation');
                    exit;
                }
            }
        }

        // On affiche le formulaire avec les informations nécessaires.
        render(
            'reservations/form',
            [
                'velos' => $velos,
                'bikeId' => $bikeId,
                'startInput' => $startInput,
                'endInput' => $endInput,
                'erreur' => $erreur,
                'minimumDate' => date('Y-m-d\TH:i'),
                'title' => 'Réserver un vélo'
            ]
        );
    }

    // Affiche la confirmation de réservation.
    public function confirmation(): void
    {
        // On vérifie que l'utilisateur est connecté.
        exigerConnexion();

        // On récupère le numéro de réservation enregistré dans la session.
        $reservationId = $_SESSION['reservation_confirmation'] ?? null;

        // Si aucune réservation n'existe, on retourne à l'accueil.
        if (!$reservationId) {

            header('Location: index.php?page=bikes');
            exit;
        }

        // On affiche la page de confirmation.
        render(
            'reservations/confirmation',
            [
                'reservationId' => $reservationId,
                'title' => 'Confirmation de réservation'
            ]
        );
    }


    // Valider ou refuser une réservation.
    public function traiter(): void
    {
        exigerEmploye();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $resNum = $_POST['res_num'] ?? 0;
            $status = $_POST['status'] ?? '';

            $reservationModel = new ReservationModel();

            if ($resNum > 0 && $reservationModel->updateStatus($resNum, $status)) {

                if ($status === 'accepted') {
                    $_SESSION['message'] = 'Réservation validée.';
                } else {
                    $_SESSION['message'] = 'Réservation refusée.';
                }

            } else {
                $_SESSION['message'] = 'Impossible de modifier cette réservation.';
            }
        }

        header('Location: index.php?page=admin/reservations');
        exit;
    }

    // il n'y a que l'administrateur peut supprimer une réservation.
    public function supprimer(): void
    {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=admin/reservations');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $resNum = $_POST['res_num'] ?? 0;

            $reservationModel = new ReservationModel();

            if ($resNum > 0 && $reservationModel->delete($resNum)) {
                $_SESSION['message'] = 'Réservation supprimée.';
            } else {
                $_SESSION['message'] = 'Impossible de supprimer cette réservation.';
            }
        }

        header('Location: index.php?page=admin/reservations');
        exit;

        
    }
}
