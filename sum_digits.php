<?php include 'header.php'; ?>
<h2>Sum of Digits</h2>
<form method="POST">
    <label>Enter a number:</label>
    <input type="number" name="num" required>
    <button type="submit">Calculate</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = abs($_POST['num']);
    $sum = 0;
    $temp = $num;
    
    while ($temp > 0) {
        $sum += $temp % 10;
        $temp = (int)($temp / 10);
    }
    echo "<div class='result'>The sum of the digits is: $sum</div>";
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>The program uses a `while` loop. It isolates the last digit of the number using `% 10`, adds it to the running total, and then removes that last digit by dividing the number by 10 until the number hits 0.</p>
</div>
</div></body></html>