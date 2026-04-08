<?php include 'header.php'; ?>
<h2>Leap Year Checker</h2>
<form method="POST">
    <label>Enter a year:</label>
    <input type="number" name="year" required min="1">
    <button type="submit">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST['year'];
    if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
        echo "<div class='result'>$year is a Leap Year!</div>";
    } else {
        echo "<div class='result'>$year is NOT a Leap Year.</div>";
    }
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>A leap year is exactly divisible by 4 except for century years (years ending with 00). The century year is a leap year only if it is perfectly divisible by 400. The code uses logical `AND` (`&&`) and `OR` (`||`) operators to check these conditions.</p>
</div>
</div></body></html>