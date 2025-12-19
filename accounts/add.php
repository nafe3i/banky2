<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

// Charger la liste des clients
$clients = mysqli_query($connect, "SELECT id, full_name FROM clients ORDER BY full_name ASC");

if (isset($_POST['add'])) {

    $client_id = $_POST['client_id'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    // Générer un numéro de compte unique
    $account_number = "ACC" . rand(1000, 9999);

    // INSERT
    $sql = "INSERT INTO accounts (client_id, account_number, type, status)
            VALUES ('$client_id', '$account_number', '$type', '$status')";

    if (mysqli_query($connect, $sql)) {
        header("Location: accounts.php");
        exit();
    } else {
        echo "<p style='color:red;'>Erreur SQL : " . mysqli_error($connect) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un compte</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="layout">
        <?php include "../includes/sidebar.php"; ?>

        <main class="contentdas">

            <h1>Ajouter un compte</h1>

            <form action="" method="POST" class="form-box">

                <label>Client</label>
                <select name="client_id" required>
                    <option value="">-- Sélectionner --</option>
                    <?php while ($cl = mysqli_fetch_assoc($clients)): ?>
                        <option value="<?= $cl['id'] ?>"><?= $cl['full_name'] ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Type</label>
                <select name="type" required>
                    <option value="courant">Courant</option>
                    <option value="epargne">Épargne</option>
                </select>

                <label>Statut</label>
                <select name="status" required>
                    <option value="actif">Actif</option>
                    <option value="suspendu">Suspendu</option>
                    <option value="ferme">Fermé</option>
                </select>

                <button type="submit" name="add" class="btn">Enregistrer</button>

            </form>

        </main>
    </div>
</body>

</html>