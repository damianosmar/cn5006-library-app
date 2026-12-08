<?php

/**
 * Class Database
 * Διαχειρίζεται τη σύνδεση της εφαρμογής με τη βάση δεδομένων MySQL/MariaDB.
 */
class Database {
    private $host = "localhost";
    private $db_name = "library_db";
    private $username = "root"; // Προεπιλεγμένος χρήστης του XAMPP
    private $password = "";     // Στο XAMPP ο κωδικός είναι κενός
    public $conn;

    /**
     * Δημιουργεί και επιστρέφει το αντικείμενο σύνδεσης PDO.
     *
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);

            // Ρύθμιση ώστε η PHP να μας δείχνει καθαρά τα λάθη της βάσης αν υπάρξουν
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "Σφάλμα σύνδεσης με τη βάση: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
