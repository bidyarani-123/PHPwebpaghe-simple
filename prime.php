<?php include 'header.php'; ?>
<h2>Prime Number Checker</h2>
<form method="POST">
    <label>Enter a number:</label>
    <input type="number" name="num" required min="2">
    <button type="submit">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = $_POST['num'];
    $isPrime = true;
    for ($i = 2; $i <= $n/2; $i++) {
        if ($n % $i == 0) {
            $isPrime = false;
            break;
        }
    }
    if ($isPrime) {
        echo "<div class='result'>$n is a Prime Number.</div>";
    } else {
        echo "<div class='result'>$n is NOT a Prime Number.</div>";
    }
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>A prime number is only divisible by 1 and itself. The program checks if any number from 2 up to half of the input number divides evenly into it using the modulo (`%`) operator. If it does, it's not prime.</p>
</div>
</div></body></html>