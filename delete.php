<?php
require 'connect.php';
if (isset($_GET['fish_id'])) {
    $fish_id = $_GET['fish_id'];

    $sql = 'DELETE FROM fish WHERE fish_id = :fish_id';

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':fish_id', $fish_id);
    $stmt->execute();
    echo "<script>alert('ลบข้อมูลสำเร็จ'); window.location='allfish.php';</script>";

}
?>