<?php
/**
 * auth.php
 * Κοινές functions ελέγχου πρόσβασης (login και ρόλων). 
 */

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος.
 * Αν όχι, τον ανακατευθύνει στην σελίδα σύνδεσης. 
 * 
 * @return void
 */
function require_login(){
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit; 
    }
}

/**
 * Επιτρέπει την πρόσβαση μόνο στον ρόλο που ορίζεται. 
 * Διαφορετικά εμφανίζει μήνυμα: Forbidden Action. 
 * @param int $role_id Ο ρόλος που επιτρέπεται στην σελίδα. 
 * @return void
 */
function require_role($role_id){
    require_login();
    if($_SESSION['role_id'] !== $role_id){
        http_response_code(403);
        echo "Forbidden Action";
        exit;
    }
}



