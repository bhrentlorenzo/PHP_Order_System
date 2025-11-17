<?php
session_start();

$menu = $_SESSION["menu"];

$order = $_POST["order"];
$qty   = (int)$_POST["qty"];
$cash  = (int)$_POST["cash"];

$price = $menu[$order];

$total = $price * $qty;
$change = $cash - $total;

date_default_timezone_set("Asia/Manila");
$now = date("m/d/Y h:i:s a");

// Change frame color: red if short, black if enough
$borderColor = ($cash < $total) ? "red" : "black";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    <style>
        body {
            font-family: Arial, serif;
            font-size: 45px;
            margin: 0;
        }
        .box {
            border: 3px dotted <?= $borderColor ?>;
            padding: 40px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 60px;
            margin-top: 0;
        }
        p { margin: 25px 0; }
    </style>
</head>
<body>

<div class="box">

<?php if ($cash < $total): ?>

    <p><strong>Sorry, balance not enough.</strong></p>

<?php else: ?>

    <h1>RECEIPT</h1>

    <p><strong>Total Price: <?= $total ?></strong></p>
    <p><strong>You Paid: <?= $cash ?></strong></p>
    <p><strong>CHANGE: <?= $change ?></strong></p>

    <p><em><?= $now ?></em></p>

<?php endif; ?>

</div>

</body>
</html>
