<?php
include("connection.php");

// Total Products
$pq = mysqli_query($con,"SELECT * FROM products");

$total_products = mysqli_num_rows($pq);

// Total Users (table name change if needed)
$uq = mysqli_query($con, "SELECT * FROM users");
$total_users = mysqli_num_rows($uq);


if(isset($_POST['Add_Product'])){

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$img = $_FILES['img']['name'];
$img_tmp = $_FILES['img']['tmp_name'];

if($name == ""){
    echo "<script>alert('Product Name is required')</script>";
}
elseif($description == ""){
    echo "<script>alert('Product Description is required')</script>";
}
elseif($price == ""){
    echo "<script>alert('Product Price is required')</script>";
}
elseif($img == ""){
    echo "<script>alert('Product Image is required')</script>";
}



else{
    move_uploaded_file($img_tmp, "upload/".$img);

    $q="INSERT INTO products(`Product_Name`, `Product_Description`, `Product_Price`, `Product_img`) 
        VALUES ('$name','$description','$price','$img')";

   $result = mysqli_query($con,$q);

if($result){
    echo "<script>
        alert('Product successfully added!');
        window.location.href='show.php';
    </script>";
} else {
    echo "<script>
        alert('Error: Product not added!');
    </script>";
}

}
}



?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<style>

body{
margin:0;
font-family:Segoe UI, Arial;
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
width:230px;
height:100vh;
background:#1e293b;
position:fixed;
color:white;
}

.sidebar h2{
text-align:center;
padding:20px 0;
border-bottom:1px solid #334155;
}

.sidebar a{
display:block;
padding:12px 20px;
text-decoration:none;
color:#e2e8f0;
}

.sidebar a:hover{
background:#334155;
}

/* Dropdown */

.menu{
position:relative;
}

.submenu{
display:none;
background:#0f172a;
}

.submenu a{
padding-left:40px;
font-size:14px;
}

.menu:hover .submenu{
display:block;
}

/* Main */

.main{
margin-left:230px;
padding:30px;
}

/* Card */

.card{
background:white;
padding:25px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* Form */

form{
margin-top:15px;
}

label{
font-size:14px;
color:#374151;
}

input, textarea{
width:100%;
padding:12px;
margin-top:5px;
margin-bottom:15px;
border:1px solid #d1d5db;
border-radius:6px;
font-size:14px;
}

input:focus, textarea:focus{
border-color:#2563eb;
outline:none;
box-shadow:0 0 5px rgba(37,99,235,0.3);
}

textarea{
height:90px;
resize:none;
}

input[type=file]{
background:#f1f5f9;
}

button{
background:#2563eb;
color:white;
border:none;
padding:12px 20px;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#1d4ed8;
}

</style>
</head>

<body>

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="#dashboard">Dashboard</a>

<div class="menu">
<a href="insert.php">Insert Product</a>
<div class="submenu">
<a href="pro.php">Add Products</a>
</div>
</div>

<div class="menu">
<a href="show.php">View Products</a>
<div class="submenu">
<a href="pshow.php">Show Products</a>
</div>
</div>

<a href="#">Logout</a>

</div>


<div class="main">

<div id="dashboard" class="card">
<h2>Dashboard</h2>
<p>Total Products: <b><?php echo $total_products; ?></b></p>
<p>Total Users: <b><?php echo $total_users; ?></b></p>
</div>


<div class="card">

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>
<input type="text" name="name" placeholder="Enter Product Name">

<label>Product Description</label>
<textarea name="description" placeholder="Enter Product Description"></textarea>

<label>Product Price</label>
<input type="text" name="price" placeholder="Enter Product Price">

<label>Product Image</label>
<input type="file" name="img">

<button type="submit" name="Add_Product">Add Product</button>

</form>

</div>

</div>

</body>
</html>

