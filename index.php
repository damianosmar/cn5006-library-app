<?php
session_start();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη - Αρχική</title>

    <!-- Το δικό μ CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Εξωτερική βιβλιοθήκη Leaflet CSS για τον χάρτη -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />


</head>
<body>

    <header>
        <h1>📚 Δημοτική Βιβλιοθήκη</h1>
        <nav>
            <a href="index.php">Αρχική</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Αποσύνδεση</a>
            <?php else: ?>
                <a href="login.php">Σύνδεση</a>
                <a href="register.php">Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <!-- Ενότητα Πληροφοριών -->
        <section class="card about-grid">
            <div>
                <h2>Καλώς ήρθατε στη Δημοτική μας Βιβλιοθήκη</h2>
                <p>Η Δημοτική Βιβλιοθήκη προσφέρει ελεύθερη πρόσβαση σε χιλιάδες τίτλους βιβλίων, λογοτεχνίας, επιστημών και παιδικών εκδόσεων.</p>
                <p>Μέσω της διαδικτυακής μας πλατφόρμας, τα εγγεγραμμένα μέλη μπορούν να περιηγηθούν στον κατάλογο και να πραγματοποιήσουν κρατήσεις βιβλίων εύκολα και γρήγορα.</p>
                <p><strong>Ωράριο:</strong> Δευτέρα – Παρασκευή, 08:00 – 20:00</p>
            </div>
            <img src="pictures/library.jpg" alt="Φωτογραφία Δημοτικής Βιβλιοθήκης">
        </section>

        <!-- Ενότητα Χάρτη -->
        <section class="card">
            <h2>Πού θα μας βρείτε</h2>
            <p>Διεύθυνση: Κεντρική Πλατεία 10, Αθήνα</p>
            <div id="map"></div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη - Εργασία CN5006</p>
    </footer>

    <!-- Εξωτερική βιβλιοθήκη Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Το δικό μας script για τον χάρτη -->
    <script src="js/map.js"></script>


</body>
</html>
