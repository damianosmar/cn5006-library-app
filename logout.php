<?php
session_start();
// Καθαρισμός και καταστροφή του session
session_unset();
session_destroy();

// Επιστροφή στη δημόσια αρχική σελίδα
header("Location: index.php");
exit;
?>
