<?php
require_once __DIR__.'/includes/functions.php';unset($_SESSION['owner_id'],$_SESSION['owner_name']);session_regenerate_id(true);redirect('login.php');
