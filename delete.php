<?php
// 從超連結取得要刪除的商品編號
$pid = $_GET['pid'];

// 將該 Cookie 的過期時間設為過去，瀏覽器即會刪除它
setcookie("cart[$pid]", "", time() - 3600, '/');

// 轉址回購物車頁面
header('Location: shoppingcart.php');
exit;
?>
