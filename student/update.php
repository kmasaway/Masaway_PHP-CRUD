<?php
require_once 'student.php';
$student = new Student();

$id = $_GET['id'] ?? null;
$data = $student->getById($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $email = $_POST['email'];

    if ($student->update($id, $first_name, $email)) {
        header("Location: index.php?updated=1");
        exit;
    } else {
        $error = "Failed to update student.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            height: 100vh; /* full screen */
            display: flex;
            align-items: center;   /* vertical center */
            justify-content: center; /* horizontal center */
            margin: 0;
        }
        .card {
            width: 100%;
            max-width: 500px; /* card size */
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: 600;
            color: #333;
        }
        .form-control {
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="card p-4">
    <h2 class="text-center mb-4">Update Student</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <!-- First Name -->
        <div class="mb-3">
            <label for="first_name" class="form-label">First Name</label>
            <input 
                type="text" 
                class="form-control" 
                id="first_name" 
                name="first_name" 
                value="<?= htmlspecialchars($data['first_name']); ?>" 
                placeholder="Enter first name"
                required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                class="form-control" 
                id="email" 
                name="email" 
                value="<?= htmlspecialchars($data['email']); ?>" 
                placeholder="Enter email address"
                required>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-secondary">Back to List</a>
            <button type="submit" class="btn btn-success">Update</button>
        </div>
    </form>
</div>

</body>
</html>
