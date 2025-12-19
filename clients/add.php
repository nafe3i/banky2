<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$error = "";
$success = "";

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $cin = trim($_POST['cin']);

    if (empty($full_name) || empty($email) || empty($cin)) {
        $error = "Tous les champs sont obligatoires.";
    } else {

        $sql = "INSERT INTO clients (full_name, email, cin) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $cin);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Client ajouté avec succès.";
        } else {
            $error = "Erreur lors de l'ajout du client.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un Client</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="layout">
        <?php include "../includes/sidebar.php"; ?>

        <main class="contentdas">
            <h1>Ajouter un Client</h1>

            <a href="clients.php" class="btn">⬅ Retour</a>

            <?php if ($error): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <?php if ($success): ?>
                <p class="success"><?= $success ?></p>
            <?php endif; ?>

            <form action="" method="POST" class="form-box">
                <label>Nom complet :</label>
                <input type="text" name="full_name" placeholder="Nom complet">

                <label>Email :</label>
                <input type="email" name="email" placeholder="Email">

                <label>CIN :</label>
                <input type="text" name="cin" placeholder="CIN">

                <button type="submit">Ajouter</button>
            </form>
        </main>
    </div>

</body>

</html>