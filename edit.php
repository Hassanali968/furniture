<?php
include("connection.php");

if(!isset($_GET['id'])){
    die("Invalid ID");
}

$id = $_GET['id'];

// Fetch product
$q = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($con,$q);
$data = mysqli_fetch_assoc($result);

if(!$data){
    die("Product not found!");
}

if(isset($_POST['Update'])){

    $Product_Name = $_POST['Product_Name'];
    $Product_Description = $_POST['Product_Description'];
    $Product_Price = $_POST['Product_Price'];

    // Image Upload
    if($_FILES['Product_Img']['name'] != ""){

        $img_name = time()."_".$_FILES['Product_Img']['name'];
        $tmp_name = $_FILES['Product_Img']['tmp_name'];

        move_uploaded_file($tmp_name,"upload/".$img_name);

    } else {
        $img_name = $data['Product_Img'];
    }

    // UPDATE QUERY (ID ko touch nahi karna)
    $update = "UPDATE products SET
        Product_Name='$Product_Name',
        Product_Description='$Product_Description',
        Product_Price='$Product_Price',
        Product_Img='$img_name'
        WHERE id='$id'";

    $run = mysqli_query($con,$update);

    if($run){
        header("location:show.php");
        exit();
    } else {
        echo "Error: ".mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    width: 500px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

form label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

form input[type="text"],
form textarea,
form input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

form textarea {
    resize: vertical;
    min-height: 80px;
}

.current-image {
    margin-top: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

form button {
    margin-top: 20px;
    padding: 12px 20px;
    background: #222;
    color: #fff;
    border: none;
    border-radius: 5px;
    width: 100%;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

form button:hover {
    background: #555;
}
</style>
</head>
<body>

<div class="container">
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="Product_Name" value="<?php echo $data['Product_Name']; ?>" required>

        <label>Product Description</label>
        <textarea name="Product_Description" required><?php echo $data['Product_Description']; ?></textarea>

        <label>Product Price</label>
        <input type="text" name="Product_Price" value="<?php echo $data['Product_Price']; ?>" required>

        <label>Current Image</label>
        <img src="upload/<?php echo $data['Product_Img']; ?>" width="150px">

        <label>Upload New Image (Optional)</label>
        <input type="file" name="Product_Img">

        <button type="submit" name="Update">Update Product</button>
    </form>
</div>

</body>
</html>
