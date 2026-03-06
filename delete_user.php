<?php
require 'auth_check.php';
require 'functions.php';

$id = $_GET['id'] ?? null;

if ($id && db_delete('users', $id)) {
    header("Location: dashboard.php?msg=deleted");
} else {
    header("Location: dashboard.php?msg=error");
}
exit;