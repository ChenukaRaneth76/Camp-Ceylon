<?php
session_start();

// Simple session-based authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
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

$owner_id = $_SESSION['user_id'];

require_once '../SQL/db_connect.php';
$conn = db_connect();
$stmt = $conn->prepare("
    SELECT * FROM campsites 
    WHERE owner_id = ? 
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$owner_campsites = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get owner's campsite bookings
$stmt = $conn->prepare("
    SELECT b.*, c.name as campsite_name, u.full_name as guest_name, u.email as guest_email
    FROM bookings b
    JOIN campsites c ON b.campsite_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE c.owner_id = ?
    ORDER BY b.created_at DESC
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$owner_bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get stats
$stmt = $conn->prepare("SELECT COUNT(*) as total_campsites FROM campsites WHERE owner_id = ?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$total_campsites = $stmt->get_result()->fetch_assoc()['total_campsites'];

$stmt = $conn->prepare("SELECT COUNT(*) as total_bookings FROM bookings b JOIN campsites c ON b.campsite_id = c.id WHERE c.owner_id = ?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$total_bookings = $stmt->get_result()->fetch_assoc()['total_bookings'];

$stmt = $conn->prepare("SELECT COUNT(*) as pending_approvals FROM campsites WHERE owner_id = ? AND status = 'pending'");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$pending_approvals = $stmt->get_result()->fetch_assoc()['pending_approvals'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - Camp Ceylon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        body { font-family: 'Roboto', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen" x-data="{ 
    activeTab: 'dashboard',
    showAddModal: false,
    showEditModal: false,
    selectedCampsite: null,
    showDeleteModal: false,
    campsiteToDelete: null,
    showAddGuideModal: false
}">
    
    <!-- Header -->
    <header class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="../IMG/lg.png" alt="Camp Ceylon" class="w-16 h-16 rounded-full shadow-lg object-cover" />
                    <div>
                        <h1 class="text-3xl font-bold">Owner Dashboard</h1>
                        <p class="text-blue-100">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>!</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="../Home.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-home mr-2"></i>Back to Home
                    </a>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Tabs -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex space-x-8">
                <button @click="activeTab = 'dashboard'" 
                        :class="activeTab === 'dashboard' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 font-medium transition-all duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </button>
                <button @click="activeTab = 'campsites'" 
                        :class="activeTab === 'campsites' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 font-medium transition-all duration-200">
                    <i class="fas fa-campground mr-2"></i>My Campsites
                </button>
                <button @click="activeTab = 'bookings'" 
                        :class="activeTab === 'bookings' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 font-medium transition-all duration-200">
                    <i class="fas fa-calendar-check mr-2"></i>Bookings
                </button>
                <button @click="activeTab = 'guides'" 
                        :class="activeTab === 'guides' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 font-medium transition-all duration-200">
                    <i class="fas fa-user-tie mr-2"></i>Guides
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Dashboard Tab -->
        <div x-show="activeTab === 'dashboard'" class="space-y-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-campground text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Campsites</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $total_campsites; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-calendar-check text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $total_bookings; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-clock text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pending Approvals</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $pending_approvals; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                <div class="flex flex-wrap gap-4">
                    <button @click="showAddModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>Add New Campsite
                    </button>
                    <button @click="activeTab = 'campsites'" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200">
                        <i class="fas fa-campground mr-2"></i>Manage Campsites
                    </button>
                    <button @click="activeTab = 'bookings'" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200">
                        <i class="fas fa-calendar-check mr-2"></i>View Bookings
                    </button>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Campsites -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Campsites</h3>
                    <div class="space-y-3">
                        <?php foreach (array_slice($owner_campsites, 0, 5) as $campsite): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900"><?php echo htmlspecialchars($campsite['name']); ?></p>
                                <p class="text-sm text-gray-600"><?php echo ucfirst($campsite['status']); ?></p>
                            </div>
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                <?php echo $campsite['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                    ($campsite['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo ucfirst($campsite['status']); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Bookings</h3>
                    <div class="space-y-3">
                        <?php foreach (array_slice($owner_bookings, 0, 5) as $booking): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></p>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['campsite_name']); ?></p>
                            </div>
                            <span class="text-sm text-gray-600">Rs. <?php echo number_format($booking['total_amount'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campsites Tab -->
        <div x-show="activeTab === 'campsites'" class="space-y-6">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-900">My Campsites</h2>
                <button @click="showAddModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>Add New Campsite
                </button>
            </div>

            <!-- Campsites Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                <?php foreach ($owner_campsites as $campsite): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover h-full flex flex-col">
                    <div class="relative h-40 sm:h-48 bg-gradient-to-br from-blue-400 to-purple-600 flex-shrink-0">
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                <?php echo $campsite['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                    ($campsite['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo ucfirst($campsite['status']); ?>
                            </span>
                        </div>
                        <div class="absolute bottom-3 left-3 text-white">
                            <h3 class="text-lg sm:text-xl font-bold truncate"><?php echo htmlspecialchars($campsite['name']); ?></h3>
                            <p class="text-blue-100 text-sm"><?php echo htmlspecialchars($campsite['type']); ?></p>
                        </div>
                    </div>
                    
                    <div class="p-4 sm:p-6 flex-grow flex flex-col">
                        <p class="text-gray-600 mb-4 line-clamp-2 text-sm"><?php echo htmlspecialchars($campsite['description'] ?: 'A beautiful campsite with stunning natural surroundings.'); ?></p>
                        
                        <div class="text-sm text-gray-500 mb-4 flex-grow">
                            <p class="mb-1">Base: Rs. <?php echo number_format($campsite['base_price'], 2); ?></p>
                            <p class="mb-1">Local: Rs. <?php echo number_format($campsite['local_price'], 2); ?></p>
                            <p class="mb-1">Foreign: Rs. <?php echo number_format($campsite['foreign_price'], 2); ?></p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2 mt-auto">
                            <button @click="selectedCampsite = <?php echo htmlspecialchars(json_encode($campsite)); ?>; showEditModal = true" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </button>
                            
                            <select @change="if($event.target.value === 'delete') { campsiteToDelete = <?php echo $campsite['id']; ?>; showDeleteModal = true; $event.target.value = ''; } else if($event.target.value === 'status') { updateCampsiteStatus(<?php echo $campsite['id']; ?>, $event.target.value); $event.target.value = ''; }" 
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 border-0">
                                <option value="">Actions</option>
                                <option value="status">Change Status</option>
                                <option value="delete">Delete</option>
                            </select>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bookings Tab -->
        <div x-show="activeTab === 'bookings'" class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-900">Campsite Bookings</h2>
            
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campsite</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($owner_bookings as $booking): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($booking['guest_email']); ?></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($booking['campsite_name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d', strtotime($booking['check_in'])); ?> - <?php echo date('M d', strtotime($booking['check_out'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">Rs. <?php echo number_format($booking['total_amount'], 2); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        <?php echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                            ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Guides Tab -->
        <div x-show="activeTab === 'guides'" class="space-y-6">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-900">Manage Guides</h2>
                <button @click="showAddGuideModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>Add Guide
                </button>
            </div>
            
            <!-- Guides List -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guide Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campsite</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="guidesTableBody">
                            <!-- Guides will be loaded here via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Campsite Modal -->
    <div x-show="showAddModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-transition>
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Add New Campsite</h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="addCampsiteForm" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Campsite Name *</label>
                        <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                        <input type="text" name="location" placeholder="e.g., Nuwara Eliya" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea name="description" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Base Price (Rs.) *</label>
                        <input type="number" step="0.01" name="base_price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Local Price (Rs.) *</label>
                        <input type="number" step="0.01" name="local_price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foreign Price (Rs.) *</label>
                        <input type="number" step="0.01" name="foreign_price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Capacity *</label>
                        <input type="number" min="1" name="max_capacity" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select name="type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="Government">Government</option>
                            <option value="Private">Private</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Needed</label>
                        <select name="permission_needed" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact</label>
                        <input type="text" name="emergency_contact" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Checklist</label>
                        <textarea name="checklist" rows="2" placeholder="What campers should bring..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rules</label>
                        <textarea name="rules" rows="2" placeholder="Campsite rules and regulations..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Campsite Image</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 pt-6">
                    <button type="button" @click="showAddModal = false" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>Add Campsite
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Campsite Modal -->
    <div x-show="showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-transition>
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Edit Campsite</h3>
                <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="editCampsiteForm" class="space-y-6" x-show="selectedCampsite">
                <input type="hidden" name="campsite_id" x-model="selectedCampsite.id" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Campsite Name *</label>
                        <input type="text" name="name" x-model="selectedCampsite.name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                        <input type="text" name="location" x-model="selectedCampsite.location" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea name="description" x-model="selectedCampsite.description" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Base Price (Rs.) *</label>
                        <input type="number" step="0.01" name="base_price" x-model="selectedCampsite.base_price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Local Price (Rs.) *</label>
                        <input type="number" step="0.01" name="local_price" x-model="selectedCampsite.local_price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foreign Price (Rs.) *</label>
                        <input type="number" step="0.01" name="foreign_price" x-model="selectedCampsite.foreign_price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Capacity *</label>
                        <input type="number" min="1" name="max_capacity" x-model="selectedCampsite.max_capacity" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select name="type" x-model="selectedCampsite.type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="Government">Government</option>
                            <option value="Private">Private</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Needed</label>
                        <select name="permission_needed" x-model="selectedCampsite.permission_needed" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact</label>
                        <input type="text" name="emergency_contact" x-model="selectedCampsite.emergency_contact" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Checklist</label>
                        <textarea name="checklist" x-model="selectedCampsite.checklist" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rules</label>
                        <textarea name="rules" x-model="selectedCampsite.rules" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 pt-6">
                    <button type="button" @click="showEditModal = false" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-transition>
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md w-full mx-4">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-6xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Delete Campsite</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this campsite? This action cannot be undone.</p>
                
                <div class="flex justify-center space-x-4">
                    <button @click="showDeleteModal = false" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200">
                        Cancel
                    </button>
                    <button @click="deleteCampsite(campsiteToDelete)" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all duration-200">
                        <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Guide Modal -->
    <div x-show="showAddGuideModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-transition>
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Add New Guide</h3>
                <button @click="showAddGuideModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="addGuideForm" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Campsite *</label>
                    <select name="campsite_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Choose a campsite</option>
                        <?php foreach ($owner_campsites as $campsite): ?>
                        <option value="<?php echo $campsite['id']; ?>"><?php echo htmlspecialchars($campsite['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Guide Name *</label>
                    <input type="text" name="guide_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g., John Smith">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                    <input type="tel" name="guide_phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g., 0712345678">
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" @click="showAddGuideModal = false" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>Add Guide
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add Campsite Form Handler
        document.getElementById('addCampsiteForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../Owner/create_campsite.php', {
                    method: 'POST',
                    body: formData
                });
                const text = await response.text();
                let result;
                try { result = JSON.parse(text); } catch (parseErr) {
                    alert('Error occurred while adding campsite. Details: ' + text);
                    return;
                }
                
                if (result.success) {
                    alert('Campsite added successfully! It will be reviewed by admin.');
                    window.location.reload();
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error occurred while adding campsite');
                console.error(error);
            }
        });

        // Edit Campsite Form Handler
        document.getElementById('editCampsiteForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../Owner/update_campsite.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Campsite updated successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error occurred while updating campsite');
                console.error(error);
            }
        });

        // Update Campsite Status
        async function updateCampsiteStatus(campsiteId, action) {
            if (action === 'status') {
                const newStatus = prompt('Enter new status (active/inactive):');
                if (!newStatus || !['active', 'inactive'].includes(newStatus.toLowerCase())) {
                    alert('Please enter a valid status: active or inactive');
                    return;
                }
                
                try {
                    const response = await fetch('../Owner/update_campsite_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            campsite_id: campsiteId,
                            status: newStatus.toLowerCase()
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        alert('Status updated successfully! Admin approval required.');
                        window.location.reload();
                    } else {
                        alert('Error: ' + result.error);
                    }
                } catch (error) {
                    alert('Error occurred while updating status');
                    console.error(error);
                }
            }
        }

        // Delete Campsite
        async function deleteCampsite(campsiteId) {
            try {
                const response = await fetch('../Owner/delete_campsite.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        campsite_id: campsiteId
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Campsite deleted successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error occurred while deleting campsite');
                console.error(error);
            }
            
            showDeleteModal = false;
        }

        // Load Guides
        async function loadGuides() {
            try {
                const response = await fetch('get_guides.php');
                const result = await response.json();
                
                if (result.success) {
                    displayGuides(result.guides);
                } else {
                    console.error('Error loading guides:', result.error);
                }
            } catch (error) {
                console.error('Error loading guides:', error);
            }
        }

        // Display Guides in Table
        function displayGuides(guides) {
            const tbody = document.getElementById('guidesTableBody');
            tbody.innerHTML = '';
            
            if (guides.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No guides found</td></tr>';
                return;
            }
            
            guides.forEach(guide => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${guide.guide_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${guide.guide_phone}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${guide.campsite_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${new Date(guide.created_at).toLocaleDateString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="deleteGuide(${guide.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Add Guide Form Handler
        document.getElementById('addGuideForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch('add_guide.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Guide added successfully!');
                    showAddGuideModal = false;
                    this.reset();
                    loadGuides(); // Reload guides list
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error occurred while adding guide');
                console.error(error);
            }
        });

        // Delete Guide
        async function deleteGuide(guideId) {
            if (!confirm('Are you sure you want to delete this guide?')) {
                return;
            }
            
            try {
                const response = await fetch('delete_guide.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        guide_id: guideId
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Guide deleted successfully!');
                    loadGuides(); // Reload guides list
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error occurred while deleting guide');
                console.error(error);
            }
        }

        // Load guides when guides tab is clicked
        document.addEventListener('DOMContentLoaded', function() {
            // Add click listener to guides tab
            const guidesTab = document.querySelector('button[\\@click="activeTab = \'guides\'"]');
            if (guidesTab) {
                guidesTab.addEventListener('click', function() {
                    setTimeout(loadGuides, 100); // Small delay to ensure tab is visible
                });
            }
        });
    </script>
</body>
</html> 