<!DOCTYPE html>
<html>
<head>
<title>PHP Exercises by Shawn Miranda</title>
<style>
body {
font-family: 'Courier New', Courier, monospace;
background-color: #ffffff;
color: #333;
margin: 20px;
}
.container {
max-width: 800px;
margin: 0 auto;
background-color: #FFB6C1;
padding: 20px 40px;
border-radius: 8px;
box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
h1 {
color: #673147;
text-align: center;
border-bottom: 2px solid #e9ecef;
padding-bottom: 10px;
}
h2 {
color: #673147;
border-left: 5px solid #9F2B68;
padding-left: 10px;
margin-top: 30px;
}
pre {
background-color: #e9ecef;
padding: 15px;
border-radius: 4px;
overflow-x: auto;
white-space: pre-wrap;
font-size: 1.1em;
}
form {
margin-top: 10px;
}
input[type="text"], input[type="number"] {
padding: 6px;
border-radius: 4px;
border: 1px solid #ccc;
margin: 5px 0;
}
input[type="submit"] {
background-color: #9F2B68;
color: white;
border: none;
padding: 8px 16px;
border-radius: 4px;
cursor: pointer;
}
input[type="submit"]:hover {
background-color: #673147;
}
</style>
</head>
<body>
<div class="container">
<h1>PHP Exercises by Shawn Miranda</h1>

<?php
function display_result($title, $content) {
echo "<h3>$title</h3>";
echo "<pre>$content</pre>";
}
?>

<h2>1. Introduce Yourself</h2>
<form method="post">
Name: <input type="text" name="name"><br>
Age: <input type="number" name="age"><br>
Favorite Color: <input type="text" name="color"><br>
<input type="submit" name="submit1" value="Submit">
</form>
<?php
if (isset($_POST['submit1'])) {
$name = $_POST['name'];
$age = $_POST['age'];
$color = $_POST['color'];
$output1 = "Hi, I'm $name, I am $age years old, and my favorite color is $color.";
display_result("Result", $output1);
}
?>

<h2>2. Simple Math</h2>
<form method="post">
Number A: <input type="number" name="a"><br>
Number B: <input type="number" name="b"><br>
<input type="submit" name="submit2" value="Calculate">
</form>
<?php
if (isset($_POST['submit2'])) {
$a = $_POST['a'];
$b = $_POST['b'];
$sum = $a + $b;
$diff = $a - $b;
$prod = $a * $b;
$quot = $b != 0 ? $a / $b : "undefined (divide by zero)";
$output2 = "Given numbers $a and $b:\nSum: $sum\nDifference: $diff\nProduct: $prod\nQuotient: $quot";
display_result("Result", $output2);
}
?>

<h2>3. Area and Perimeter of a Rectangle</h2>
<form method="post">
Length: <input type="number" name="length"><br>
Width: <input type="number" name="width"><br>
<input type="submit" name="submit3" value="Calculate">
</form>
<?php
if (isset($_POST['submit3'])) {
$length = $_POST['length'];
$width = $_POST['width'];
$area = $length * $width;
$perimeter = 2 * ($length + $width);
$output3 = "Rectangle (Length: $length, Width: $width):\nArea: $area square units\nPerimeter: $perimeter units";
display_result("Result", $output3);
}
?>

<h2>4. Temperature Converter</h2>
<form method="post">
Celsius: <input type="number" name="celsius"><br>
<input type="submit" name="submit4" value="Convert">
</form>
<?php
if (isset($_POST['submit4'])) {
$c = $_POST['celsius'];
$f = ($c * 9/5) + 32;
$output4 = "$c°C is equal to " . number_format($f, 2) . "°F.";
display_result("Result", $output4);
}
?>

<h2>5. Swapping Variables</h2>
<form method="post">
X: <input type="text" name="x"><br>
Y: <input type="text" name="y"><br>
<input type="submit" name="submit5" value="Swap">
</form>
<?php
if (isset($_POST['submit5'])) {
$x = $_POST['x'];
$y = $_POST['y'];
$before = "Before Swap: x = $x, y = $y";
$temp = $x;
$x = $y;
$y = $temp;
$after = "After Swap: x = $x, y = $y";
display_result("Result", "$before\n$after");
}
?>

<h2>6. Salary Calculator</h2>
<form method="post">
Basic Salary: <input type="number" name="basic"><br>
Allowance: <input type="number" name="allowance"><br>
Deduction: <input type="number" name="deduction"><br>
<input type="submit" name="submit6" value="Compute">
</form>
<?php
if (isset($_POST['submit6'])) {
$basic = $_POST['basic'];
$allowance = $_POST['allowance'];
$deduction = $_POST['deduction'];
$net = ($basic + $allowance) - $deduction;
$output6 = "Basic Salary: $" . number_format($basic, 2) . "\nAllowance: $" . number_format($allowance, 2) . "\nDeduction: $" . number_format($deduction, 2) . "\n----------------------\nNet Salary: $" . number_format($net, 2);
display_result("Result", $output6);
}
?>

<h2>7. BMI Calculator</h2>
<form method="post">
Weight (kg): <input type="number" name="weight" step="0.1" required><br>
Height (cm): <input type="number" name="height" step="0.1" required><br>
<input type="submit" name="submit7" value="Compute BMI">
</form>

<?php
if (isset($_POST['submit7'])) {
$w = floatval($_POST['weight']);
$h_cm = floatval($_POST['height']);

if ($w > 0 && $h_cm > 0) {
$h_m = $h_cm / 100;
$bmi = $w / ($h_m * $h_m);

if ($bmi < 18.5) {
$status = "Underweight";
} elseif ($bmi < 25) {
$status = "Normal weight";
} elseif ($bmi < 30) {
$status = "Overweight";
} else {
$status = "Obese";
}

$output7 = "Weight: $w kg<br>"
. "Height: $h_cm cm<br>"
. "BMI: " . number_format($bmi, 2) . "<br>"
. "Status: $status";
} else {
$output7 = "⚠️ Please enter valid numbers greater than zero for both weight and height.";
}

display_result("Result", $output7);
}
?>


<h2>8. String Manipulation</h2>
<form method="post">
Enter Sentence: <input type="text" name="sentence"><br>
<input type="submit" name="submit8" value="Process">
</form>
<?php
if (isset($_POST['submit8'])) {
$sentence = $_POST['sentence'];
$output8 = "Original: \"$sentence\"\nCharacter Count: " . strlen($sentence) . "\nWord Count: " . str_word_count($sentence) . "\nUppercase: " . strtoupper($sentence) . "\nLowercase: " . strtolower($sentence);
display_result("Result", $output8);
}
?>

<h2>9. Bank Account Simulation</h2>
<form method="post">
Initial Balance: <input type="number" name="balance" step="0.01"><br>
Deposit: <input type="number" name="deposit" step="0.01"><br>
Withdraw: <input type="number" name="withdraw" step="0.01"><br>
<input type="submit" name="submit9" value="Simulate">
</form>
<?php
if (isset($_POST['submit9'])) {
$balance = $_POST['balance'];
$deposit = $_POST['deposit'];
$withdraw = $_POST['withdraw'];
$balance += $deposit;
$balance -= $withdraw;
$output9 = "After Deposit and Withdrawal:\nFinal Balance: ₱" . number_format($balance, 2);
display_result("Result", $output9);
}
?>

<h2>10. Simple Grading System</h2>
<form method="post">
Math: <input type="number" name="math"><br>
English: <input type="number" name="english"><br>
Science: <input type="number" name="science"><br>
<input type="submit" name="submit10" value="Compute Grade">
</form>
<?php
if (isset($_POST['submit10'])) {
$m = $_POST['math'];
$e = $_POST['english'];
$s = $_POST['science'];
$avg = ($m + $e + $s) / 3;
if ($avg >= 90) $grade = "A";
elseif ($avg >= 80) $grade = "B";
elseif ($avg >= 70) $grade = "C";
elseif ($avg >= 60) $grade = "D";
else $grade = "F";
$output10 = "Average: " . number_format($avg, 2) . "\nGrade: $grade";
display_result("Result", $output10);
}
?>

<h2>11. Currency Converter</h2>
<form method="post">
PHP Amount: <input type="number" name="php" step="0.01"><br>
<input type="submit" name="submit11" value="Convert">
</form>
<?php
if (isset($_POST['submit11'])) {
$php = $_POST['php'];
$usd = $php * 0.017;
$eur = $php * 0.014;
$jpy = $php * 2.56;
$output11 = "₱" . number_format($php, 2) . " PHP = $" . number_format($usd, 2) . " USD\n€" . number_format($eur, 2) . " EUR\n¥" . number_format($jpy, 2) . " JPY";
display_result("Result", $output11);
}
?>

<h2>12. Travel Cost Estimator</h2>
<form method="post">
Distance (km): <input type="number" name="distance"><br>
Consumption (km/L): <input type="number" name="consumption" step="0.1"><br>
Fuel Price (₱/L): <input type="number" name="price" step="0.01"><br>
<input type="submit" name="submit12" value="Estimate">
</form>
<?php
if (isset($_POST['submit12'])) {
$distance = $_POST['distance'];
$cons = $_POST['consumption'];
$price = $_POST['price'];
$fuel_needed = $distance / $cons;
$cost = $fuel_needed * $price;
$output12 = "Distance: $distance km\nFuel Needed: " . number_format($fuel_needed, 2) . " L\nEstimated Cost: ₱" . number_format($cost, 2);
display_result("Result", $output12);
}
?>

</div>
</body>
</html>