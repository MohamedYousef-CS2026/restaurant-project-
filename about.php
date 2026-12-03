<?php
/* Tasty Bites Restaurant website - About
   Source: Project Spec items 1, 7, 9 (multi-page, per-page CSS/JS, nav menu).
   HTML structure: 02_HTML-1.pdf. CSS: web_lab4.txt (internal style + float layout).
   Dynamic date: Lecture 08 (date()). */
?>
<html>
<head>
<title>About - Tasty Bites Restaurant</title>
<link rel="stylesheet" type="text/css" href="style.css">
<style type="text/css">
/* Per-page CSS for About - Spec item 7. This style is actually used below. */
.about-box { background-color: #EDE0C8; padding: 10px; border-radius: 20px; }
.about-box p { color: #3B2314; }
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
<h2>About the Restaurant</h2>
<img src="images/chocolate-cake.png" width="285" height="200" alt="Chocolate Cake dish" border="1">
<p><a href="#what">What is the restaurant?</a> | <a href="#who">Who is it for?</a></p>
<div class="about-box">
<h3 id="what">What is the restaurant?</h3>
<p>Tasty Bites Restaurant is a small restaurant that serves simple, fresh food. Our menu has starters, main courses, desserts and drinks.</p>
<h3 id="who">Who is it for?</h3>
<p>This website is for our customers. They can see the menu, check the prices, and search for a dish before they visit us.</p>
</div>
<p><input type="button" value="Show / Hide more" onclick="showMore()"></p>
<div id="more" style="display:none;">
<p>We are open every day. Our kitchen cooks every dish fresh, and our prices are written next to every dish on the menu page.</p>
</div>
<ol>
<li>Starters, main courses, desserts and drinks</li>
<li>Fresh ingredients, cooked every day</li>
<li>Simple prices, shown on the menu</li>
</ol>
<ul>
<li>See the full menu with prices</li>
<li>Search for a dish by category or description</li>
</ul>

</div>
<div class="footer">
<p><a href="index.php">Back to Home</a> | Tasty Bites Restaurant | <a href="#top">Back to the top</a></p>
</div>
</div>
<script type="text/javascript" src="script.js"></script>
<script type="text/javascript">
/* Per-page JavaScript for About - Spec item 7. Plain JavaScript, Lab 6-8 style.
   This script is actually used on this page. */
function showMore() {
    var more = document.getElementById("more");
    if (more.style.display == "none") { more.style.display = "block"; }
    else { more.style.display = "none"; }
}
</script>
</body>
</html>
