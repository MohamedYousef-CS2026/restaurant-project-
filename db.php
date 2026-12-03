<?php
/* db.php - database connection. ONE file, used by all CRUD pages.
   Source: Project Spec item 10 (PHP + MySQL). The SQL itself is from
   03_Introduction_to_MySQL.pdf. The connection code was NOT in the section
   material - it is the standard minimal way to run that SQL, kept in this
   one file so it is easy to explain: open a connection, then run a query.
   Lecture 04, Exercise 10: a function/code saved in one file and used in
   another file - the same file-reuse idea, with include. */
$dbhost = "localhost";      // CHANGE on InfinityFree: the MySQL host they give you
$dbuser = "root";           // CHANGE: your database username
$dbpass = "";               // CHANGE: your database password
$dbname = "restaurant_db";       // CHANGE: your database name

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn) {
    echo "Database connection failed.";
    exit;
}
?>
