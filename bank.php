<!-- Mendoza, Clarence V. | CYB - 201 | January 14, 2025 -->

<?php
// Step 6
include 'classes/Account.php';
include 'classes/Customer.php';

// Step 7 + Modify
$accounts = [
    new Account(101, 'Savings', 15000),
    new Account(102, 'Checking', -2500),
    new Account(103, 'Payroll', 8000),
    new Account(104, 'Investment', 0)
];

// Step 8
$customer = new Customer(
    'Clarence',
    'Mendoza',
    'clarence@email.com',
    'password123',
    $accounts
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bank Accounts</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Step 9 -->
<h1><?php echo $customer->getFullName(); ?></h1>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php
    // Step 10
    foreach ($customer->accounts as $account) {
        echo '<tr>';

        // Step 11
        echo '<td>' . $account->number . '</td>';
        echo '<td>' . $account->type . '</td>';

        // Steps 12–15
        if ($account->getBalance() >= 0) {
            echo '<td class="credit">₱' . number_format($account->getBalance(), 2) . '</td>';
        } else {
            echo '<td class="overdrawn">₱' . number_format($account->getBalance(), 2) . '</td>';
        }

        echo '</tr>';
    }
    ?>
</table>

<?php include 'includes/footer.php'; ?>

</body>
</html>