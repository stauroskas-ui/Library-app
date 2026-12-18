<?php
/**
 * head.php
 * Κοινό head για όλες τις σελίδες. 
 * Περιμένει $page_title και προαιρετικά $use_leaflet
 */
?>
<!DOCTYPE html> 
<html lang="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($page_title); ?></title>
        <link rel="stylesheet" href="css/style.css">
<?php if(!empty($use_leaflet)): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?php endif; ?>
    </head>

