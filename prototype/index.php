<!DOCTYPE html> 
<html lang="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Αρχική</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    </head>

    <body>
        <header>
            <a href="register.php">Εγγραφή</a>
            <a href="login.php">Σύνδεση</a>
        </header>
        
        <main>
            <p>Η Δημοτική Βιβλιοθήκη Θεσσαλονίκης προσφέρει δωρέαν πρόσβαση σε μεγάλη ποικιλία βιβλίων για όλους τους δημότες.</p>
            <p>Τα μέλη μπορούν να πραγματοποιούν κρατήσεις και δανεισμούς των βιβλίων που επιθυμούν μέσω της πλατφόρμας.</p>
            <p>Η βιβλιοθήκη βρίσκεται στην οδό Ελευθερίου Βενιζέλου 14.</p>
            <p>Ώρες λειτουργίας: Δευτέρα - Παρασκευή 09:00 - 21:00</p>
            <div id="map" style="height:400px;"></div>
        </main>

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="javascript/map.js"></script>

    </body>

</html>