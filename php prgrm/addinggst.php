<html>
<head>
<title>adding gst</title>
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

$gst= $amt * 18/100;
$final = $amt + $gst;

echo "Orginal Amount : Rs. $amt <br>";
echo "GST (18%) : Rs.  $gst <br>";
echo "Final Amount : Rs. $final";
}
?>
</body>
</html>