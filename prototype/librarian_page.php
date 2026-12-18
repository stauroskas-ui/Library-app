<?php
/**
 * librarian_page.php
 * Κοινές functions ελέγχου πρόσβασης (login και ρόλων). 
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
</html>

