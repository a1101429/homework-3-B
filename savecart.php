<?php
session_start();

// 商品資料表
$products = [
    'S001' => ['name' => '10吋平板電腦',      'price' => 12000],
    'S002' => ['name' => '15.6吋筆記型電腦',  'price' => 27000],
    'S003' => ['name' => 'iPhone智慧型手機',   'price' => 21000],
];

// 從 catalog.php 表單取得資料，並存入 Session 變數
$pid = $_POST['pid'];
$qty = (int)$_POST['qty'];
$_SESSION['pid'] = $pid;
$_SESSION['qty'] = $qty;

// 取得 Session 變數，查詢商品資訊
$name  = $products[$pid]['name'];
$price = $products[$pid]['price'];

// 若該商品已在購物車，累加數量
$existing_qty = 0;
if (isset($_COOKIE['cart'][$pid])) {
    $parts = explode('|', $_COOKIE['cart'][$pid]);
    $existing_qty = (int)$parts[2];
}
$new_qty = $existing_qty + $qty;

// 新增（或更新）陣列 Cookie，格式：名稱|價格|數量
setcookie("cart[$pid]", "$name|$price|$new_qty", time() + 3600, '/');

// 轉址到購物車頁面
header('Location: shoppingcart.php');
exit;
?>