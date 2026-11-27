<?php
require_once __DIR__ . '/db.php';
unset($_SESSION['hasil']);
unset($_SESSION['old_input']);
unset($_SESSION['form_error']);
header('Location: kalkulator.php');
exit;
