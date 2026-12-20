<?php
/**
 * register.php
 * Εμφανίζει και ελέγχει την εγγραφή ενός χρήστη.
*/

//Ενεργοποιεί τα sessions. Πρέπει να καλείται πριν από οποιοδήποτε HTML. 
session_start();

//Αν ο χρήστης είναι ήδη συνδεδεμένος, δεν χρειάζεται η φόρμα.
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
} 

require_once 'classes/Database.php';

//Σφάλματα που θα εμφανιστούν στον χρήστη(κενό = κανένα σφάλμα).
$error = "";

//Πίνακας ρόλων και αντίστοιχων ειδικών κωδικών.
$valid_codes = [
    '1' => 'MEMB2026',
    '2' => 'LIBR2026'
];

//Αρχικές τιμές πεδίων, ώστε να μένουν στη φόρμα μετά από σφάλμα. 
$username = "";
$email = "";
$role_id = "";

//Ο κώδικας τρέχει μόνο όταν έχει σταλεί η φόρμα (δηλαδή πατηθεί το κουμπί "Εγγραφή" της φόρμας).
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    //Παίρνουμε τις τιμές των πεδίων τις φόρμας
    // (αφαιρώντας κενά στην αρχή ή στο τέλος), 
    // με εξαίρεση το password - όπου μπορεί να είναι μέρος του - 
    // και το role_id που υλοποιείται με select).
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = $_POST['role_id'] ?? '';
    $code = trim($_POST['code'] ?? '');

    //Έλεγχος εγκυρότητας των στοιχείων στον server.
    if($username === "" || $email === "" || $password === "" || $code === ""){
        $error = "Συμπληρώστε όλα τα πεδία.";
    }elseif(strlen($username)<5){
        $error = "Το όνομα χρήστη πρέπει να έχει τουλάχιστον 5 χαρακτήρες.";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Μη έγκυρο email.";
    }elseif(strlen($password)<8){
        $error = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
    }elseif(!isset($valid_codes[$role_id])){
        $error = "Μη έγκυρος ρόλος.";
    }elseif($code !== $valid_codes[$role_id]){
        $error = "Μη έγκυρος ειδικός κωδικός εγγραφής.";
    }

    //Έλεγχει αν το όνομα χρήστη ή το email που έδωσε ο χρήστης υπάρχουν ήδη στην βάση δεδομένων.
    if($error === ""){
        $conn = (new Database()) -> connect();
        $stmt = $conn -> prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt -> bind_param("ss", $username, $email);
        $stmt -> execute();
        $result = $stmt -> get_result();

        //Εμφανίζει σφάλμα αν βρέθηκε χρήστης. Διαφορετικά αποθηκεύει τον νέο χρήστη. 
        if($result -> num_rows > 0){
           $error =  "Το όνομα χρήστη ή το email χρησιμοποιούνται ήδη.";
        }else{
            //Κρυπτογράφηση (hash) του κωδικού, δεν αποθηκεύεται ποτέ αυτούσιος. 
            //Αποθήκευση του νέου χρήστη με prepared statement. 
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn ->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)");
            $stmt -> bind_param("sssi", $username, $email, $hash, $role_id);
            $stmt -> execute();
            header ("Location: login.php?registered=1");
            exit;
        }
    }
}

$page_title = "Εγγραφή";
require_once 'includes/head.php';

?>
    <body>
        <header>
            <?php require_once 'includes/nav.php'; ?>
        </header>

        <main>
            <h1>Εγγραφή</h1>

            <!-- Εμφανίζει στον χρήστη τα σφάλματα,
             που πιθανόν προκύπτουν από την συμπλήρωση της φόρμας εγγραφής. -->
            <?php if($error !== ""):?>  
                    <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

            <!-- Η φόρμα της εγγραφής. -->
            <form id="register-form" action="register.php" method="post" novalidate>
                <label for="username">Όνομα χρήστη</label>
                <input type="text" id="username" name="username" required 
                value="<?php echo htmlspecialchars($username); ?>">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="π.χ. email@example.com" required 
                value="<?php echo htmlspecialchars($email); ?>">

                <label for="password">Κωδικός</label>
                <input type="password" id="password" name="password" required>

                <label for="role_id">Ρόλος χρήστη</label>
                <select id="role_id" name="role_id">
                    <option value="">-- Επιλέξτε --</option>
                    <option value="1" <?php if($role_id === '1'){ echo 'selected'; } ?>>Μέλος</option>
                    <option value="2" <?php if($role_id === '2'){ echo 'selected'; } ?>>Βιβλιοθηκονόμος</option>
                </select>

                <label for="code">Ειδικός κωδικός εγγραφής</label>
                <input type="text" id="code" name="code" required>

                <div id="js-errors"></div>
                <button type="submit">Εγγραφή</button>
            </form>
        </main>
        <script src="javascript/register.js"></script>
    </body>
</html>
