<?php
/* Tasty Bites Restaurant website - Home
   Source: Project Spec items 1, 7, 9 (multi-page, per-page CSS/JS, nav menu).
   HTML structure: 02_HTML-1.pdf. CSS: web_lab4.txt (internal style + float layout).
   Dynamic date: Lecture 08 (date()). */
?>
<html>
<head>
<title>Home - Tasty Bites Restaurant</title>
<link rel="stylesheet" type="text/css" href="style.css">
<style type="text/css">
/* Per-page CSS for Home - Spec item 7. This style is actually used below. */
.home-date { background-color: #6B7A2A; color: #FFF8E7; padding: 10px; border-radius: 20px; text-align: center; font-size: 20px; }
.home-box { background-color: #FFF3DC; padding: 10px; border-radius: 20px; }
</style>

</head>
<body>
<div id="page">
<div class="header">
<h1>Tasty Bites Restaurant</h1>
<p>Fresh food, cooked every day</p>
</div>
    <!-- Navigation menu: Spec item 9. Horizontal navbar with a dropdown.
         From Lab 4 (web_lab4.txt): .dTwo nav bar. Dropdown: CSS :hover, no JS. -->
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="about.php">About the Restaurant</a>
        <a href="menu.php">Menu</a>
        <div class="dropdown">
            <a href="add.php" class="dropbtn">Manage &#9660;</a>
            <div class="dropdown-content">
                <a href="add.php">Add New Dish</a>
                <a href="update.php">Update Dish</a>
                <a href="update2.php">Update Dish (Version 2)</a>
                <a href="delete.php">Delete Dish</a>
            </div>
        </div>
        <a href="search.php">Search</a>
    </div>

<div class="content">
<a id="top"></a>
<div class="hero">
<h2>Welcome to Tasty Bites Restaurant</h2>
</div>
<!-- Spec item 6: dynamic date on the Home page, PHP date() - Lecture 08.
     Format: l = full day name, d = day, M = month, Y = year. -->
<div class="home-date">
<p>Today is <?php echo date("l, d M Y"); ?></p>
<p>Time now: <?php echo date("h:i:s a"); ?></p>
</div>
<p>Tasty Bites Restaurant serves fresh food every day. We cook our dishes with fresh ingredients and simple recipes. Use the menu above to explore the site.</p>
<img src="images/grilled-chicken.png" width="285" height="200" alt="Grilled Chicken dish" border="1">
<img src="images/margherita-pizza.png" width="285" height="200" alt="Margherita Pizza dish" border="1">
<!-- Spec item 3: internal anchors (bookmark links) - jump to sections below. -->
<p><a href="#about-restaurant">About the restaurant</a> | <a href="#why-restaurant">Why us</a> | <a href="#start">Get started</a></p>
<div class="home-box">
<h2 id="about-restaurant">About the Restaurant</h2>
<p>Tasty Bites Restaurant is a small family restaurant. We serve starters, main courses, desserts and drinks, all cooked fresh on the day you order them.</p>
<h2 id="why-restaurant">Why eat with us</h2>
<p>Our food is fresh, our prices are simple, and our menu is easy to read. You can see every dish on this website before you visit us.</p>
<h2 id="start">Get started</h2>
<p>Go to <a href="menu.php">Menu</a> to see all the dishes, or <a href="add.php">Add New Dish</a> to add one.</p>
</div>
<div class="column"><div class="card"><h3>View</h3><p><a href="menu.php">Menu</a></p></div></div>
<div class="column"><div class="card"><h3>Add</h3><p><a href="add.php">Add New Dish</a></p></div></div>
<div class="column"><div class="card"><h3>Search</h3><p><a href="search.php">Search Dishes</a></p></div></div>
<div class="clear"></div>
<p><input type="button" value="Welcome" onclick="showWelcome()"></p>
<p><input type="button" value="Date / Time" onclick="showDateTime()"></p>

</div>
<div class="footer">
<p><a href="index.php">Back to Home</a> | Tasty Bites Restaurant | <a href="#top">Back to the top</a></p>
</div>
</div>
<script type="text/javascript" src="script.js"></script>
<script type="text/javascript">
/* Per-page JavaScript for Home - Spec item 7. Plain JavaScript, Lab 6-8 style.
   This script is actually used on this page. */
var today = new Date();
document.write("<p>JavaScript date: " + today + "</p>");
</script>
</body>
</html>
