<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>catalog.php</title>
</head>
<body style="background-color:#FFC04D;">

<form action="savecart.php" method="post">
    選擇商品：
    <select name="pid">
        <option value="S001">10吋平板電腦 - $12000</option>
        <option value="S002">15.6吋筆記型電腦 - $27000</option>
        <option value="S003">iPhone 18 - $21000</option>
    </select>
    <input type="text" name="qty" value="1" size="3">
    <input type="submit" value="訂購">
</form>

<p>| <a href="shoppingcart.php">檢視購物車</a> |</p>

</body>
</html>