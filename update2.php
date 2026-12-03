<?php
/* Tasty Bites Restaurant website - Update Dish (Version 2)
   Source: Project Spec items 1, 7, 9 (multi-page, per-page CSS/JS, nav menu).
   HTML structure: 02_HTML-1.pdf. CSS: web_lab4.txt (internal style + float layout).
   Dynamic date: Lecture 08 (date()). */
?>
<html>
<head>
<title>Update Dish (Version 2) - Tasty Bites Restaurant</title>
<link rel="stylesheet" type="text/css" href="style.css">
<style type="text/css">
/* Per-page CSS for Update Dish (Version 2) - Spec item 7. This style is actually used below. */
.update2-form { background-color: #EDE0C8; padding: 10px; border-radius: 20px; }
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
<h2>Update Dish (Version 2)</h2>
<p>Two steps. Step 1: enter the Id and press "Show current values" - the page shows
the dish as it is now. Step 2: change the values and press "Save new values".
Same UPDATE statement as update.php, only the form is in two steps.</p>
<div class="update2-form">
<form method="post" action="update2.php">
<label>Id:</label>
<input type="text" name="id" size="10">
<input type="submit" name="show" value="Show current values">
</form>
</div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php';
    $id = trim($_REQUEST['id']);
    if (isset($_REQUEST['show'])) {
        $sql = "SELECT * FROM dishes WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            echo "<p>Current values for Id " . $row['id'] . ": " . $row['name'] . " - " . $row['category'] . " - " . $row['price'] . " - " . $row['description'] . "</p>";
            echo "<form method='post' action='update2.php' onsubmit='return confirmUpdate2()'>";
            echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
            echo "<label>New Name:</label><input type='text' name='name' size='30' value='" . $row['name'] . "'><br>";
            echo "<label>New Category:</label><input type='text' name='category' size='30' value='" . $row['category'] . "'><br>";
            echo "<label>New Price:</label><input type='text' name='price' size='10' value='" . $row['price'] . "'><br>";
            echo "<label>New Description:</label><textarea name='description' cols='45' rows='3'>" . $row['description'] . "</textarea><br>";
            echo "<input type='submit' name='save' value='Save new values'>";
            echo "</form>";
        } else {
            echo "No dish with this Id.";
        }
    }
    if (isset($_REQUEST['save'])) {
        $name = trim($_REQUEST['name']);
        $category = trim($_REQUEST['category']);
        $price = trim($_REQUEST['price']);
        $description = trim($_REQUEST['description']);
        $sql = "UPDATE dishes SET name = '$name', category = '$category', price = '$price', description = '$description' WHERE id = '$id'";
        if (mysqli_query($conn, $sql)) { echo "Dish updated successfully."; }
        else { echo "NOT updated."; }
    }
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
/* Per-page JavaScript for Update Dish (Version 2) - Spec item 7. Plain JavaScript, Lab 6-8 style.
   This script is actually used on this page. */
function confirmUpdate2() {
    return confirm("Save the new values for this dish?");
}
</script>
</body>
</html>
