<?php
namespace App\Models;
use PDO;

class ReservationModel
{
    // Récupère les réservations en attente de traitement.
    public function findPending(string $recherche = ''): array
    {
      $pdo = Database::getInstance()->getConnexion(); // on récupere la connexion PDO dans l'objet on va le reutiliser partout pour chaque methode 
         
      if ( $recherche === ''){  
       
        //un findPending normal si aucune recherche est effectué on affiche toutes les resercation en attente de validation
       $sql = "SELECT *
                FROM reservations r
                JOIN users u ON r.user_id = u.user_id
                JOIN bikes b ON r.bike_id = b.bike_id
                WHERE r.status = 'pending'/* ne prend que les reservation en attente */
                ORDER BY r.start_date ASC"; /* de la plus proche a la plus lointaine */

        return $pdo->query($sql)->fetchAll();
    
    }
             // Si une recherche est effectuée on affiche les réservations en attente correspondant au numéro, au prénom, au nom ou à l’immatriculation.
            $sql = "SELECT *
            FROM reservations r
            JOIN users u ON r.user_id = u.user_id
            JOIN bikes b ON r.bike_id = b.bike_id
            WHERE r.status = 'pending'
            AND (r.res_num LIKE :numero
            OR u.firstname LIKE :prenom
            OR u.lastname LIKE :nom
            OR b.registration_number LIKE :velo)
            ORDER BY r.start_date ASC";

            $stmt = $pdo->prepare($sql);

            $mot = '%' . $recherche . '%';

            $stmt->bindValue(':numero', $mot, PDO::PARAM_STR);
            $stmt->bindValue(':prenom', $mot, PDO::PARAM_STR);
            $stmt->bindValue(':nom', $mot, PDO::PARAM_STR);
            $stmt->bindValue(':velo', $mot, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetchAll();
}   


      

    // Récupère toutes les réservations pour l'administrateur.
    public function findAll(string $recherche = ''): array
    {
          $pdo = Database::getInstance()->getConnexion();
         // Si aucune recherche n'est effectuée.
    if ($recherche === '') {

        // le findall normal si aucune recherche est éffectué on affiche 
        $sql = "SELECT *
                FROM reservations r
                JOIN users u 
                ON r.user_id = u.user_id
                JOIN bikes b 
                ON r.bike_id = b.bike_id
                ORDER BY r.start_date ASC";

        return $pdo->query($sql)->fetchAll();
    }

    //pareil qu'au finPending() si une recherche est effectué on affiche les réservations correspondant au numéro, au prénom, au nom ou à l’immatriculation.
    // Les tables sont reliées grâce aux identifiants de l’utilisateur et du vélo.

            $sql = "SELECT *
            FROM reservations r
            JOIN users u 
            ON r.user_id = u.user_id
            JOIN bikes b 
            ON r.bike_id = b.bike_id
            WHERE r.res_num LIKE :numero
            OR u.firstname LIKE :prenom
            OR u.lastname LIKE :nom
            OR b.registration_number LIKE :velo";

             $stmt = $pdo->prepare($sql);

            $mot = '%' . $recherche . '%';// Ajoute des jokers pour rechercher le texte n’importe où.

    $stmt->bindValue(':numero', $mot, PDO::PARAM_STR);
    $stmt->bindValue(':prenom', $mot, PDO::PARAM_STR);
    $stmt->bindValue(':nom', $mot, PDO::PARAM_STR);
    $stmt->bindValue(':velo', $mot, PDO::PARAM_STR);

    $stmt->execute();

    return $stmt->fetchAll();
    }



    // Enregistre une nouvelle réservation.
    public function create(int $userId, int $bikeId, string $startDate, string $endDate){
        // On récupère la connexion PDO.
        $pdo = Database::getInstance()->getConnexion();

        // On vérifie que le vélo est disponible.
        $sql = "SELECT bike_id FROM bikes WHERE bike_id = :bike_id AND availability = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
        $stmt->execute();

        // Si le vélo n'est pas disponible, on arrête.
        if (!$stmt->fetch()) {
        return false;
        }

        // On vérifie si le vélo est déjà réservé sur cette période.
        $sql = "SELECT 1 
        FROM reservations
        WHERE bike_id = :bike_id
        AND status = 'accepted' /* si le status est accepté alors le vélo est reservé  */
        AND start_date < :end_date /* la réservation deja en cours commence avant la fin de la période demandée. */
        AND end_date > :start_date"; /*si la réservation  se termine après le debut de la période demandée. */
        /* si une réservation deja en place se termine au moment où la nouvelle commence il n'y a pas de probleme*/

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
        $stmt->bindValue(':end_date', $endDate, PDO::PARAM_STR);
        $stmt->bindValue(':start_date', $startDate, PDO::PARAM_STR);
        $stmt->execute();

        // Si fetch me retourne une ligne alors une réservations est deja faite donc on renvoie false sur la nvl reservation 
        if ($stmt->fetch() ) {
            return false;
        }

        // On ajoute la nouvelle réservation.
        $sql = "INSERT INTO reservations (user_id, bike_id, start_date, end_date, status)
        VALUES (:user_id, :bike_id, :start_date, :end_date, 'pending')" ;// on attends que la reservation soit accepté par quelqun 

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $startDate, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $endDate, PDO::PARAM_STR);
        $stmt->execute();

        // On récupère le numéro unique de la réservation.
        return (int) $pdo->lastInsertId();
    }


    // Modifie le statut d'une réservation.
    public function updateStatus(int $resNum, string $status): bool
    {
        // On vérifie que le statut demandé est autorisé.
        if ($status !== 'accepted' && $status !== 'rejected') {
            return false;
        }

        $pdo = Database::getInstance()->getConnexion();

        $sql = "UPDATE reservations
                SET status = :status
                WHERE res_num = :res_num AND status = 'pending'";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':res_num', $resNum, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0; //on vérifie qu'au moins une ligne a été changer avec rowcount()
    }

    // Supprime une réservation grâce à son numéro.
    public function delete(int $resNum): bool
    {
        $pdo = Database::getInstance()->getConnexion();

        $sql = 'DELETE FROM reservations WHERE res_num = :res_num';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':res_num', $resNum, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0; // on vérifie qu'au moins une ligne a été delete avec rowcount()
    }
}

