<?php

 include ("connection.php"); 

$query = "SELECT * FROM products";

$result = mysqli_query($con, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Website</title>
    <link rel="stylesheet" href="style.css">
</head>

<style>

/* Reset default margin and padding */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* Body */
body {
    background-color: #f5f5f5;
    color: #333;
}

/* Main Menu */
#main {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #222;
    padding: 15px 50px;
    position: sticky;
    top: 0;
    z-index: 1000;
}

#menu-icon {
    display: none;
    font-size: 28px;
    color: white;
    cursor: pointer;
}

#nav-links {
    list-style: none;
    display: flex;
    gap: 25px;
    justify-content: flex-end;
    flex: 1;
}

#nav-links li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

#nav-links li a:hover {
    color: #ff6600;
}

/* slider

/* Hero Section */
#hero {
    position: relative;
    width: 100%;
    height: 80vh; /* Full screen ka 80% height */
    overflow: hidden;
}

#hero .hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Image ko properly cover karne ke liye */
    filter: brightness(70%); /* Dark overlay effect */
    transition: transform 0.5s ease;
}

#hero:hover .hero-img {
    transform: scale(1.05); /* Slight zoom effect on hover */
}

#hero .hero-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    max-width: 90%;
}

#hero .hero-text h1 {
    font-size: 3rem;
    margin-bottom: 20px;
    font-weight: bold;
}

#hero .hero-text p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

#hero .hero-text .btn {
    padding: 12px 30px;
    background-color: #ff6600;
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: 0.3s;
}

#hero .hero-text .btn:hover {
    background-color: #e65c00;
    transform: scale(1.05);
}

/* Responsive Hero Section */
@media (max-width: 768px) {
    #hero {
        height: 60vh;
    }

    #hero .hero-text h1 {
        font-size: 2rem;
    }

    #hero .hero-text p {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    #hero {
        height: 50vh;
    }

    #hero .hero-text h1 {
        font-size: 1.5rem;
    }

    #hero .hero-text p {
        font-size: 0.9rem;
    }

    #hero .hero-text .btn {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
}





*/

/* Responsive Menu */
@media (max-width: 768px) {
    #menu-icon {
        display: block;
    }
    #nav-links {
        display: none;
        flex-direction: column;
        background-color: #222;
        position: absolute;
        top: 60px;
        right: 0;
        width: 200px;
        text-align: right;
        padding: 20px;
        border-radius: 0 0 0 10px;
    }
    #nav-links li {
        margin: 15px 0;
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

    <div id="menu-icon" onclick="toggleMenu()">☰</div>

    <ul id="nav-links">
        <li><a href="index.php">HOME</a></li>
        <li><a href="products.php">PRODUCTS</a></li>
        <li><a href="about.php">ABOUT US</a></li>
        <li><a href="contact.php">CONTACT US</a></li>
         <li><a href="login.php">LOGIN</a></li>
        <li><a href="register.php"> </a></li>
    </ul>

</div>

<div id="hero">
    <img src="furniture admin/upload/" alt="" >


    <div class="hero-text">
       
        <h1>Transform Your Space</h1>
        <p>Modern Furniture for Your Dream Home</p>
        <a href="products.php" class="btn">Shop Now</a>
    </div>
</div>


<!-- Card Section -->


<div id="card">

<?php


while($row = mysqli_fetch_assoc($result)) {
?>
    <div class="box">
        <img class="img" src="f admin/upload/<?php echo $row['Product_Img']; ?>" alt="" >
        <div class="product-info">
            <div class="product-name"><?php echo $row['Product_Name']; ?></div>
            <div class="product-desc"><?php echo $row['Product_Description']; ?></div>
            <div class="product-price"><?php echo $row['Product_Price']; ?></div>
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