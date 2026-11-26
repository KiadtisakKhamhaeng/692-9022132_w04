<?php
$pageTitle = "w04";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="grid md:grid-cols-12 gap-6 items-stretch min-h-[70vh]">
   <?php
   echo "User Agent "       .$_SERVER ["HTTP_USER_AGENT"]."<br>";
   echo "Host"              .$_SERVER ["HTTP_HOST"]."<br>";
   echo "SERVER_SOFTWARE"   .$_SERVER ["SERVER_SOFTWARE"]."<br>";
   echo "SCRIPT_FILENAME"   .$_SERVER ["SCRIPT_FILENAME"]."<br>";
   ?> 
</div>




























<?php
include 'includes/footer.php';
?>