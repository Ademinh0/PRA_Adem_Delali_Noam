<?php
namespace App\Models;
use PDO;
use PDOException;


class BikeModel
{
    // renvoie true si le vélo est enregistré, false si l'immatriculation existe déjà
    public function create(string $immatriculation, int $disponible, string $photo): bool
    {
        $pdo = Database::getInstance()->getConnexion();
        
        // Test pour vérifier la base utilisée par PHP.
$test = $pdo->query("
    SELECT
        DATABASE() AS base,
        @@port AS port,
        COUNT(*) AS nombre
    FROM bikes
    WHERE availability = 1
")->fetch();

echo '<pre>';
var_dump($test);
echo '</pre>';
exit;

        $sql = 'INSERT INTO bikes (registration_number, availability, photo)
                VALUES (:immatriculation, :disponible, :photo)';
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->bindValue(':immatriculation', $immatriculation, PDO::PARAM_STR);
            $stmt->bindValue(':disponible', $disponible, PDO::PARAM_INT);
            $stmt->bindValue(':photo', $photo, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
        
    }

// Récupère tous les vélos disponibles dans la base de données.
public function findAvailable(): array
{
    $pdo = Database::getInstance()->getConnexion();
    $sql = "SELECT * FROM bikes WHERE availability = 1"; // le 1 represénte true et le 0 false 
    return $pdo->query($sql)->fetchAll();
}

}