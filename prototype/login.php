<?php
/**
 * login.php
 * Εμφανίζει και ελέγχει την σύνδεση ενός χρήστη.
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

//Μήνυμα επιτυχούς εγγραφής και προτροπής σύνδεσης. 
$success = "";

//Αν ο χρήστης ήρθε από την εγγραφή εμφανίζει μήνυμα επιτυχίας. 
if(isset($_GET['registered']) && $_GET['registered'] === '1'){
    $success = "Η εγγραφή ολοκληρώθηκε. Συνδεθείτε.";
}

//Αρχική τιμή πεδίου email, ώστε να μένει στην φόρμα μετά από λανθασμένη σύνδεση. 
$email = "";

//Ο κώδικας τρέχει μόνο όταν έχει σταλεί η φόρμα (δηλαδή πατηθεί το κουμπί "Σύνδεση" της φόρμας).
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    //Παίρνουμε τις τιμές των πεδίων τις φόρμας
    // (αφαιρώντας κενά στην αρχή ή στο τέλος, 
    // με εξαίρεση το password - όπου μπορεί να είναι μέρος του.
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    //Έλεγχος εγκυρότητας των στοιχείων στον server.
    if($email === "" || $password === ""){
        $error = "Συμπληρώστε όλα τα πεδία.";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Μη έγκυρο email ή κωδικός";
    }
 
    //Αναζητά τον χρήστη με αυτό το email και ελέγχει το password.
    if($error === ""){
        $conn = (new Database()) -> connect();
        $stmt = $conn -> prepare ('SELECT id, username,  role_id, password_hash FROM users WHERE email = ?' );
        $stmt -> bind_param('s', $email);
        $stmt -> execute();
        $result = $stmt ->get_result();
        $user = $result -> fetch_assoc();

        //Έλεγχος ότι ο χρήστης υπάρχει και ο κωδικός ταιριάζει. Δημιουργία session. 
        if($user && password_verify($password, $user['password_hash'])){
            session_regenerate_id(true);  //
            $_SESSION['user_id'] = $user['id'];  
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        }else{
            $error = "Μη έγκυρο email ή κωδικός.";
        }
    }
}

$page_title = "Σύνδεση";
require_once 'includes/head.php';

?>
    <body>
        <header>
            <?php require_once 'includes/nav.php'; ?>
        </header>  
          
        <main>
            <h1>Σύνδεση</h1>

            <!-- Εμφανίζει στον χρήστη τα σφάλματα,
             που πιθανόν προκύπτουν από την συμπλήρωση της φόρμας σύνδεσης. -->
            <?php if($error !== ""):?>  
                    <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

            <!-- Εμφανίζει στον χρήστη το μήνυμα επιτυχούς εγγραφής και προτροπής σύνδεσης. -->
            <?php if($success !== ""):?>  
                    <p class="success"><?php echo $success; ?></p>
            <?php endif; ?>

            <!-- Η φόρμα της σύνδεσης. -->
            <form action="login.php" method="post">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required 
                value="<?php echo htmlspecialchars($email); ?>">

                <label for="password">Κωδικός</label>
                <input type="password" id="password" name="password" required>
                
                <button type="submit">Σύνδεση</button>
            </form>
        </main>
    </body>
</html>
