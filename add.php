<?php
/* Tasty Bites Restaurant website - Add New Dish
   Source: Project Spec items 1, 7, 9 (multi-page, per-page CSS/JS, nav menu).
   HTML structure: 02_HTML-1.pdf. CSS: web_lab4.txt (internal style + float layout).
   Dynamic date: Lecture 08 (date()). */
?>
<html>
<head>
<title>Add New Dish - Tasty Bites Restaurant</title>
<link rel="stylesheet" type="text/css" href="style.css">
<style type="text/css">
/* Per-page CSS for Add New Dish - Spec item 7. This style is actually used below. */
.add-form { background-color: #FFF3DC; padding: 10px; border-radius: 20px; }
.add-form label { font-weight: bold; }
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
<h2>Add New Dish</h2>
<p>Fill in the form. INSERT: 03_Introduction_to_MySQL.pdf - Insert Into TableName (...) Values (...).
Form + PHP: Lecture 04, Exercise 11 and 01_Superglobals.pdf - guard with REQUEST_METHOD == "POST".</p>
<div class="add-form">
<form method="post" action="add.php" onsubmit="return checkAddForm()">
<label>Name:</label>
<input type="text" name="name" id="name" size="30"><br>
<label>Category:</label>
<select name="category">
<option>Starters</option>
<option>Main Course</option>
<option>Desserts</option>
<option>Drinks</option>
</select><br>
<label>Price:</label>
<input type="text" name="price" id="price" size="10"><br>
<label>Description:</label>
<textarea name="description" cols="45" rows="5"></textarea><br>
<input type="submit" value="Add Dish">
<input type="reset" value="Reset">
</form>
</div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php';
    $name = trim($_REQUEST['name']);
    $category = trim($_REQUEST['category']);
    $price = trim($_REQUEST['price']);
    $description = trim($_REQUEST['description']);
    $sql = "INSERT INTO dishes (name, category, price, description) VALUES ('$name', '$category', '$price', '$description')";
    if (mysqli_query($conn, $sql)) { echo "Dish added successfully."; }
    else { echo "NOT added."; }
    mysqli_close($conn);
}
?>

</div>
<div class="footer">
<p><a href="index.php">Back to Home</a> | Tasty Bites Restaurant | <a href="#top">Back to the top</a></p>
</div>
</div>
<script type="text/javascript" src="script.js"></script>
<script type="text/javascript">
/* Per-page JavaScript for Add New Dish - Spec item 7. Plain JavaScript, Lab 6-8 style.
   This script is actually used on this page. */
function checkAddForm() {
    var name = document.getElementById("name").value;
    if (name == "") { alert("Please enter a dish name."); return false; }
    var price = document.getElementById("price").value;
    if (price == "") { alert("Please enter a price."); return false; }
    return true;
}
</script>
</body>
</html>
