<?php include 'header.php'; ?>

<section class="hero">

<h1>Find Your Dream Car</h1>

<p>Best Cars Deals Available</p>

</section>

<section class="container">

<h2>Featured Cars</h2>

<div class="cars">

<?php

include 'includes/db.php';

$query = "SELECT * FROM cars LIMIT 4";

$result = $conn->query($query);

while($row = $result->fetch_assoc()){

?>

<div class="car-box">

<img src="<?php echo $row['image']; ?>" width="100%">

<h3><?php echo $row['title']; ?></h3>

<p>$<?php echo $row['price']; ?></p>

<a href="auto.php?id=<?php echo $row['id']; ?>">View Details</a>

</div>

<?php } ?>

</div>

</section>

<?php include 'footer.php'; ?>