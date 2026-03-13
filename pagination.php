<?php

include 'includes/db.php';

$limit = 8;

$query = "SELECT COUNT(id) as total FROM cars";
$result = $conn->query($query);
$row = $result->fetch_assoc();

$total_records = $row['total'];

$total_pages = ceil($total_records / $limit);

echo "<ul class='pagination'>";

for($i = 1; $i <= $total_pages; $i++){

echo "<li><a href='#' class='page-link' data-page='".$i."'>".$i."</a></li>";

}

echo "</ul>";

?>