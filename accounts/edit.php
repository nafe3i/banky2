<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$id = $_GET['id'];

// compte à modifier
$acc = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM accounts WHERE id = $id"));

// liste clients
$clients = mysqli_query($connect, "SELECT * FROM clients");

if (isset($_POST['submit'])) {
    $client_id = $_POST['client_id'];
    $type = $_POST['type'];
    $balance = $_POST['balance'];

    $sql = "UPDATE accounts 
            SET client_id='$client_id', type='$type', balance='$balance'
            WHERE id=$id";

    mysqli_query($connect, $sql);

    header("Location: accounts.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Modifier Compte</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="layout">
        <?php include "../includes/sidebar.php"; ?>

        <main class="contentdas">

            <h1>Modifier un compte</h1>

            <form method="POST">

                <label>Client :</label>
                <select name="client_id" required>
                    <?php while ($c = mysqli_fetch_assoc($clients)): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $acc['client_id'] ? 'selected' : '' ?>>
                            <?= $c['full_name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Type :</label>
                <select name="type">
                    <option value="Courant" <?= $acc['type'] == 'Courant' ? 'selected' : '' ?>>Courant</option>
                    <option value="Épargne" <?= $acc['type'] == 'Épargne' ? 'selected' : '' ?>>Épargne</option>
                </select>

                <label>Solde :</label>
                <input type="number" name="balance" value="<?= $acc['balance'] ?>" required>

                <button type="submit" name="submit" class="btn">Modifier</button>
            </form>

        </main>
    </div>
</body>

</html>