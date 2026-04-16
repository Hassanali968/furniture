<?php

include('connection.php');
 $q="SELECT * FROM `products` ";

$result= mysqli_query ($con,$q);


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Furniture Products</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f4f4;
  margin: 0;
  padding: 0;
}
.container {
  width: 90%;
  max-width: 1000px;
  margin: 50px auto;
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h1 {
  text-align: center;
  margin-bottom: 20px;
  color: #222;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}
th {
  background: #222;
  color: #fff;
}
td img {
  width: 80px;
  height: 60px;
  border-radius: 5px;
  object-fit: cover;
}
/* Action buttons container */
td .action-box{
    display: flex;
    justify-content: center;
    gap: 10px;
}

td a.edit-btn, 
td a.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 70px;
    padding: 8px 14px;
    border-radius: 10px;
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transition: all 0.2s ease;
}

td a.edit-btn {
    background: linear-gradient(135deg, #4facfe, #007bff);
}

td a.delete-btn {
    background: linear-gradient(135deg, #ff6a6a, #dc3545);
}

td a.edit-btn:hover,
td a.delete-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.25);
    opacity: 0.9;
}


td a.edit-btn:hover {
    background-color: #0056b3;
}

td a.delete-btn:hover {
    background-color: #b02a37;
}

</style>
</head>
<body>
    

<div class="container">
  <h1>Our Products</h1>
  <table>
    <tr>

      <th>S.No</th> 
      <th>ID</th>
      <th>Product Name</th>
      <th>Description</th>
      <th>Price</th>
      <th>Image</th>
      <th>Action</th>
    </tr>

<?php 
$sn = 1;

while($row =  mysqli_fetch_assoc($result)){ ?>

    <tr>

      <td><?php echo $sn; ?></td>
      <td><?php echo $row['id']?></td>
      <td><?php echo $row['Product_Name']?></td>
      <td><?php echo $row['Product_Description']?></td>
      <td><?php echo $row['Product_Price']?></td>
     <td><img width="100px" height="100px" src="upload./<?php echo $row['Product_Img']?>" alt="" srcset=""></td>
     
      <td>
   <div class="action-box">
      <a class='edit-btn' href='edit.php?id=<?php echo $row['id']?>'>Edit</a>
      <a class='delete-btn' href='delete.php?id=<?php echo $row['id']?>'>Delete</a>
   </div>
</td>

     
    </tr>
    
 <?php 
 
 $sn++;


 } ?>

</body>
</html>
