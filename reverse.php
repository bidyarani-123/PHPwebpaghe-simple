<?php include 'header.php'; ?>
<h2>Reverse a Number</h2>
<form method="POST">
    <label>Enter a number:</label>
    <input type="number" name="num" required>
    <button type="submit">Reverse</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST['num'];
    $rev = 0;
    $temp = abs($num);
    
    while ($temp > 0) {
        $rem = $temp % 10;
        $rev = ($rev * 10) + $rem;
        $temp = (int)($temp / 10);
    }
    if ($num < 0) $rev = -$rev; // Preserve negative sign
    echo "<div class='result'>The reversed number is: $rev</div>";
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>We extract the last digit using `% 10`. We then multiply our current reversed number by 10 to shift it one decimal place to the left, and add the extracted digit. We repeat this by dividing the original number by 10.</p>
</div>
</div></body></html>