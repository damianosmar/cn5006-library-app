// Αρχικοποίηση χάρτη με συντεταγμένες (π.χ. Κέντρο Αθήνας) και επίπεδο zoom 15
const map = L.map('map').setView([37.96917013889859, 23.778382595723432], 15);

// Φόρτωση των πλακιδίων (tiles) του χάρτη από το OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Προσθήκη πινέζας (marker) στη θέση της βιβλιοθήκης με αναδυόμενο μήνυμα
L.marker([37.96917013889859, 23.778382595723432]).addTo(map)
    .bindPopup('<b>Δημοτική Βιβλιοθήκη</b><br>Ώρες λειτουργίας: Δευ-Παρ 08:00 - 20:00')
    .openPopup();
