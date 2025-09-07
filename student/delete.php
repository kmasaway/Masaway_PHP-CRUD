<?php

require_once 'student.php';
$student = new Student();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($id) {
    $deleted = $student->delete($id);
}

header("Location: index.php");
exit;

?>