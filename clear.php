<?php
error_reporting(E_ALL);
ini_set("display errors",1);
?>
<?php
include "db.php";
$conn->query("DELETE FROM history");
header("Location: his.php");
?>
