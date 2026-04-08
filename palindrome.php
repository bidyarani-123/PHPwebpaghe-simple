<?php include 'header.php'; ?>
<h2>Palindrome Checker</h2>
<form method="POST">
    <label>Enter a string or number:</label>
    <input type="text" name="str" required>
    <button type="submit">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $str = strval($_POST['str']);
    $rev = strrev($str);
    if ($str === $rev) {
        echo "<div class='result'>'$str' is a Palindrome!</div>";
    } else {
        echo "<div class='result'>'$str' is NOT a Palindrome.</div>";
    }
}
?>

<div class="explanation">
    <h3>How it works:</h3>
    <p>A palindrome reads the same forwards and backwards. The program takes the input, reverses it using PHP's built-in `strrev()` function, and checks if the reversed string matches the original string.</p>
</div>
</div></body></html>