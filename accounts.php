<?php
// Include the class definitions
include 'class/Account.php';
include 'class/Customer.php';

// Create accounts array with FOUR accounts 
$accounts = array(
    new Account('20489446', 'Checking', -20),
    new Account('20148896', 'Savings', 380),
    new Account('30158742', 'Time Deposit', 1500),  // Third account
    new Account('40123698', 'Dollar Account', 500)   // Fourth account
);

// Create customer object 
$customer = new Customer('IVY', 'STONE', $accounts);

// Include header
include 'header.php';
?>

<h1>C BANK</h1>
<h2>NAME: <?php echo $customer->getFullName(); ?></h2>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>
    
    <?php
    // Loop through each account 
    foreach ($customer->getAccounts() as $account) {
        echo '<tr>';
        echo '<td>' . $account->getAccountNumber() . '</td>';
        echo '<td>' . $account->getAccountType() . '</td>';
        
        // Check if account is overdrawn 
        if ($account->isOverdrawn()) {
            echo '<td class="overdrawn">₱ ' . number_format($account->getBalance(), 2) . '</td>';
        } else {
            echo '<td class="credit">₱ ' . number_format($account->getBalance(), 2) . '</td>';
        }
        
        echo '</tr>';
    }
    ?>
</table>

<?php

include 'footer.php';
?>