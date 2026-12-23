<?php
/**
 * member_page.php
 * Σελίδα του ρόλου Μέλος (υπό κατασκευή).
 * Πρόσβαση μόνο σε Μέλη, 
 * μέσω require_role(1). 
*/

//Ενεργοποιεί τα sessions. Πρέπει να καλείται πριν από οποιοδήποτε HTML. 
session_start();

//Φορτώνει τις functions ελέγχου πρόσβασης.
require_once 'includes/auth.php';

//Επιτρέπει την πρόσβαση μόνο στον ρόλο: Μέλος.
require_role(1);

$page_title = "Μέλος - σελίδα υπό κατασκευή.";
require_once 'includes/head.php';

?>

    <header>
        <?php require_once 'includes/nav.php'; ?>
    </header>

    <main>
        <p>Επιλέξτε μια ενέργεια από το μενού.</p>
    </main>
</html>

