<?php include 'header.php'; ?>
<h2>Factorial Calculator</h2>
<form method="POST">
    <label>Enter a positive integer:</label>
    <input type="number" name="num" required min="0">
    <button type="submit">Calculate</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = $_POST['num'];
    $factorial = 1;
    for ($x = $n; $x >= 1; $x--) {
        $factorial = $factorial * $x;
    }
    echo "<div class='result'>Factorial of $n is $factorial.</div>";
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>The factorial of a non-negative integer n, denoted by n!, is the product of all positive integers less than or equal to n. A `for` loop multiplies the current total by every number descending from n down to 1.</p>
</div>
</div></body></html>