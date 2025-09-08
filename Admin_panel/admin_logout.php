<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: admin_signup_form.php");
exit();
