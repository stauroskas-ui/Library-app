<?php
/**
 * Database.php
 * Κλάση σύνδεσης με τη βάση δεδομένων MySQL.
 * Κρατά τα στοιχεία σύνδεσης και 
 * επιστρέφει αντικείμενο mysqli
 * μέσω της connect().
*/

class Database{
    /** @var string ο διακομιστής της βάσης δεδομένων. */
    private $host = 'localhost';
    /** @var string το όνομα χρήστη της βάσης. */
    private $db_user = 'root';
    /** @var string ο κωδικός πρόσβασης της βάσης. */
    private $db_pass = '';
    /** @var string το όνομα της βάσης δεδομένων. */
    private $db_name = 'library_db';

    /**
     * Δημιουργεί και επιστρέφει τη σύνδεση με τη βάση δεδομένων.
     * 
     * @return mysqli το αντικείμενο σύνδεσης
     */
    public function connect(){

        try {
            $conn = new mysqli($this->host, $this->db_user, $this->db_pass, $this->db_name);
        } catch (mysqli_sql_exception $e) {
            die("Σφάλμα σύνδεσης: ".$e->getMessage());
        }

        $conn->set_charset('utf8mb4');
        return $conn;
    }
}
