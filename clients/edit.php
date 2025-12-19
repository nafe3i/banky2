<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

// Si aucun ID n'est passé
if (!isset($_GET['id'])) {
    header("Location: clients.php");
    exit();
}

$id = $_GET['id'];

// Récupération du client
$sql = "SELECT * FROM clients WHERE id = $id";
$result = mysqli_query($connect, $sql);
$client = mysqli_fetch_assoc($result);

// Si le client n'existe pas
if (!$client) {
    echo "Client introuvable.";
    exit();
}

// Mise à jour
if (isset($_POST['update'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $cin = $_POST['cin'];

    $sqlUpdate = "UPDATE clients SET full_name='$name', email='$email', cin='$cin' WHERE id=$id";

    if (mysqli_query($connect, $sqlUpdate)) {
        header("Location: clients.php?updated=1");
    } else {
        echo "Erreur : " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Client</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="layout">
        <?php include "../includes/sidebar.php"; ?>

        <main class="contentdas">
            <h1>Modifier Client</h1>

            <form method="POST">
                <label>Nom Complet</label>
                <input type="text" name="full_name" value="<?= $client['full_name'] ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?= $client['email'] ?>" required>

                <label>CIN</label>
                <input type="text" name="cin" value="<?= $client['cin'] ?>" required>

                <button type="submit" name="update" class="btn">Mettre à jour</button>
            </form>
        </main>
    </div>
</body>

</html>