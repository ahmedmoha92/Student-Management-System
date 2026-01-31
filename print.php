<?php
session_start();
require_once('Etudiant.php');
require_once('config.php');
if (!isset($_SESSION['identifiant'])){
    header('Location: index.php');
    exit;
}
$date=date("d F Y");
$conn = getConnection();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $sql = "SELECT * FROM Notes WHERE id = :id AND isDelete = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $_POST['id']);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $etudiant = new Etudiant($result['id'], $result['Nom'], $result['math'], $result['info'], $result['picture']);
        $etudiant->imprimer();
        header('Location: page3.php');
        exit;
    } else {
        echo "Pas d'etudiants.";
    }
}
?>