<html>
<head>
<title>shopping discount</title>
</head>
<body>
<form method ="post">
Enter Amount : <input type = "number" name = "amt"> <br><br>
<input type = "submit" name = "submit" value="calculate"> <br><br>
</form>

<?php
if(isset($_POST['submit']))
{
$amt = $_POST['amt'];


if($amt >=5000)
$discount = $amt * 20 / 100;
else if($amt >=3000)
$discount = $amt * 10 / 100;
else
$discount = $amt * 5 / 100;

$final = $amt - $discount;

echo "Shopping Amount : Rs. $amt <br>";
echo "Discount : Rs.  $discount <br>";
echo "Final Amount : Rs. $final";
}
?>
</body>
</html>