<?php

include("connection.php");

if(isset($_POST['submit'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$gender=$_POST['gender'];

if($name=="" || $email=="" || $password=="" || $gender==""){
    echo "<script>alert('All fields are required')</script>";
    exit();
}



// Hash the password

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$q="INSERT INTO `users`( `name`, `email`, `password`, `gender`) VALUES ('$name','$email','$hashed_password','$gender')";

$result= mysqli_query ($con,$q);

if($result){
    echo "<script>alert('Registered Successfully')</script>";
   
}
else{
    echo "<script>alert('You Are Not Registered')</script>";
}

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Furniture | Register</title>

  <style>
    body {
      font-family: Arial;
      background: #f2f2f2;
      margin: 0;
    }

    /* NAVBAR */
    #main {
      background: #333;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    #menu-icon {
      color: white;
      font-size: 25px;
      cursor: pointer;
      display: none;
    }

    #nav-links {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
    }

    #nav-links li a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    #nav-links li a:hover {
      color: #00bcd4;
    }

    /* FORM */
    .container {
      width: 350px;
      margin: 80px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px #aaa;
    }

    h2 {
      text-align: center;
    }

    .input-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      cursor: pointer;
      border-radius: 5px;
      
    }

    button:hover {
      background: #0056b3;
    }

    .login-btn{
  margin-top: 12px;   /* gap */
  background: #28a745;
}

.login-btn:hover{
  background: #1e7e34;
}


    #msg {
      text-align: center;
      margin-top: 10px;
      color: green;
      font-weight: bold;
    }

    /* RESPONSIVE */
    @media(max-width: 600px){
      #menu-icon {
        display: block;
      }

      #nav-links {
        display: none;
        flex-direction: column;
        background: #333;
        width: 100%;
        position: absolute;
        top: 50px;
        left: 0;
      }

      #nav-links li {
        text-align: center;
        padding: 10px;
    
      }



    }
  </style>
</head>

<body>

<div id="main">
  <h3 style="color:white;">Furniture</h3>
  <div id="menu-icon" onclick="toggleMenu()">☰</div>

  <ul id="nav-links">
    <li><a href="index.php">HOME</a></li>
    <li><a href="products.php">PRODUCTS</a></li>
    <li><a href="about.php">ABOUT US</a></li>
    <li><a href="contact.php">CONTACT</a></li>
    <li><a href="login.php">LOGIN</a></li>
  </ul>
</div>

<div class="container">
  <h2>Create Account</h2>

  <form onsubmit="return validateForm()" method="POST">
    <div class="input-group">
      <label>Full Name</label>
      <input type="text" id="name" name="name" placeholder="Enter your name">
    </div>

    <div class="input-group">
      <label>Email</label>
      <input type="email" id="email" name="email" placeholder="Enter your email">
    </div>

    <di v class="input-group">
      <label>Password</label>
      <input type="password" id="password" name="password" placeholder="Enter password">
    </div>

 

    <div class="input-group">
      <label>Gender</label>
      <select id="gender" name="gender">
        <option value="" >Select</option>
        <option>Male</option>
        <option>Female</option>
      </select>
    </div>

    <button type="submit" name="submit">Register</button>
    
    <a href="login.php">
  <button type="button" class="login-btn">
    Already have an account? Login
  </button>
</a>

    
    
  </form>

  <p id="msg"></p>
</div>

<script>
function toggleMenu(){
  let nav = document.getElementById("nav-links");
  if(nav.style.display === "flex"){
    nav.style.display = "none";
  } else {
    nav.style.display = "flex";
  }
}


</script>

</body>
</html>