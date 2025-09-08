<?php
require_once 'SQL/db_connect.php'; // You may need to adjust the path

function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

$response = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = isset($_POST['role']) && in_array($_POST['role'], ['user', 'owner']) ? $_POST['role'] : 'user';

    $conn = db_connect();

    // Check if username or email exists
    $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $error = 'Username or email already exists.';
    } else {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $status = 'active';
        $stmt = $conn->prepare('INSERT INTO users (username, email, password, full_name, role, status) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssss', $username, $email, $hashed, $full_name, $role, $status);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }

    if (is_ajax()) {
        header('Content-Type: application/json');
        if (!empty($success)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $error]);
        }
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Camp Ceylon</title>
    <link rel="stylesheet" href="CSS/Home.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-[#FBFFF1] flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Sign Up for Camp Ceylon</h2>
        <?php if (!empty($error)): ?>
            <div class="mb-4 text-red-600 text-center font-semibold"><?php echo $error; ?></div>
        <?php elseif (!empty($success)): ?>
            <div class="mb-4 text-green-600 text-center font-semibold">Registration successful! You can now log in.</div>
            <div class="text-center mt-4">
                <a href="Home.html" class="bg-primary text-white px-6 py-2 rounded-lg font-semibold hover:bg-dark transition-colors duration-200">Go to Login</a>
            </div>
        <?php else: ?>
        <form action="signup.php" method="POST" class="space-y-4">
            <input type="text" name="full_name" placeholder="Full Name" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
            <input type="text" name="username" placeholder="Username" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
            <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
            <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Register as:</label>
                <select name="role" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="user">User</option>
                    <option value="owner">Campsite Owner</option>
                </select>
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-dark transition-colors duration-200">Sign Up</button>
        </form>
        <div class="text-center mt-4 text-gray-600">
            Already have an account?
            <a href="Home.html" class="text-primary font-semibold hover:underline ml-1">Login</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html> 