
<?php
require __DIR__ . '/connect.php';

$hotels = $pdo->query('SELECT * FROM exam_hotels')->fetchAll();

$train = $pdo->query('
    SELECT exam_hotels.hotel_id,
           exam_hotels.hotel_name,
           exam_hotels.price,
           exam_hotels.city_id
    FROM exam_hotels
    INNER JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id
')->fetchAll();
?>
