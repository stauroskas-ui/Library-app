<?php
/**
 * nav.php
 * Κοινό μενού πλοήγησης.
 * Εμφανίζει διαφορετικούς συνδέσμους ανάλογα με το αν ο χρήστης 
 * είναι συνδεδεμένος και ανάλογα τον ρόλο του (Μέλος/Βιβλιοθηκονόμος).
 * Απαιτεί να έχει ξεκινήσει το session πριν από το include.
*/
?>
<nav>
<?php if(isset($_SESSION['user_id'])): ?>
    <a href="dashboard.php">Dashboard</a>
    <?php if($_SESSION['role_id'] === 1): ?>
        <!-- Σύνδεσμοι Μέλους -->
        <a href="member_page.php">Κατάλογος βιβλίων</a>
    <?php elseif($_SESSION['role_id'] === 2): ?>
        <!-- Σύνδεσμοι Βιβλιοθηκονόμου -->
        <a href="librarian_page.php">Διαχείριση βιβλίων</a>
    <?php endif; ?>
    <a href="logout.php">Αποσύνδεση</a>
<?php else: ?>
    <!-- Μενού επισκέπτη -->
    <a href="index.php">Αρχική</a>
    <a href="register.php">Εγγραφή</a>
    <a href="login.php">Σύνδεση</a>
<?php endif; ?>
</nav>
