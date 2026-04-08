<?php include 'header.php'; ?>
<h2>Real Number (Pos/Neg/Zero) Checker</h2>
<form method="POST">
    <label>Enter a real number:</label>
    <input type="text" name="num" required>
    <button type="submit">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = $_POST['num'];
    if (is_numeric($n)) {
        if ($n > 0) echo "<div class='result'>$n is a Positive Real Number.</div>";
        elseif ($n < 0) echo "<div class='result'>$n is a Negative Real Number.</div>";
        else echo "<div class='result'>The number is Zero.</div>";
    } else {
        echo "<div class='result'>Please enter a valid number.</div>";
    }
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>This program uses PHP's `is_numeric()` to ensure the input is a valid real number. It then uses simple `if/else` logic to check if the value is greater than zero, less than zero, or exactly zero.</p>
</div>
</div></body></html>