<?php
session_start();
// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['username']) !== 'admin') {
    header('Location: ../Home.php');
    exit();
}

require_once '../SQL/db_connect.php';

// Get all users
$conn = db_connect();
$stmt = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - Camp Ceylon Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; }
    </style>
</head>
<body class="bg-[#FBFFF1] min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#4DAF4A] text-white flex flex-col py-8 px-6 shadow-lg">
            <div class="flex items-center mb-10">
                <img src="../IMG/lg.png" alt="Camp Ceylon" class="w-12 h-12 rounded-full shadow-lg object-cover mr-3" />
                <span class="text-2xl font-extrabold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent">Camp Ceylon</span>
            </div>
            <nav class="flex-1">
                <ul class="space-y-4">
                    <li><a href="admin.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="users.php" class="flex items-center gap-3 text-lg font-semibold text-yellow-200"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="bookings.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                    <li><a href="campsites.html" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-campground"></i> Campsites</a></li>
                    <li><a href="permissions.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-file-signature"></i> Permissions</a></li>
                    <li><a href="Mails.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-chart-bar"></i>Mails & Notifications</a></li>
                </ul>
            </nav>
            <a href="../logout.php" class="mt-10 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-[#4DAF4A] font-semibold shadow hover:bg-[#4DAF4A] hover:text-white transition-all duration-200"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 md:p-12 bg-[#FBFFF1]">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-[#4DAF4A]">Users Management</h1>
                <div class="flex gap-4">
                    <button onclick="refreshUsers()" class="px-4 py-2 bg-[#4DAF4A] text-white rounded-lg hover:bg-[#388e3c] transition">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
                    <i class="fas fa-users text-3xl text-[#4DAF4A] mb-2"></i>
                    <div class="text-xl font-bold">Total Users</div>
                    <div class="text-lg text-gray-600"><?php echo count($users); ?></div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
                    <i class="fas fa-user-shield text-3xl text-blue-500 mb-2"></i>
                    <div class="text-xl font-bold">Admins</div>
                    <div class="text-lg text-gray-600"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'admin')); ?></div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
                    <i class="fas fa-user text-3xl text-green-500 mb-2"></i>
                    <div class="text-xl font-bold">Regular Users</div>
                    <div class="text-lg text-gray-600"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'user')); ?></div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
                    <i class="fas fa-campground text-3xl text-orange-500 mb-2"></i>
                    <div class="text-xl font-bold">Campsite Owners</div>
                    <div class="text-lg text-gray-600"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'owner')); ?></div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-xl shadow p-8">
                <h2 class="text-xl font-bold mb-6 text-[#4DAF4A]">All Users</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead>
                            <tr class="bg-[#F4FFC3] text-[#333]">
                                <th class="py-3 px-4">ID</th>
                                <th class="py-3 px-4">Profile</th>
                                <th class="py-3 px-4">User Info</th>
                                <th class="py-3 px-4">Role</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Joined</th>
                                <th class="py-3 px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-500">No users found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4 font-semibold">#<?php echo $user['id']; ?></td>
                                        <td class="py-3 px-4">
                                            <img src="<?php echo $user['profile_image'] ? '../' . $user['profile_image'] : '../IMG/default-user.png'; ?>" 
                                                 alt="Profile" 
                                                 class="w-12 h-12 rounded-full object-cover border-2 border-gray-200">
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="font-semibold"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                            <div class="text-sm text-gray-600">@<?php echo htmlspecialchars($user['username']); ?></div>
                                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <?php
                                            $roleColors = [
                                                'admin' => 'bg-red-100 text-red-700',
                                                'user' => 'bg-blue-100 text-blue-700',
                                                'owner' => 'bg-orange-100 text-orange-700'
                                            ];
                                            $roleColor = $roleColors[$user['role']] ?? 'bg-gray-100 text-gray-700';
                                            ?>
                                            <span class="inline-block px-2 py-1 rounded text-xs font-semibold <?php echo $roleColor; ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <?php
                                            $statusColor = $user['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                                            ?>
                                            <span class="inline-block px-2 py-1 rounded text-xs font-semibold <?php echo $statusColor; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-xs text-gray-500">
                                            <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex gap-2">
                                                <button onclick="viewUser(<?php echo $user['id']; ?>)" class="text-blue-600 hover:text-blue-800" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($user['username'] !== 'admin'): ?>
                                                    <button onclick="deleteUser(<?php echo $user['id']; ?>)" class="text-red-600 hover:text-red-800" title="Delete User">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        function refreshUsers() {
            location.reload();
        }

        function viewUser(userId) {
            // TODO: Implement user details modal
            alert('View user details for ID: ' + userId);
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                fetch('delete_user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        user_id: userId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('User deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the user.');
                });
            }
        }
    </script>
</body>
</html> 