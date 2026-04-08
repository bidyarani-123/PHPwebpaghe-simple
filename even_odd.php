<?php include 'header.php'; ?>
<h2>Even or Odd Checker</h2>
<form method="POST">
    <label>Enter a whole number:</label>
    <input type="number" name="num" required>
    <button type="submit">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = $_POST['num'];
    if ($n % 2 == 0) {
        echo "<div class='result'>$n is an EVEN number.</div>";
    } else {
        echo "<div class='result'>$n is an ODD number.</div>";
    }
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>The program uses the modulo operator (`%`) which finds the remainder of division. If dividing the number by 2 leaves a remainder of 0, it is even. Otherwise, it is odd.</p>
</div>
</div></body></html>