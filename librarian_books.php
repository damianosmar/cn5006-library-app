<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Έλεγχος RBAC: Αν ΔΕΝ είναι Βιβλιοθηκονόμος (role_id != 2), απαγόρευση!
if ($_SESSION['role_id'] != 2) {
    http_response_code(403);
    die("<h1>Forbidden Action</h1><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p><a href='dashboard.php'>Επιστροφή</a>");
}
?>
<!DOCTYPE html>
<html lang="el">
<head><meta charset="UTF-8"><title>Διαχείριση Βιβλίων</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <main class="container"><div class="card">
        <h2>Διαχείριση Βιβλίων (Σελίδα Βιβλιοθηκονόμου)</h2>
        <p>Η λειτουργικότητα θα υλοποιηθεί στο Β' Μέρος της εργασίας.</p><br>
        <a href="dashboard.php">← Επιστροφή στο Dashboard</a>
    </div></main>
</body>
</html>
