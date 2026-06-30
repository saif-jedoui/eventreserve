<?php
require_once 'includes/auth.php';

logUserOut();
header('Location: index.php');
exit;
