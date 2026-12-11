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

?>

<!DOCTYPE html> 
<html lang="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Βιβλιοθηκονόμος - σελίδα υπό κατασκευή.</title>
        <link rel="stylesheet" href="css/">
    </head>

</html>

