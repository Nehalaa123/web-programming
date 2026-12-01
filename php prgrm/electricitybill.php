<html>
<body>

<table border="1">
<tr>
    <th>UNITS</th>
    <th>ELECTRICITY BILL</th>
</tr>
<tr>
    <td>Below 100</td>
    <td>Rs. 200</td>
</tr>
<tr>
    <td>101-150</td>
    <td>Rs. 2.50 per unit</td>
</tr>
<tr>
    <td>151-200</td>
    <td>Rs. 3.00 per unit</td>
</tr>
<tr>
    <td>Above 200</td>
    <td>Rs. 4.00 per unit</td>
</tr>
</table>

<form method="post" action="">
    Units: <input type="number" name="units" min="0" required>
    <button type="submit">Send</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $units = (int)($_POST['units'] ?? 0);

    echo "Units: " . $units;

    if ($units <= 100) {
        $bill = 200;
    }
    elseif ($units <= 150) {
        $bill = ($units - 100) * 2.50;
    }
    elseif ($units <= 200) {
        $bill = ($units - 150) * 3.00;
    }
    else {
        $bill = ($units - 200) * 4.00;
    }

    echo "<br>Electricity Bill = Rs." . $bill;
}
?>

</body>
</html>
