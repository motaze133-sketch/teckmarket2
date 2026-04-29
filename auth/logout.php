<?php
session_start();
session_destroy();
header('Location: /techmarket/index.php');
exit();