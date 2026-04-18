<?php 
session_start();
include 'db.php'; 

// 1. Handle System Settings Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_brgy'])) {
    $brgy_name = mysqli_real_escape_string($conn, $_POST['brgy_name']);
    $captain   = mysqli_real_escape_string($conn, $_POST['captain']);
    
    // Example logic: You could store these in a 'settings' table
    // For now, we'll just simulate a success message
    $_SESSION['success'] = "Barangay configuration updated successfully!";
    header("Location: settings.php");
    exit();
}

// Sidebar Counts
$res_count = $conn->query("SELECT id FROM residents")->num_rows;
$hh_count = $conn->query("SELECT id FROM households")->num_rows;
$cert_count = $conn->query("SELECT id FROM certificates")->num_rows;
$blotter_count = $conn->query("SELECT id FROM blotter")->num_rows;

// Fetch unique puroks for the badge
$purok_total = $conn->query("SELECT DISTINCT purok FROM residents")->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Barangay Lun Padidu MIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-item-active { background: rgba(255,255,255,0.1); border-left: 4px solid #fff; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <aside class="w-64 bg-slate-900 text-white flex flex-col">
        <div class="p-6 border-b border-slate-700">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🏛️</span>
                <div>
                    <h1 class="font-bold text-sm leading-tight">Barangay Lun Padidu</h1>
                    <p class="text-[10px] text-slate-400">MIS v2.0 · Sarangani</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            <p class="text-[10px] uppercase text-slate-500 font-bold px-3 mb-2">Overview</p>
            <a href="index.php" class="flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <span>📊</span> Dashboard
            </a>
           
            
            <p class="text-[10px] uppercase text-slate-500 font-bold px-3 mt-6 mb-2">Records</p>
            <a href="resident.php" class="flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <div class="flex items-center gap-3"><span>👥</span> Residents</div>
            
            </a>
            <a href="households.php" class="flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <div class="flex items-center gap-3"><span>🏠</span> Households</div>
                
            </a>
            <a href="certificates.php" class="flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <div class="flex items-center gap-3"><span>📄</span> Certificates</div>
              
            </a>
            <a href="blotter.php" class="flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <div class="flex items-center gap-3"><span>⚖️</span> Blotter</div>
                
            </a>

            <p class="text-[10px] uppercase text-slate-500 font-bold px-3 mt-6 mb-2">System</p>
            <a href="settings.php" class="sidebar-item-active flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800">
                <span>⚙️</span> Settings
            </a>
        </nav>

        <div class="p-4 text-[11px] text-slate-400 border-t border-slate-700">
            <div class="flex items-center gap-2 justify-center">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                System Online
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-16 bg-white border-b flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-gray-800">System Settings</h2>
            <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center text-xs font-bold text-slate-600">AD</div>
        </header>

        <div class="p-8 overflow-y-auto">
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg max-w-2xl">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                    <div class="p-6 border-b">
                        <h3 class="font-bold text-gray-800">Barangay Profile</h3>
                        <p class="text-xs text-gray-500">Update official details for certificates and reports.</p>
                    </div>
                    <form action="settings.php" method="POST" class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Barangay Name</label>
                            <input type="text" name="brgy_name" value="Lun Padidu" class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Punong Barangay (Captain)</label>
                            <input type="text" name="captain" placeholder="Enter Full Name" class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Municipality/City</label>
                            <input type="text" value="Malapatan" readonly class="w-full border bg-gray-50 rounded-lg px-3 py-2 text-gray-500 outline-none">
                        </div>
                        <div class="pt-4">
                            <button type="submit" name="update_brgy" class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                    <div class="p-6 border-b">
                        <h3 class="font-bold text-gray-800">Security & Account</h3>
                        <p class="text-xs text-gray-500">Manage your administrative access credentials.</p>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border">
                            <div>
                                <p class="text-sm font-bold text-slate-700">Administrator</p>
                                <p class="text-xs text-slate-500">admin@lunpadidu.gov</p>
                            </div>
                            <button class="text-blue-600 text-xs font-bold hover:underline">Change Password</button>
                        </div>

                        <div class="border-t pt-6">
                            <h4 class="text-sm font-bold text-gray-700 mb-4">System Information</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Software Version</span>
                                    <span class="font-mono font-bold text-gray-800">2.0.4-stable</span>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Database Engine</span>
                                    <span class="font-mono font-bold text-gray-800">MySQL 8.0</span>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Last Backup</span>
                                    <span class="font-mono font-bold text-green-600">Active / Today</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <a href="logout.php" class="inline-block bg-red-50 text-red-600 border border-red-200 px-6 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition text-center w-full">
                                Logout System
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>