<?php
session_start();
require_once 'SQL/db_connect.php'; // Path to your DB connection
require_once 'libs/jwt_config.php'; // JWT configuration

function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $conn = db_connect();

    $stmt = $conn->prepare('SELECT * FROM users WHERE (username = ? OR email = ?) AND status = "active" LIMIT 1');
    $stmt->bind_param('ss', $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Generate JWT tokens
        $access_token = generateJWTToken($user);
        $refresh_token = generateRefreshToken($user);
        
        // Set JWT token cookie
        setJWTTokenCookie($access_token);
        
        // Also set refresh token cookie
        setcookie('refresh_token', $refresh_token, time() + JWT_REFRESH_TOKEN_EXPIRE, '/', '', false, true);
        
        // Keep session for backward compatibility (optional)
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['profile_image'] = $user['profile_image'] ?? null;

         // Optional: flush session before redirect
         session_write_close();

        $is_admin = strtolower($user['username']) === 'admin';
        $is_owner = $user['role'] === 'owner';

        if (is_ajax()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'role' => $user['role'],
                'is_admin' => $is_admin,
                'is_owner' => $is_owner,
                'redirect_url' => $is_admin ? 'Admin/admin.php' : ($is_owner ? 'Owner/campsiteowner.php' : 'Home.php'),
                'token' => $access_token, // Include token in response for frontend use
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'full_name' => $user['full_name'],
                    'profile_image' => $user['profile_image'] ?? null
                ]
            ]);
            exit();
        } else {
            if ($is_admin) {
                header('Location: Admin/admin.php');
            } elseif ($is_owner) {
                header('Location: Owner/campsiteowner.php');
            } else {
                header('Location: Home.php');
            }
            exit();
        }
    } else {
        $error = 'Invalid username/email or password.';
        if (is_ajax()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $error]);
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Camp Ceylon</title>
    <link rel="stylesheet" href="CSS/Home.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-[#FBFFF1] flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Login to Camp Ceylon</h2>
        <?php if (!empty($error)): ?>
            <div class="mb-4 text-red-600 text-center font-semibold"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="login.php" method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username or Email" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
            <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
            <button type="submit" class="w-full py-3 bg-green-700 text-white rounded-lg font-semibold hover:bg-green-800 transition-colors duration-200">Login</button>
        </form>
        <div class="text-center mt-4 text-gray-600">
            Don't have an account?
            <a href="#" onclick="window.location.href='Home.php#signup'" class="text-green-700 font-semibold hover:underline ml-1">Sign up</a>
        </div>
    </div>
</body>
</html>
