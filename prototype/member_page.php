<?php
/**
 * member_page.php
 * Κοινές functions ελέγχου πρόσβασης (login και ρόλων). 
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
</html>

