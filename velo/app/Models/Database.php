<?php
namespace App\Models;
// singleton PDO 
use PDO;
use PDOException;
 
    class Database{
        private static ?Database $instance = null;
        private PDO $connexion;
 
        private function __construct()
        {
            $host = "127.0.0.1";
            $dbname = "velo";
            $user = "root";
            $pass = "root";
            $charset = "utf8mb4";
            $port = "3306";
 
            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset;port=$port";
            $this->connexion = new PDO($dsn, $user, $pass,[
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }
 
        //le singleton qui permet de récuperer tout le temps la connexion  
        public static function getInstance():Database
        {
            if (self::$instance===null){
                self::$instance = new self();
            }
            return self::$instance;
        }
                public function getConnexion():PDO
        {
            return $this->connexion;
        }
        
    }
   /* Validation réussi je le garde en cas de beug 
    try {
        $db = Database::getInstance();
        $connexion = $db->getConnexion();
    } catch (PDOException $e) {
        echo "erreur : " . $e->getMessage();
    } */ 