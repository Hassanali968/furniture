<?php

 include ("connection.php"); 

$query = "SELECT * FROM pro";

$result = mysqli_query($con, $query);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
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

/* Card Section */
#card {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 50px;
}

.box {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
}

.box:hover {
    transform: translateY(-10px);
    box-shadow: 0px 10px 20px rgba(0,0,0,0.3);
}

.img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

/* Product Info under card */
.product-info {
    padding: 15px;
}

.product-name {
    font-size: 18px;
    font-weight: bold;
    color: #222;
    margin-bottom: 5px;
}

.product-desc {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
}

.product-price {
    font-size: 16px;
    font-weight: bold;
    color: #ff6600;
}


/* Footer */
#footer {
    background-color: #222;
    color: white;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    padding: 50px 20px;
}

.fbox {
    flex: 1 1 250px;
    margin: 20px;
}

.fbox .heading {
    font-size: 22px;
    margin-bottom: 15px;
    color: #ff6600;
}

#ul {
    list-style: none;
}

#ul li {
    margin: 10px 0;
}

#ul li a {
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

#ul li a:hover {
    color: #ff6600;
}

.inf {
    margin: 5px 0;
    color: #ccc;
}


  </style>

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

<div id="card">

<?php


while($row = mysqli_fetch_assoc($result)) {
?>
    <div class="box">
        <img class="img" src="f admin/upload/<?php echo $row['product_img']; ?>" alt="" >
        <div class="product-info">
            <div class="product_name"><?php echo $row['product_name']; ?></div>
            <div class="product_description"><?php echo $row['product_description']; ?></div>
            <div class="product_price"><?php echo $row['product_price']; ?></div>
        </div>
    </div>
<?php } ?>

</div>

<!-- Footer -->
<div id="footer">
    <div class="fbox">
        <h1 class="heading">About us</h1>
        <p id="inf">Bridges of the World is dedicated to showcasing the most beautiful and engineering marvel bridges from around the globe.</p>
    </div>
    <div class="fbox">
        <h1 class="heading">Quick Links</h1>
        <ul id="ul">
            <li><a href="index.php">HOME</a></li>
            <li><a href="products.php">PRODUCTS</a></li>
            <li><a href="about.php">ABOUT US</a></li>
            <li><a href="contact.php">CONTACT US</a></li>
            <li><a href="login.php">LOGIN</a></li>
        </ul>
    </div>
    <div class="fbox">
        <h1 class="heading">Contact Us</h1>
        <h2 class="inf">Hassan Ali</h2>
        <p class="inf">Sindhi goth near steel town malir karachi Sindh</p>
        <h4 class="inf">0312-2295016</h4>
        <h4 class="inf">03082864925</h4>
        <h4 class="inf">Hassanalisindhi@68gmail.com</h4>
    </div>
</div>

<script>
function toggleMenu() {
    const nav = document.getElementById('nav-links');
    if (nav.style.display === "flex") {
        nav.style.display = "none";
    } else {
        nav.style.display = "flex";
        nav.style.flexDirection = "column";
    }
}
</script>

</body>
</html>

