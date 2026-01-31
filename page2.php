<?php
session_start();
require_once('config.php');

if (!isset($_SESSION['identifiant'])) {
    header('Location: index.php');
    exit;
}

$conn = getConnection();
$ajout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = ($_POST['etudiant']);
    $math = ($_POST['math']);
    $info = ($_POST['info']);

    $sql = "SELECT * FROM Notes WHERE Nom = :nom AND isDelete = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nom', $name);
    $stmt->execute();
    $row = $stmt->fetch();

    if ($row) {
        $ajout = "$name existe déjà.";
    } else {
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'];
            $fileName = $_FILES['image']['name'];
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileSize = $_FILES['image']['size'];
            $fileType = mime_content_type($fileTmpPath);
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (!array_key_exists($extension, $allowed) || !in_array($fileType, $allowed)) {
                $ajout = "Format de fichier non autorisé.";
            } elseif ($fileSize > 2 * 1024 * 1024) { // 2MB max
                $ajout = "Le fichier est trop volumineux.";
            } else {
                $imagePath = "uploads/" . uniqid() . "." . $extension;
                move_uploaded_file($fileTmpPath, $imagePath);
            }
        }

        $sql = "INSERT INTO Notes (Nom, math, info, picture) VALUES (:nom, :math, :info, :picture)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nom', $name);
        $stmt->bindParam(':math', $math);
        $stmt->bindParam(':info', $info);
        $stmt->bindParam(':picture', $imagePath);
        $stmt->execute();

        $ajout = "$name a été ajouté avec succès.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'un étudiant</title>
    <link rel="stylesheet" href="style.css">
    <style>
        <?php include("style.css"); ?>
    </style>
</head>
<body>
    <?php include("header.php"); ?>
    <main>
        <h2>Ajouter un étudiant</h2>
        <form action="page2.php" method="POST" enctype="multipart/form-data">
            <label for="etudiant">Étudiant :</label>
            <input type="text" id="etudiant" name="etudiant" required>

            <label for="maths">Math :</label>
            <input type="number" id="maths" name="math" min="1" max="20" required>

            <label for="informatique">Informatique :</label>
            <input type="number" id="informatique" name="info" min="1" max="20" required>

            <label for="image">Photo de l'étudiant :</label>
            <input type="file" id="image" name="image" accept="image/jpeg, image/png, image/gif">

            <button type="submit" name="ajouter">Ajouter</button>
        </form>
        
        <p><?php echo $ajout; ?></p>

        <form action="page3.php" method="POST">
            <button type="submit" name="afficher">Afficher les étudiants</button>
        </form>
        <form action="deconnexion.php" method="POST">
            <button type="submit" name="deconnexion">Déconnexion</button>
        </form>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>
