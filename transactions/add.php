<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

// recuperer les comptes
$accounts = mysqli_query($connect, "
    SELECT accounts.id, accounts.account_number, accounts.balance, clients.full_name
    FROM accounts
    JOIN clients ON accounts.client_id = clients.id
");

// traitement du formulaire
if (isset($_POST['submit'])) {

    $account_id = $_POST['account_id'];
    $type = $_POST['type'];
    $amount = floatval($_POST['amount']);
    $user_id = $_SESSION['user_id'];

    // recuperer le solde actuel
    $acc = mysqli_fetch_assoc(
        mysqli_query($connect, "SELECT balance FROM accounts WHERE id = $account_id")
    );

    $balance_before = $acc['balance'];

    // calcul du nouveau solde
    if ($type === 'depot') {
        $balance_after = $balance_before + $amount;
    } else {
        if ($amount > $balance_before) {
            die("Solde insuffisant");
        }
        $balance_after = $balance_before - $amount;
    }

    // insertion transaction
    mysqli_query($connect, "
        INSERT INTO transactions
        (account_id, user_id, type, amount, balance_before, balance_after)
        VALUES
        ($account_id, $user_id, '$type', $amount, $balance_before, $balance_after)
    ");

    // mise a jour du solde
    mysqli_query($connect, "
        UPDATE accounts SET balance = $balance_after WHERE id = $account_id
    ");

    header("Location: transactions.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une transaction</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout">
    <?php include "../includes/sidebar.php"; ?>

    <main class="contentdas">
        <h1>Ajouter une transaction</h1>

        <form method="POST" class="form-box">

            <label>Compte</label>
            <select name="account_id" required>
                <option value="">-- Sélectionner un compte --</option>
                <?php while ($a = mysqli_fetch_assoc($accounts)) : ?>
                    <option value="<?= $a['id'] ?>">
                        <?= $a['account_number'] ?> - <?= $a['full_name'] ?> (<?= $a['balance'] ?> DH)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Type</label>
            <select name="type" required>
                <option value="depot">Dépôt</option>
                <option value="retrait">Retrait</option>
            </select>

            <label>Montant</label>
            <input type="number" name="amount" step="0.01" min="1" required>

            <button type="submit" name="submit" class="btn">Valider</button>
        </form>
    </main>
</div>

</body>
</html>
