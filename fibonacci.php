<?php include 'header.php'; ?>
<h2>Fibonacci Sequence</h2>
<form method="POST">
    <label>Enter the number of terms:</label>
    <input type="number" name="num" required min="1">
    <button type="submit">Generate</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = $_POST['num'];
    $num1 = 0; $num2 = 1;
    echo "<div class='result'>Sequence: ";
    for ($i = 0; $i < $n; $i++) {
        echo $num1 . " ";
        $num3 = $num2 + $num1;
        $num1 = $num2;
        $num2 = $num3;
    }
    echo "</div>";
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>The Fibonacci sequence starts with 0 and 1. Every subsequent number is the sum of the previous two numbers. The program uses a loop, adding the last two variables together, printing the result, and shifting the variables forward.</p>
</div>
</div></body></html>