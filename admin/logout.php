<?php
/* =============================================
   RK Interiors — logout.php
   ============================================= */

require_once 'config/db.php';  
require_once 'includes/auth.php';

logout();
header('Location: login.php');
exit;