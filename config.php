<?php
$servername = "localhost"; // غالباً يبقى هكذا في نيم تشيب
$username = "Hanezwre"; 
$password = "HaneRazSara"; 
$dbname = "اhanezwre_saudi_discovery"; 

// الربط (بدون بورت 3307 لأن السيرفرات تستخدم 3306)
$conn = mysqli_connect($servername, $username, $password, $dbname); 
?>
