document.addEventListener("DOMContentLoaded", function () {
    const registerForm = document.getElementById("registerForm");

    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            const username = document.getElementById("username").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const regCode = document.getElementById("reg_code").value.trim();

            let errors = [];

            if (username.length < 3) {
                errors.push("Το Username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.");
            }
            if (!email.includes("@") || !email.includes(".")) {
                errors.push("Παρακαλώ εισάγετε έγκυρο Email.");
            }
            if (password.length < 6) {
                errors.push("Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
            }
            if (regCode === "") {
                errors.push("Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.");
            }

            // Αν υπάρχουν λάθη, σταματάμε την αποστολή της φόρμας
            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join("\n"));
            }
        });
    }
});
