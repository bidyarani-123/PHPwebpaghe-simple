<?php include 'header.php'; ?>
<h2>Armstrong Number Checker</h2>
<form method="POST">
    <label>Enter a number:</label>
    <input type="number" name="num" required>
    <button type="submit">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST['num'];
    $sum = 0;
    $temp = $num;
    $digits = strlen((string)$num);
    
    while ($temp != 0) {
        $rem = $temp % 10;
        $sum = $sum + pow($rem, $digits);
        $temp = (int)($temp / 10);
    }
    
    if ($num == $sum) {
        echo "<div class='result'>$num is an Armstrong number!</div>";
    } else {
        echo "<div class='result'>$num is NOT an Armstrong number.</div>";
    }
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>An Armstrong number equals the sum of its digits each raised to the power of the number of digits. The program extracts each digit using modulo 10, raises it to the power of the total digits, and adds it to a sum.</p>
</div>
</div></body></html>