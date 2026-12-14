<?php

/**
 * Class User
 * Διαχειρίζεται τις ενέργειες των χρηστών (Εγγραφή, Σύνδεση).
 */
class User {
    private $conn;

    /**
     * Constructor της κλάσης User.
     *
     * @param PDO $db Το αντικείμενο σύνδεσης με τη βάση δεδομένων.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Εγγράφει έναν νέο χρήστη στη βάση αφού ελέγξει τον ειδικό κωδικό ρόλου.
     *
     * @param string $username
     * @param string $email
     * @param string $password
     * @param int $role_id
     * @param string $reg_code
     * @return array Επιστρέφει ['success' => bool, 'message' => string]
     */
    public function register($username, $email, $password, $role_id, $reg_code) {
        // 1. Έλεγχος αν ο ειδικός κωδικός ταιριάζει με τον επιλεγμένο ρόλο στη βάση
        $stmt = $this->conn->prepare("SELECT registration_code FROM roles WHERE role_id = ?");
        $stmt->execute([$role_id]);
        $role = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$role || $role['registration_code'] !== $reg_code) {
            return ['success' => false, 'message' => 'Λάθος ειδικός κωδικός εγγραφής για τον επιλεγμένο ρόλο.'];
        }

        // 2. Έλεγχος αν υπάρχει ήδη το username ή το email
        $checkStmt = $this->conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $checkStmt->execute([$username, $email]);
        if ($checkStmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Το Username ή το Email χρησιμοποιείται ήδη.'];
        }

        // 3. Κρυπτογράφηση του password (ποτέ απλό κείμενο!)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 4. Εισαγωγή στη βάση δεδομένων
        $insertStmt = $this->conn->prepare(
            "INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)"
        );

        if ($insertStmt->execute([$username, $email, $hashed_password, $role_id])) {
            return ['success' => true, 'message' => 'Η εγγραφή ολοκληρώθηκε! Μπορείτε τώρα να συνδεθείτε.'];
        }

        return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την εγγραφή.'];
    }

    /**
     * Ελέγχει τα στοιχεία σύνδεσης (email & password) του χρήστη.
     *
     * @param string $email
     * @param string $password
     * @return array|false Επιστρέφει τα στοιχεία του χρήστη ή false αν αποτύχει.
     */
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Επαλήθευση του κωδικού με password_verify
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return false;
    }
}
?>
