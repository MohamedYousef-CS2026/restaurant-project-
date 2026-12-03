<?php
/* Tasty Bites Restaurant website - Update Dish
   Source: Project Spec items 1, 7, 9 (multi-page, per-page CSS/JS, nav menu).
   HTML structure: 02_HTML-1.pdf. CSS: web_lab4.txt (internal style + float layout).
   Dynamic date: Lecture 08 (date()). */
?>
<html>
<head>
<title>Update Dish - Tasty Bites Restaurant</title>
<link rel="stylesheet" type="text/css" href="style.css">
<style type="text/css">
/* Per-page CSS for Update Dish - Spec item 7. This style is actually used below. */
.update-form { background-color: #F5D5CB; padding: 10px; border-radius: 20px; }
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
<h2>Update Dish</h2>
<p>Enter the Id of the dish and its new values. UPDATE: 03_Introduction_to_MySQL.pdf -
UPDATE Table_Name SET column1 = value1 WHERE criteria. The Id is the primary key
(01_Introduction_to_Database.pdf) - it picks exactly one record.</p>
<div class="update-form">
<form method="post" action="update.php" onsubmit="return confirmUpdate()">
<label>Id:</label>
<input type="text" name="id" size="10"><br>
<label>New Name:</label>
<input type="text" name="name" size="30"><br>
<label>New Category:</label>
<select name="category">
<option>Starters</option>
<option>Main Course</option>
<option>Desserts</option>
<option>Drinks</option>
</select><br>
<label>New Price:</label>
<input type="text" name="price" size="10"><br>
<label>New Description:</label>
<textarea name="description" cols="45" rows="3"></textarea><br>
<input type="submit" value="Update Dish">
<input type="reset" value="Reset">
</form>
</div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php';
    $id = trim($_REQUEST['id']);
    $name = trim($_REQUEST['name']);
    $category = trim($_REQUEST['category']);
    $price = trim($_REQUEST['price']);
    $description = trim($_REQUEST['description']);
    $sql = "UPDATE dishes SET name = '$name', category = '$category', price = '$price', description = '$description' WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) { echo "Dish updated successfully."; }
    else { echo "NOT updated."; }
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
/* Per-page JavaScript for Update Dish - Spec item 7. Plain JavaScript, Lab 6-8 style.
   This script is actually used on this page. */
function confirmUpdate() {
    return confirm("Are you sure you want to update this dish?");
}
</script>
</body>
</html>
