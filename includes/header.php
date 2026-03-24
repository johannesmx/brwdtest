<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <!-- <title>Progear Hub - XXXX</title> -->
    <title><?php echo isset($pageTitle) ? $pageTitle : "Progear Hub"; ?></title>
    <link rel="stylesheet" href="css/styles.css" />
    </head>
<body>
    <div class="main-wrapper">
        <header class="header">
            <div class="logo">
                <img src="images/logo.png" alt="Progear Hub Logo" />
            </div>

            <nav class="burger-nav">
                <input type="checkbox" id="menu-toggle" />
                <label for="menu-toggle" class="menu-icon">&#9776;</label>
                <ul class="menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="order.php">Orders</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="blog.php">Blog / Resources</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </nav>

            <div class="nav-right">
                <input type="text" placeholder="Search" />
                <img src="images/australia.png" alt="Thai" class="flag" />
                <button>Login / Sign up</button>
                <img src="images/cart-icon.png" alt="Cart" class="cart-icon" />
            </div>
        </header>

        <main class="content-area">