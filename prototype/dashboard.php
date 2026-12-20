<?php
/**
 * dashboard.php
 * Κοινο dashboard για όλους τους χρήστες. 
 * Το μενού αλλάζει ανάλογα με τον ρόλο του χρήστη (μέσω του includes/nav.php).
*/

//Ενεργοποιεί τα sessions. Πρέπει να καλείται πριν από οποιοδήποτε HTML. 
session_start();

//Φορτώνει τις functions ελέγχου πρόσβασης.
require_once 'includes/auth.php';

//Αν ο χρήστης δεν είναι συνδεδεμένος, ανακατευθύνεται στο login. 
require_login();

$page_title = "Dashboard";
require_once 'includes/head.php';

?>
    <body>
        <header>
            <?php require_once 'includes/nav.php'; ?>
        </header>

        <main>
            <p>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p>Επιλέξτε μια ενέργεια από το μενού.</p>
        </main>

    </body>

</html>


