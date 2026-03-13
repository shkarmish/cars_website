<?php

include 'includes/db.php';

$limit = 8;

$page = $_POST['page'];

$offset = ($page - 1) * $limit;

$query = "SELECT * FROM cars LIMIT $offset,$limit";

$result = $conn->query($query);

while($row = $result->fetch_assoc()){

?>

<div class="car-box">

<img src="<?php echo $row['image']; ?>" width="100%">

<h3><?php echo $row['title']; ?></h3>

<p>$<?php echo $row['price']; ?></p>

<a href="auto.php?id=<?php echo $row['id']; ?>">View</a>

</div>

<?php

}

?>