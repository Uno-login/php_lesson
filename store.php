<!-- store.php -->
<?php
require_once('functions.php');
// var_dump($_POST);
// exit;
// array(1) { ["content"]=> string(5) "LT会" }
// createData($_POST)-section21の「処理の振り分けとリダイレクト設定」前までは使用;
savePostedData($_POST);
header('Location: ./index.php');