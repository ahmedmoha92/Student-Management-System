<?php
require_once('Etudiant.php');
require_once('config.php');
session_start();
if (!isset($_SESSION['identifiant'])) {
    header('Location: index.php');
    exit;
}
$modifier = '';
$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : header('Location: page3.php'));
$sql = "SELECT * FROM Notes where id =:id ";
$conn = getConnection();
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$result) {
    header('Location: page3.php');
    exit;
}
$etudiant = new Etudiant($result['id'], $result['Nom'], $result['math'], $result['info'], $result['picture']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['etudiant'])) {
        $modifier = $etudiant->name . " a été modifier avec success par " . $_POST['etudiant'];
        $etudiant->name = $_POST['etudiant'];
    } else if ((!empty($_POST['math']) || !empty($_POST['info']))) {
        $modifier = $etudiant->name . " a été modifier avec success";
    } else {
        header('Location: page3.php');
        exit;
    }
    $etudiant->math = empty($_POST['math']) ? $etudiant->math : $_POST['math'];
    $etudiant->info = empty($_POST['info']) ? $etudiant->info : $_POST['info'];
}
$name = $etudiant->name;
$math = $etudiant->math;
$info = $etudiant->info;
$sql = "UPDATE Notes SET Nom=:nom, math=:math,info=:info where id =:id ";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->bindParam(':nom', $name);
$stmt->bindParam(':math', $math);
$stmt->bindParam(':info', $info);
$stmt->execute();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page 2 - Résultat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include ("header.php"); ?>
    <main>
        <form action="actions.php" method="POST">
            <label for="etudiant">Etudiant :</label>
            <input type="hidden" id="id" name="id" value="<?= $id ?>" required>
            <input type="text" id="etudiant" name="etudiant" value="<?= $name ?>" required>

            <label for="math">Math :</label>
            <input type="number" id="math" name="math" min="1" max="20" value="<?= $math ?>" required>

            <label for="info">Informatique :</label>
            <input type="number" id="info" name="info" min="1" max="20" value="<?= $info ?>"required>
            
            <button type="submit" name="modifier">Modifier</button>
            <a href="page3.php"><button type='button'>Affichage</button></a>
        </form>
    </main>
    <?php include ("footer.php"); ?>
</body>
</html>
