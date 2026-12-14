<?php
session_start();

// Προστασία σελίδας: Χωρίς ενεργό session, ανακατεύθυνση στο login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role_id = $_SESSION['role_id'];
$role_label = ($role_id == 2) ? "Βιβλιοθηκονόμος" : "Μέλος";
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>📚 Δημοτική Βιβλιοθήκη</h1>
        <nav>
            <a href="index.php">Αρχική</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Αποσύνδεση (<?php echo htmlspecialchars($username); ?>)</a>
        </nav>
    </header>

    <main class="container">
        <div class="card">
            <h2>Καλώς ήρθες, <?php echo htmlspecialchars($username); ?>!</h2>
            <p><strong>Ρόλος:</strong> <?php echo $role_label; ?></p>
            <hr style="margin: 15px 0;">

            <h3>Διαθέσιμες Επιλογές</h3>

            <?php if ($role_id == 1): ?>
                <!-- Μενού για Μέλη -->
                <ul style="margin: 15px 0 0 20px; line-height: 2;">
                    <li><a href="member_books.php">Κατάλογος Βιβλίων & Κρατήσεις</a></li>
                    <li><a href="member_history.php">Οι Κρατήσεις & οι Δανεισμοί μου</a></li>
                </ul>
            <?php elseif ($role_id == 2): ?>
                <!-- Μενού για Βιβλιοθηκονόμους -->
                <ul style="margin: 15px 0 0 20px; line-height: 2;">
                    <li><a href="librarian_books.php">Διαχείριση Βιβλίων (Προσθήκη / Επεξεργασία)</a></li>
                    <li><a href="librarian_loans.php">Διαχείριση Κρατήσεων & Δανεισμών</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
