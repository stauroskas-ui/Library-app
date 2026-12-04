<?php

$error = "";

$valid_codes = [
    '1' => 'MEMB2026',
    '2' => 'LIBR2026'
];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];
    $code = trim($_POST['code']);

    if($username === "" || $email === "" || $password === "" || $code ===""){
        $error = "Συμπληρώστε όλα τα πεδία.";
    }elseif(strlen($username)<5){
        $error = "Το όνομα χρήστη πρέπει να έχει τουλάχιστον 5 χαρακτήρες";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Μη έγκυρο email.";
    }elseif(strlen($password)<8){
        $error = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
    }elseif(!isset($valid_codes[$role_id])){
        $error = "Μη έγκυρος ρόλος.";
    }elseif($code !== $valid_codes[$role_id]){
        $error = "Μη έγκυρος ειδικός κωδικός εγγραφής.";
    }
}
?>

<!DOCTYPE html> 
<html lang="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Εγγραφή</title>
        <link rel="stylesheet" href="css/">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    </head>

    <body>
        <main>
            <?php  if($error !== ""):?>  
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <form action="register.php" method="post">
                <label for="username">Όνομα χρήστη</label>
                <input type="text" id="username" name="username" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Κωδικός</label>
                <input type="password" id="password" name="password" required>

                <label for="role_id">Ρόλος χρήστη</label>
                <select id="role_id" name="role_id">
                    <option value="1">Μέλος</option>
                    <option value="2">Βιβλιοθηκονόμος</option>
                </select>

                <label for="code">Ειδικός κωδικός εγγραφής</label>
                <input type="text" id="code" name="code" required>

                <button type="submit">Εγγραφή</button>
            </form>
        </main>
    </body>
</html>

