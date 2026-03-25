<?php
require 'connect.php';
$sql = "DELETE from food_menu where foodmenuID = :foodmenuID";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':foodmenuID', $_GET['foodmenuID']);

if ($stmt->execute()) {
    $message = "Successfully Delete Food Menu" . $_GET['foodmenuID'] . ".";
} else {
    $message = "Fail to delete customer information";
}
echo $message;
$conn = null;
