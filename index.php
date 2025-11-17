<?php
session_start();

// Store menu in session
if (!isset($_SESSION["menu"])) {
    $_SESSION["menu"] = [
        "Burger" => 50,
        "Fries"  => 75,
        "Steak"  => 150
    ];
}

$menu = $_SESSION["menu"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    <style>
        table, th, td {
            border: 2px solid black;
            border-collapse: collapse;
            padding: 5px;
            font-size: 20px;
        }
        body { 
            font-family: "Times New Roman", serif;
            font-size: 22px; }
        input, select { font-size: 20px; }
    </style>
</head>
<body>

<h1>Menu</h1>

<table>
    <tr>
        <th>Order</th>
        <th>Amount</th>
    </tr>

    <?php foreach ($menu as $item => $price): ?>
        <tr>
            <td><?= $item ?></td>
            <td><?= $price ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br><br>

<form action="handleForm.php" method="POST">

    <label>Select an order</label>
    <select name="order">
        <?php foreach ($menu as $item => $price): ?>
            <option value="<?= $item ?>"><?= $item ?></option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Quantity</label>
    <input type="number" name="qty" value="">

    <br><br>

    <label>Cash</label>
    <input type="number" name="cash" value="">

    <br><br>

    <input type="submit" value="Submit">

</form>

</body>
</html>
