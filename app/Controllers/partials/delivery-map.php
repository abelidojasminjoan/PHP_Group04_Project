<?php
// Shared delivery map. The caller supplies element IDs; no schema change is needed.
$deliveryMapKey = trim((string) ($_ENV['GOOGLE_MAPS_API_KEY'] ?? ''));
$deliveryMapStyle = trim((string) ($_ENV['GOOGLE_MAPS_MAP_ID'] ?? '')) ?: 'DEMO_MAP_ID';
?>
<?php
require PROJECT_ROOT . '/app/Views/partials/delivery-map.php';
