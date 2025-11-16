<?php
session_start();
$data = json_decode(file_get_contents('php://input'), true);
if (is_array($data)) {
  $_SESSION['cart'] = array_map('intval', $data);
}
