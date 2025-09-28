<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['username']) !== 'admin') {
  header('Location: ../Home.php');
  exit();
}
require_once '../SQL/db_connect.php';
$conn = db_connect();

// Fetch pending campsites with owner info
$stmt = $conn->prepare("SELECT c.*, u.username, u.full_name FROM campsites c LEFT JOIN users u ON c.owner_id=u.id WHERE c.status='pending' ORDER BY c.created_at DESC");
$stmt->execute();
$pending = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Permissions - Camp Ceylon Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
          <li><a href="users.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-users"></i> Users</a></li>
          <li><a href="bookings.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-calendar-check"></i> Bookings</a></li>
          <li><a href="campsites.html" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-campground"></i> Campsites</a></li>
          <li><a href="permissions.php" class="flex items-center gap-3 text-lg font-semibold text-yellow-200"><i class="fas fa-file-signature"></i> Permissions</a></li>
          <li><a href="Mails.php" class="flex items-center gap-3 text-lg font-semibold hover:text-yellow-200 transition"><i class="fas fa-chart-bar"></i>Mails & Notifications</a></li>
        </ul>
      </nav>
      <a href="../logout.php" class="mt-10 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-[#4DAF4A] font-semibold shadow hover:bg-[#4DAF4A] hover:text-white transition-all duration-200"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 md:p-12 bg-[#FBFFF1]">
      <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-[#4DAF4A]">Campsite Permissions</h1>
        <button onclick="location.reload()" class="px-4 py-2 bg-[#4DAF4A] text-white rounded-lg hover:bg-[#388e3c] transition"><i class="fas fa-sync-alt mr-2"></i>Refresh</button>
      </div>

      <div class="bg-white rounded-xl shadow p-8">
        <h2 class="text-xl font-bold mb-6 text-[#4DAF4A]">Pending Campsites</h2>
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm text-left">
            <thead>
              <tr class="bg-[#F4FFC3] text-[#333]">
                <th class="py-3 px-4">Name</th>
                <th class="py-3 px-4">Owner</th>
                <th class="py-3 px-4">Location</th>
                <th class="py-3 px-4">Permission</th>
                <th class="py-3 px-4">Future Status</th>
                <th class="py-3 px-4">Created</th>
                <th class="py-3 px-4">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($pending)): ?>
                <tr><td colspan="7" class="py-8 text-center text-gray-500">No pending campsites</td></tr>
              <?php else: foreach ($pending as $row): ?>
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                  <td class="py-3 px-4 font-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
                  <td class="py-3 px-4">
                    <div class="font-semibold"><?php echo htmlspecialchars($row['full_name'] ?: $row['username']); ?></div>
                    <div class="text-xs text-gray-500">@<?php echo htmlspecialchars($row['username']); ?></div>
                  </td>
                  <td class="py-3 px-4"><?php echo htmlspecialchars($row['location']); ?></td>
                  <td class="py-3 px-4"><?php echo ($row['permission_needed'] ? 'Yes' : 'No'); ?></td>
                  <td class="py-3 px-4"><?php echo ucfirst($row['status_after_approval'] ?: 'active'); ?></td>
                  <td class="py-3 px-4 text-xs text-gray-500"><?php echo htmlspecialchars($row['created_at']); ?></td>
                  <td class="py-3 px-4">
                    <div class="flex gap-2">
                      <button class="text-green-600 hover:text-green-800" title="Approve" onclick="approveCampsite(<?php echo (int)$row['id'];?>)"><i class="fas fa-check"></i></button>
                      <button class="text-red-600 hover:text-red-800" title="Inactivate" onclick="inactivateCampsite(<?php echo (int)$row['id'];?>)"><i class="fas fa-times"></i></button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <script>
    async function approveCampsite(id){
      if(!confirm('Approve this campsite?')) return;
      const res = await fetch('update_campsite_status.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id, action:'approve' })});
      const data = await res.json();
      if(data.success){ alert('Campsite approved!'); location.reload(); } else { alert(data.error||'Action failed'); }
    }
    async function inactivateCampsite(id){
      if(!confirm('Set this campsite to inactive?')) return;
      const res = await fetch('update_campsite_status.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id, action:'inactivate' })});
      const data = await res.json();
      if(data.success){ alert('Campsite inactivated!'); location.reload(); } else { alert(data.error||'Action failed'); }
    }
  </script>
</body>
</html>
