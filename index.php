<?php
require_once('config.php');
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $identifiant = $_POST['identifiant'];
        $password = $_POST['password'];
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT * FROM Credentiels WHERE Nom = :identifiant");
        $stmt->bindParam(':identifiant', $identifiant);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['Pass'])) {
            $_SESSION['identifiant'] = $identifiant;
            header('Location: page2.php');
            exit(); 
        } else {
            $errorMessage = "Le mot de passe ou l'identifiant est incorrect";
        }
    } catch (PDOException $e) {
        $errorMessage = "Opps !! Une erreur s'est produite : " . $e->getMessage();
    }
}
?>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page 1 - Validation</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include ("header.php"); ?>
    <main>
        <?php if (isset($errorMessage)): ?>
            <div class="error"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        <form action="index.php" method="POST">
            <label for="identifiant">Identifiant :</label>
            <input type="text" id="identifiant" name="identifiant" required>
            
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Valider</button>
        </form>
    </main>
    <?php include ("footer.php"); ?>
</body>
</html>
