<?php
/**
*index.php
*Αρχική σελίδα Δημοτικής Βιβλιοθήκης Θεσσαλονίκης. 
*/

$page_title = "Αρχική";
$use_leaflet = true;
require_once 'includes/head.php';

?>
    <body>
        <header>
            <?php require_once 'includes/nav.php'; ?>
        </header>
        
        <main>
            <h1>Δημοτική Βιβλιοθήκη Θεσσαλονίκης</h1>

            <p>Η Δημοτική Βιβλιοθήκη Θεσσαλονίκης προσφέρει δωρέαν πρόσβαση σε μεγάλη ποικιλία βιβλίων για όλους τους δημότες.</p>
            <p>Τα μέλη μπορούν να πραγματοποιούν κρατήσεις και δανεισμούς των βιβλίων που επιθυμούν μέσω της πλατφόρμας.</p>

            <div class="gallery">
                <figure>
                    <img src="pictures/library-1.jpg" alt="Άνθρωποι διαβάζουν στο αναγνωστήριο της βιβλιοθήκης.">
                    <figcaption>Φωτογραφία από <a href="https://www.pexels.com/el-gr/photo/9572539/" target="_blank" rel="noopener noreferrer">Tima Miroshnichenko</a> στο <a href="https://www.pexels.com" target="_blank" rel="noopener noreferrer">Pexels</a></figcaption>
                </figure>

                <figure>
                    <img src="pictures/library-2.jpg" alt="Ράφια βιβλιοθήκης.">
                    <figcaption>Φωτογραφία από <a href="https://www.pexels.com/el-gr/photo/38323151/" target="_blank" rel="noopener noreferrer">Ssümçiğ</a> στο <a href="https://www.pexels.com" target="_blank" rel="noopener noreferrer">Pexels</a></figcaption>
                </figure>
            </div>

            <p>Η βιβλιοθήκη βρίσκεται στην οδό Ελευθερίου Βενιζέλου 14.</p>
            <p>Ώρες λειτουργίας: Δευτέρα - Παρασκευή 09:00 - 21:00</p>

            <div id="map"></div>
        </main>

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="javascript/map.js"></script>

    </body>

</html>

