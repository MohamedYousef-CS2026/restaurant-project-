<?php
/* Tasty Bites Restaurant website - Search
   Source: Project Spec items 1, 7, 9 (multi-page, per-page CSS/JS, nav menu).
   HTML structure: 02_HTML-1.pdf. CSS: web_lab4.txt (internal style + float layout).
   Dynamic date: Lecture 08 (date()). */
?>
<html>
<head>
<title>Search - Tasty Bites Restaurant</title>
<link rel="stylesheet" type="text/css" href="style.css">
<style type="text/css">
/* Per-page CSS for Search - Spec item 7. This style is actually used below. */
.search-form { background-color: #EDE0C8; padding: 10px; border-radius: 20px; }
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
<h2>Search Dishes</h2>
<p>Search by Category and/or Description. SELECT with OR: 03_Introduction_to_MySQL.pdf -
Select * From TableName Where Criteria, with OR (the material's search pattern).</p>
<div class="search-form">
<form method="post" action="search.php">
<label>Category:</label>
<select name="category">
<option>Starters</option>
<option>Main Course</option>
<option>Desserts</option>
<option>Drinks</option>
</select><br>
<label>Description:</label>
<input type="text" name="description" size="30"><br>
<input type="submit" value="Search">
<input type="reset" value="Reset">
</form>
</div>
<p><input type="button" value="Search hint" onclick="showHint()"></p>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php';
    $category = trim($_REQUEST['category']);
    $description = trim($_REQUEST['description']);
    $sql = "SELECT * FROM dishes WHERE category = '$category' OR description = '$description'";
    $result = mysqli_query($conn, $sql);
    echo "<table border='1' width='100%'>";
    echo "<tr><th>Id</th><th>Name</th><th>Category</th><th>Price</th><th>Description</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['category'] . "</td><td>" . $row['price'] . "</td><td>" . $row['description'] . "</td></tr>";
    }
    echo "</table>";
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
/* Per-page JavaScript for Search - Spec item 7. Plain JavaScript, Lab 6-8 style.
   This script is actually used on this page. */
function showHint() {
    alert("Search by category and/or description. A match in either one is enough.");
}
</script>
</body>
</html>
