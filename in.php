<?php
error_reporting(E_ALL);
ini_set("display errors",1);
?>
<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Scientific Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calculator">

    <form action="cal.php" method="POST" id="calcForm">

        <input type="text" name="expression" id="display" readonly>

        <div class="buttons">

            <button type="button" onclick="inputVal('sin(')">sin</button>
            <button type="button" onclick="inputVal('cos(')">cos</button>
            <button type="button" onclick="inputVal('tan(')">tan</button>
            <button type="button" onclick="clearDisplay()">AC</button>

            <button type="button" onclick="inputVal('7')">7</button>
            <button type="button" onclick="inputVal('8')">8</button>
            <button type="button" onclick="inputVal('9')">9</button>
            <button type="button" onclick="inputVal('/')">÷</button>

            <button type="button" onclick="inputVal('4')">4</button>
            <button type="button" onclick="inputVal('5')">5</button>
            <button type="button" onclick="inputVal('6')">6</button>
            <button type="button" onclick="inputVal('*')">×</button>

            <button type="button" onclick="inputVal('1')">1</button>
            <button type="button" onclick="inputVal('2')">2</button>
            <button type="button" onclick="inputVal('3')">3</button>
            <button type="button" onclick="inputVal('-')">−</button>

            <button type="button" onclick="inputVal('0')">0</button>
            <button type="button" onclick="inputVal('.')">.</button>
            <button type="button" onclick="inputVal('+')">+</button>

            <button type="submit" class="equal">=</button>

        </div>

    </form>

    <a href="his.php" class="history-btn">📜 View History</a>

</div>


<script>
function inputVal(v) {
    document.getElementById('display').value += v;
}

function clearDisplay() {
    document.getElementById('display').value = "";
}
</script>

</body>
</html>

