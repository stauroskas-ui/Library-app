//Πάνει τη φόρμα από το id της. 
const form = document.getElementById('register-form');

const errorBox = document.getElementById('js-errors');

//Οταν η φόρμα πάει να σταλεί, τρέχει η function 
form.addEventListener('submit', function(event){
    const errors =[]; //κενός πίνακας λαθών

    //Διαβάζει το username και αφαιρεί τα κενά στην αρχή/τέλος.
    const username = document.getElementById('username').value.trim();

    if(username === ''){
        errors.push('Το όνομα χρήστη είναι υποχρεωτικό.'); //προσθέτει στον πίνακα
    }else if(username.length < 5){
        errors.push('Το όνομα χρήστη πρέπει να έχει τουλάχιστον 5 χαρακτήρες.');
    }

    //Διαβάζει το email και ελέγχει ότι δεν είναι κενό και έχει έγκυρη μορφή.
    const email = document.getElementById('email').value.trim();

    if(email === ''){
        errors.push('Το email είναι υποχρεωτικό.');
    }else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
        errors.push('Εισάγετε έγκυρο email (example@example.example).');
    }

    //Διαβάζει τον κωδικό και ελέγχει ότι δεν είναι κενός και έχει το ελάχιστο μήκος. 
    const password = document.getElementById('password').value;

    if(password === ''){
        errors.push('Ο κωδικός είναι υποχρεωτικός.');
    }else if(password.length < 8){
        errors.push('Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
    }

    //Διαβάζει την επιλογή ρόλου και ελέγχει αν είναι κενή. 
    const role_id = document.getElementById('role_id').value;

    if(role_id === ''){
        errors.push('Επιλέξτε ρόλο.');
    }

    //Διαβάζει τον ειδικό κωδικό και ελέγχει αν είναι κενός. 
    const code = document.getElementById('code').value.trim();

    if(code === ''){
        errors.push('Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.');
    }

    if(errors.length > 0){
        event.preventDefault();
        errorBox.innerHTML = ''; //καθαρίζει τα παλιά μηνύματα

        const list = document.createElement('ul'); //φτιάχνει μια νέα λίστα <ul>

        errors.forEach(function(message){ //για κάθε μήνυμα του πίνακα
            const item = document.createElement('li'); //φτιάχνει ένα <li>
            item.textContent = message; //βάζει μέσα το μύνημα
            list.appendChild(item); //το προσθέτει στη λίστα
        });

        errorBox.appendChild(list); //βάζει τη λίστα στη σελίδα
    }
});

