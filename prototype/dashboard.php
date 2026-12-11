<?php
/**
 * dashboard.php
 * Εμφανίζει και ελέγχει την σύνδεση ενός χρήστη.
 */

//Ενεργοποιεί τα sessions. Πρέπει να καλείται πριν από οποιοδήποτε HTML. 
session_start();

//Φορτώνει τις functions ελέγχου πρόσβασης.
require_once 'includes/auth.php';

//Αν ο χρήστης δεν είναι συνδεδεμένος, ανακατευθύνεται στο login. 
require_login();

?>

<!DOCTYPE html> 
<html lang="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard | Library</title>
        <link rel="stylesheet" href="css/">
    </head>

    <body>
        <header>
            <p>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </header>

        <nav>
            <?php if($_SESSION['role_id'] === 1): ?>
                <a href="member_page.php">Μέλος</a>
            <?php elseif($_SESSION['role_id'] === 2): ?>
                <a href="librarian_page.php">Βιβλιοθηκονόμος</a>
            <?php endif; ?>
            <a href="logout.php">Αποσύνδεση</a>
        </nav>
    </body>

</html>


