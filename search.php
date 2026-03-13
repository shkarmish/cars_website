<?php include 'header.php'; ?>

<div class="container">

<h1 class="page-title">Inventory</h1>

<div id="cars-data"></div>

<div id="pagination"></div>

</div>

<script>

function loadCars(page){

$.ajax({

url:'fetch-cars.php',

type:'POST',

data:{page:page},

success:function(data){

$("#cars-data").html(data);

}

});

}

function loadPagination(page){

$.ajax({

url:'pagination.php',

type:'POST',

data:{page:page},

success:function(data){

$("#pagination").html(data);

}

});

}

loadCars(1);
loadPagination(1);

$(document).on("click",".page-link",function(e){
e.preventDefault();
var page = $(this).data("page");

loadCars(page);
loadPagination(page);

});

</script>

<?php include 'footer.php'; ?>