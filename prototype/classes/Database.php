<?php

/**
 * Δημιουργία κλάσης Database.
 */
class Database{
    private $host = 'localhost';
    private $db_user = 'root';
    private $db_pass = '';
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
