<?php
error_reporting(E_ALL);
ini_set("display errors",1);
?>
<?php
include "db.php";

$exp = $_POST['expression'];

// JS-style trig fix
$exp = str_replace("sin", "sind", $exp);
$exp = str_replace("cos", "cosd", $exp);
$exp = str_replace("tan", "tand", $exp);

// Define trig functions (degree)
function sind($x) { return sin(deg2rad($x)); }
function cosd($x) { return cos(deg2rad($x)); }
function tand($x) { return tan(deg2rad($x)); }

// Evaluate
$result = eval("return $exp;");

// Store in DB
$conn->query("INSERT INTO history(expression, result) VALUES('$exp','$result')");

// Send back to calculator with result
echo "<script>
        window.location.href='in.php';
        alert('Result: $result');
      </script>";
?>
