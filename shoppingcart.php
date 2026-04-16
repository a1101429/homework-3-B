<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>shoppingcart.php</title>
</head>
<body style="background-color:#FFC04D;">

<table border="1" cellpadding="5">
    <tr style="background-color:#9CF; font-weight:bold;">
        <td>功能</td>
        <td>編號</td>
        <td>名稱</td>
        <td>價格</td>
        <td>數量</td>
    </tr>

    <?php
    $total = 0;
    $row_colors = ['#9F9', '#F9F', '#FF9', '#9FF'];
    $i = 0;

    if (isset($_COOKIE['cart']) && count($_COOKIE['cart']) > 0) {
        foreach ($_COOKIE['cart'] as $pid => $val) {
            $parts  = explode('|', $val);
            $name   = $parts[0];
            $price  = (int)$parts[1];
            $qty    = (int)$parts[2];
            $total += $price * $qty;
            $color  = $row_colors[$i % count($row_colors)];
            echo "<tr style='background-color:$color;'>";
            echo "<td><a href='delete.php?pid=$pid'>刪除</a></td>";
            echo "<td>$pid</td>";
            echo "<td>$name</td>";
            echo "<td>$price</td>";
            echo "<td>$qty</td>";
            echo "</tr>";
            $i++;
        }
    } else {
        echo "<tr><td colspan='5' align='center'>購物車是空的</td></tr>";
    }
    ?>

    <tr style="background-color:#FF9;">
        <td colspan="5" align="right">
            總金額 = NT$<?= $total ?>元
        </td>
    </tr>
</table>

<p>| <a href="catalog.php">商品目錄</a> | <a href="shoppingcart.php">檢視購物車</a> |</p>

</body>
</html>
