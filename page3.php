<?php
require_once 'Etudiant.php';
require_once('config.php');
session_start();
if (!isset($_SESSION['identifiant'])) {
    header('Location: index.php');
    exit;
}
$conn = getConnection();
$err = '';
$tab = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    try {
        $sql = "SELECT Nom FROM Notes WHERE isDelete = 0 AND id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $_POST['id']);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            $id = $_POST['id'];
            $sql = "UPDATE Notes SET isDelete = 1 WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0){
                if (!empty($imagePath) && file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $err = htmlspecialchars($row['Nom']) . ' a été supprimé avec succès';
            } else {
                $err = "Une erreur s'est produite lors de la suppression.";
            }
        }
    } catch (PDOException $e) {
        $err = "Une erreur s'est produite : " . $e->getMessage();
    }
}

$sql = "SELECT * FROM Notes WHERE isDelete = 0";
$stmt = $conn->query($sql);
while ($row = $stmt->fetch()) {
    $imagePath = !empty($row['picture']) ? $row['picture'] : 'default.jpg'; 
    $math = is_numeric($row['math']) ? (float)$row['math'] : 0.0;
    $info = is_numeric($row['info']) ? (float)$row['info'] : 0.0;
    $tab[] = new Etudiant($row['id'], $row['Nom'], (float)$row['math'], (float)$row['info'], $row['picture']);
}

$form = <<<_END
<div id='form'>
    <div id='err'>{$err}</div>
    <div id="table">
        <table>
            <thead>
                <th>Photo</th><th>Nom</th><th>Moyenne</th><th>Observation</th><th>Modifier</th><th>Supprimer</th><th>Imprimer</th>
            </thead>
_END;

foreach ($tab as $value) {
    $key = $value->id;
    $name = htmlspecialchars($value->name);
    $moyen = $value->calcule_moyenne();
    $obs = $value->observation();
    $imagePath = !empty($value->image) ? htmlspecialchars($value->image) : "default.jpg";

    $form .= "<tr>
                    <td><img src='{$imagePath}' alt='{$name}' width='50' height='50' style='border-radius: 5px;'></td>
                    <td>{$name}</td>
                    <td>{$moyen}</td>
                    <td>{$obs}</td>
                    <td><a href='actions.php?id={$key}' class='submit'><button>Modifier</button></a></td>
                    <td>
                        <form method='post' action='page3.php' onsubmit=\"return confirm('Voulez-vous vraiment supprimer {$name} ?');\">
                        <input type='hidden' name='id' value='{$key}'>
                        <button type='submit' class='submit'>Supprimer</button>
                        </form>
                    </td>
                    <td>
                        <form method='post' action='print.php'>
                            <input type='hidden' name='id' value='{$key}'>
                            <button type='submit' class='submit'>PDF</button>
                        </form>
                     </td>
            </tr>";
}

if (empty($tab)) {
    $form .= '<tr><td colspan="6">Aucun résultat enregistré.</td></tr>';
}

$form .= '</table></div></div>';
$mess = "<span id=\"nomm\">Bonjour</span><span id=\"pren\">" . $_SESSION['identifiant'] . "</span>";
$li = '<li><a href="page2.php"><div>Home</div></a></li><li><a href="deconnexion.php"><div>Logout</div></a></li>';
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
        <div id="resultat-container">
            <h2>Liste des étudiants</h2>
            <?php if (!empty($err)): ?>
                <div class="error"><?= $err ?></div>
            <?php endif; ?>
            <?= $form ?>
            </br>
            <a href="page2.php"><button type="button">Acceuil</button></a>
            <a href="deconnexion.php"><button type='button'>Deconnexion</button></a>
        </div>
    </main>
    <?php include ("footer.php"); ?>
</body>
</html>
