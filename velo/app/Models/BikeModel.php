<?php
namespace App\Models;
use PDO;



class BikeModel
{
    // renvoie true si le vélo est enregistré, false si l'immatriculation existe déjà
    public function create(string $immatriculation, int $disponible, string $photo): bool
    {
        $pdo = Database::getInstance()->getConnexion();
        $sql = 'INSERT INTO bikes (registration_number, availability, photo)
                VALUES (:immatriculation, :disponible, :photo)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':immatriculation', $immatriculation, PDO::PARAM_STR);
        $stmt->bindValue(':disponible', $disponible, PDO::PARAM_INT);
        $stmt->bindValue(':photo', $photo, PDO::PARAM_STR);
        return $stmt->execute();
    }

// Récupère tous les vélos disponibles dans la base de données.
public function findAvailable(): array
{
    $pdo = Database::getInstance()->getConnexion();
    $sql = "SELECT * FROM bikes WHERE availability = 1"; // le 1 represénte true et le 0 false 
    return $pdo->query($sql)->fetchAll();
}

}