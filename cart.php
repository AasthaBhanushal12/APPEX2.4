<?php
session_start();

$id = $_POST['food_id'];

$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;

header("Location: menu.php");
