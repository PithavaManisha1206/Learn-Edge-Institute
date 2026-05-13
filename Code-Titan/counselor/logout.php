<?php
session_start();
session_destroy();
header("Location: ../counselor/login.php");
exit;