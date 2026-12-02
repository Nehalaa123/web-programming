<html>
<head>
<title>employee salary allowances</title>
</head>
<body>
<form method ="post">
Basic Salary : <input type = "number" name = "basic"> <br><br>
<input type = "submit" name = "submit" value="calculate"> <br><br>
</form>

<?php
if(isset($_POST['submit']))
{
$basic = $_POST['basic'];


$hra = $basic * 20/100;
$da = $basic * 10/100;
$deduction = $basic * 5/100;

$gross = $basic + $hra + $da;
$net = $gross - $deduction;

echo "Basic Salary : Rs. $basic <br>";
echo "HRA : Rs.  $hra <br>";
echo "Da : Rs.  $hra <br>";
echo "Deduction : Rs.  $deduction <br>";
echo "Gross Salary : Rs.  $gross <br>";
echo "Net Salary : Rs.  $net <br>";

}
?>
</body>
</html>