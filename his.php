<?php
error_reporting(E_ALL);
ini_set("display errors",1);
?>
<?php
include "db.php";
$data = $conn->query("SELECT * FROM history ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Calculation History</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="history-container">
<h2>📜 Calculation History</h2>

<table>
<tr>
    <th>Expression</th>
    <th>Result</th>
    <th>Time</th>
</tr>

<?php while($row = $data->fetch_assoc()) { ?>
<tr>
    <td><?= $row['expression'] ?></td>
    <td><?= $row['result'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>

</table>

<a href="clear.php" class="delete-btn">🗑 Clear All History</a>
<a href="in.php" class="back-btn">⬅ Back</a>

</div>

</body>
</html>
