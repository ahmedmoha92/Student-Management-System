<?php
function getConnection(){
    $host = 'localhost';
    $dbname = 'atelier5';
    $user = 'root';
    $password = '';

    try {
        $connexion = new PDO("mysql:host=$host", $user, $password);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connexion->exec("CREATE DATABASE IF NOT EXISTS $dbname");
        $connexion->exec("USE $dbname");
        $connexion->exec("CREATE TABLE IF NOT EXISTS Credentiels (
            id INT AUTO_INCREMENT PRIMARY KEY ,
            Nom VARCHAR(20) NOT NULL,
            Pass VARCHAR(255) NOT NULL
        )");
        $connexion->exec("CREATE TABLE IF NOT EXISTS Notes (
            id INT(11) AUTO_INCREMENT PRIMARY KEY ,
            Nom VARCHAR(20) NOT NULL,
            math FLOAT DEFAULT 0,
            info FLOAT DEFAULT 0,
            picture VARCHAR(255) DEFAULT NULL,
            isDelete TINYINT(1) default 0
        )");
        $stmt = $connexion->query("SHOW COLUMNS FROM Notes LIKE 'image'");
        $hashed_pass = password_hash('123456', PASSWORD_BCRYPT);
        $nom = 'admin';
        $sql = "INSERT INTO Credentiels (Nom, Pass) 
                SELECT :nom, :pass FROM DUAL 
                WHERE NOT EXISTS (SELECT 1 FROM Credentiels WHERE NOM = :nom)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':pass', $hashed_pass);
        $stmt->execute();  
        return $connexion;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
?>