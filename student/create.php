<?php
require_once 'student.php';
$student = new Student();   

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $email = $_POST['email'];

    if ($student->create($first_name, $email)) {
        header("Location: index.php?success=1");
        exit;
    } else {
        $error = "Failed to create student. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            height: 100vh; /* full height */
            display: flex;
            align-items: center;  /* vertical center */
            justify-content: center; /* horizontal center */
            margin: 0;
        }
        .card {
            width: 100%;
            max-width: 500px; /* form width */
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
    <h2 class="text-center mb-4">Create Student</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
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
                placeholder="Enter email address"
                required>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-secondary">Back to List</a>
            <button type="submit" class="btn btn-success">Create</button>
        </div>
    </form>
</div>

</body>
</html>
