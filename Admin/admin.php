<?php
session_start();

// Simple session-based authentication
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['username']) !== 'admin') {
    // Check if this is an AJAX request
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
        exit();
    } else {
        header('Location: ../Home.php');
    exit();
    }
}

require_once '../SQL/db_connect.php';

// Get real-time data
$conn = db_connect();

// Get total users count
$stmt = $conn->prepare("SELECT COUNT(*) as total_users FROM users");
$stmt->execute();
$total_users = $stmt->get_result()->fetch_assoc()['total_users'];

// Get total bookings count
$stmt = $conn->prepare("SELECT COUNT(*) as total_bookings FROM bookings");
$stmt->execute();
$total_bookings = $stmt->get_result()->fetch_assoc()['total_bookings'];



// Get recent bookings (last 5)
$stmt = $conn->prepare("
    SELECT b.*, u.username, u.full_name as user_full_name 
    FROM bookings b 
    LEFT JOIN users u ON b.user_id = u.id 
    ORDER BY b.created_at DESC 
    LIMIT 5
");
$stmt->execute();
$recent_bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get recent users (last 5)
$stmt = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Camp Ceylon</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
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
          <li><a href="admin.php" class="flex items-center gap-3 text-lg font-semibold text-yellow-200"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
          <li><a href="users.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-users"></i> Users</a></li>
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
      <h1 class="text-3xl md:text-4xl font-bold text-[#4DAF4A] mb-8">Camp Ceylon Admin Dashboard</h1>
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
          <i class="fas fa-users text-3xl text-[#4DAF4A] mb-2"></i>
          <div class="text-xl font-bold">Total Users</div>
          <div class="text-lg text-gray-600"><?php echo $total_users; ?></div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
          <i class="fas fa-campground text-3xl text-[#4DAF4A] mb-2"></i>
          <div class="text-xl font-bold">Total Campsites</div>
          <div class="text-lg text-gray-600"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM campsites");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['total'];
          ?></div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
          <i class="fas fa-calendar-check text-3xl text-[#4DAF4A] mb-2"></i>
          <div class="text-xl font-bold">Total Bookings</div>
          <div class="text-lg text-gray-600"><?php echo $total_bookings; ?></div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
          <i class="fas fa-file-signature text-3xl text-[#4DAF4A] mb-2"></i>
          <div class="text-xl font-bold">Pending Permissions</div>
          <div class="text-lg text-gray-600"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM campsites WHERE status = 'pending'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['total'];
          ?></div>
        </div>
      </div>
      <!-- Quick Actions -->
      <div class="bg-white rounded-xl shadow p-8 mb-10">
        <h2 class="text-2xl font-bold mb-4 text-[#4DAF4A]">Quick Actions</h2>
        <div class="flex flex-wrap gap-4">
          <a href="bookings.php" class="px-6 py-3 bg-[#4DAF4A] text-white rounded-lg font-semibold hover:bg-[#388e3c] transition"><i class="fas fa-calendar-check mr-2"></i>View All Bookings</a>
          <a href="users.php" class="px-6 py-3 bg-[#4DAF4A] text-white rounded-lg font-semibold hover:bg-[#388e3c] transition"><i class="fas fa-users mr-2"></i>Manage Users</a>
          <a href="Mails.php" class="px-6 py-3 bg-[#4DAF4A] text-white rounded-lg font-semibold hover:bg-[#388e3c] transition"><i class="fas fa-chart-bar mr-2"></i>Mails & Notifications</a>
          <a href="campsites.html" class="px-6 py-3 bg-[#4DAF4A] text-white rounded-lg font-semibold hover:bg-[#388e3c] transition"><i class="fas fa-chart-bar mr-2"></i>View Campsites</a>
        </div>
      </div>
      
      <!-- Recent Activity Section -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Bookings Table -->
        <div class="bg-white rounded-xl shadow p-8">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-[#4DAF4A]">Recent Bookings</h2>
            <a href="bookings.php" class="text-[#4DAF4A] hover:underline text-sm">View All</a>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
              <thead>
                <tr class="bg-[#F4FFC3] text-[#333]">
                  <th class="py-2 px-4">Booking ID</th>
                  <th class="py-2 px-4">Guest</th>
                  <th class="py-2 px-4">Amount</th>
                  <th class="py-2 px-4">Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($recent_bookings)): ?>
                  <tr>
                    <td colspan="4" class="py-4 text-center text-gray-500">No recent bookings</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($recent_bookings as $booking): ?>
                    <tr class="border-b border-gray-100">
                      <td class="py-2 px-4 font-semibold">#<?php echo $booking['id']; ?></td>
                      <td class="py-2 px-4"><?php echo htmlspecialchars($booking['full_name']); ?></td>
                      <td class="py-2 px-4 font-semibold text-[#4DAF4A]">Rs. <?php echo number_format($booking['total_amount'], 2); ?></td>
                      <td class="py-2 px-4">
                        <?php
                        $statusColors = [
                          'pending' => 'bg-yellow-100 text-yellow-700',
                          'confirmed' => 'bg-green-100 text-green-700',
                          'cancelled' => 'bg-red-100 text-red-700'
                        ];
                        $statusColor = $statusColors[$booking['status']] ?? 'bg-gray-100 text-gray-700';
                        ?>
                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold <?php echo $statusColor; ?>">
                          <?php echo ucfirst($booking['status']); ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Users Table -->
        <div class="bg-white rounded-xl shadow p-8">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-[#4DAF4A]">Recent Users</h2>
            <a href="users.php" class="text-[#4DAF4A] hover:underline text-sm">View All</a>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
              <thead>
                <tr class="bg-[#F4FFC3] text-[#333]">
                  <th class="py-2 px-4">User</th>
                  <th class="py-2 px-4">Role</th>
                  <th class="py-2 px-4">Joined</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($recent_users)): ?>
                  <tr>
                    <td colspan="3" class="py-4 text-center text-gray-500">No recent users</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($recent_users as $user): ?>
                    <tr class="border-b border-gray-100">
                      <td class="py-2 px-4">
                        <div class="flex items-center gap-3">
                          <img src="<?php echo $user['profile_image'] ? '../' . $user['profile_image'] : '../IMG/default-user.png'; ?>" 
                               alt="Profile" 
                               class="w-8 h-8 rounded-full object-cover">
                          <div>
                            <div class="font-semibold"><?php echo htmlspecialchars($user['full_name']); ?></div>
                            <div class="text-xs text-gray-500">@<?php echo htmlspecialchars($user['username']); ?></div>
                          </div>
                        </div>
                      </td>
                      <td class="py-2 px-4">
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
                      <td class="py-2 px-4 text-xs text-gray-500">
                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>



