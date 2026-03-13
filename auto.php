<?php

include 'header.php';
include 'includes/db.php';

$id = $_GET['id'];

$query = "SELECT * FROM cars WHERE id=$id";

$result = $conn->query($query);

$row = $result->fetch_assoc();

?>

<div class="container auto">
<div class="auto-container">
<div class="vehicle-title">
    <h1 class="page-title"><?php echo $row['title']; ?></h1>
</div>

<div class="vehicle-img">
    <img src="<?php echo $row['image']; ?>" width="400">
</div>

<div class="vehicle-detail">
    <p class="details">Brand: <?php echo $row['brand']; ?></p>

<p class="details">Year: <?php echo $row['year']; ?></p>

<p class="details">Price: $<?php echo $row['price']; ?></p>
    <p class="vehicle-description"><?php echo $row['description']; ?></p>

</div>

</div>
</div>

<?php include 'footer.php'; ?>