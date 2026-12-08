<?php
// starting the session
session_start();
// detroying the session
session_destroy();
// directing to the index.php file
header("location:index.php");
?>