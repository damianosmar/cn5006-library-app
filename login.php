<?php
session_start();
require_once 'config/Database.php';
require_once 'classes/User.php';

// Αν είναι ήδη συνδεδεμένος, στείλ' τον κατευθείαν στο dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Παρακαλώ συμπληρώστε email και κωδικό.";
    } else {
        $db = new Database();
        $conn = $db->getConnection();
        $userObj = new User($conn);

        $loggedInUser = $userObj->login($email, $password);

        if ($loggedInUser) {
            // Δημιουργία session με τα 3 ζητούμενα πεδία
            $_SESSION['user_id'] = $loggedInUser['user_id'];
            $_SESSION['username'] = $loggedInUser['username'];
            $_SESSION['role_id'] = $loggedInUser['role_id'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Λάθος email ή κωδικός πρόσβασης.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>📚 Δημοτική Βιβλιοθήκη</h1>
        <nav>
            <a href="index.php">Αρχική</a>
            <a href="register.php">Εγγραφή</a>
        </nav>
    </header>

    <main class="container">
        <div class="card form-container">
            <h2>Σύνδεση Χρήστη</h2>

            <?php if ($error != ""): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn">Σύνδεση</button>
            </form>
        </div>
    </main>

</body>
</html>
