<?php
/**
 * librarian_page.php
 * Σελίδα του ρόλου Βιβλιοθηκονόμος (υπό κατασκευή).
 * Πρόσβαση μόνο σε Βιβλιοθηκονόμους, 
 * μέσω require_role(2). 
*/

//Ενεργοποιεί τα sessions. Πρέπει να καλείται πριν από οποιοδήποτε HTML. 
session_start();

//Φορτώνει τις functions ελέγχου πρόσβασης.
require_once 'includes/auth.php';

//Επιτρέπει την πρόσβαση μόνο στον ρόλο: Βιβλιοθηκονόμος.
require_role(2);

$page_title = "Βιβλιοθηκονόμος - σελίδα υπό κατασκευή.";
require_once 'includes/head.php';

?>
    <header>
        <?php require_once 'includes/nav.php'; ?>
    </header>

    <main>
        <p>Επιλέξτε μια ενέργεια από το μενού.</p>
    </main>
</html>

