<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Καθαρισμός δεδομένων (Server-side validation)
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id = (int)$_POST['role_id'];
    $reg_code = trim($_POST['reg_code']);

    if (empty($username) || empty($email) || empty($password) || empty($reg_code)) {
        $message = "Όλα τα πεδία είναι υποχρεωτικά.";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Μη έγκυρη μορφή email.";
        $messageType = "error";
    } elseif (strlen($password) < 6) {
        $message = "Ο κωδικός πρέπει να είναι τουλάχιστον 6 χαρακτήρες.";
        $messageType = "error";
    } else {
        $db = new Database();
        $conn = $db->getConnection();
        $user = new User($conn);

        $result = $user->register($username, $email, $password, $role_id, $reg_code);
        $message = $result['message'];
        $messageType = $result['success'] ? "success" : "error";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή Χρήστη - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>📚 Δημοτική Βιβλιοθήκη</h1>
        <nav>
            <a href="index.php">Αρχική</a>
            <a href="login.php">Σύνδεση</a>
        </nav>
    </header>

    <main class="container">
        <div class="card form-container">
            <h2>Εγγραφή Νέου Χρήστη</h2>

            <?php if ($message != ""): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password (τουλάχιστον 6 χαρακτήρες):</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="role_id">Επιλογή Ρόλου:</label>
                    <select id="role_id" name="role_id">
                        <option value="1">Μέλος</option>
                        <option value="2">Βιβλιοθηκονόμος</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="reg_code">Ειδικός Κωδικός Εγγραφής:</label>
                    <input type="text" id="reg_code" name="reg_code" placeholder="π.χ. MEMB2026" required>
                </div>

                <button type="submit" class="btn">Ολοκλήρωση Εγγραφής</button>
            </form>
        </div>
    </main>

    <script src="js/validation.js"></script>
</body>
</html>
