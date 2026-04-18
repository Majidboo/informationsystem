<?php 
session_start();
include 'db.php'; 

// 1. Handle Add Household Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_household'])) {
    $h_no    = mysqli_real_escape_string($conn, $_POST['household_no']);
    $h_head  = mysqli_real_escape_string($conn, $_POST['head_of_family']);
    $purok   = mysqli_real_escape_string($conn, $_POST['purok']);
    $members = (int)$_POST['total_members'];
    $pwd     = mysqli_real_escape_string($conn, $_POST['pwd_member']);
    $senior  = mysqli_real_escape_string($conn, $_POST['senior_status']);

    $sql = "INSERT INTO households (household_no, head_of_family, purok, total_members, pwd_member, senior_status) 
            VALUES ('$h_no', '$h_head', '$purok', $members, '$pwd', '$senior')";

    if ($conn->query($sql)) {
        $_SESSION['success'] = "Household $h_no successfully added!";
        header("Location: households.php");
        exit();
    }
}

// --- DELETE LOGIC FOR HOUSEHOLDS ---
if (isset($_GET['delete_household'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_household']);
    // Assuming the primary key for households is 'id'
    $delete_query = "DELETE FROM households WHERE id = '$id'";
    if ($conn->query($delete_query)) {
        $_SESSION['success'] = "Household record deleted successfully.";
        header("Location: households.php");
        exit();
    }
}

// --- EXISTING RESIDENT DELETE LOGIC START ---
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM residents WHERE id = '$id'";
    if ($conn->query($delete_query)) {
        $_SESSION['success'] = "Resident record deleted successfully.";
        header("Location: index.php");
        exit();
    }
}

// Fetch all households
$query = "SELECT * FROM households ORDER BY household_no ASC";
$result = $conn->query($query);
$total_households = $result->num_rows;

// Fetch resident count for the sidebar badge
$res_count_query = $conn->query("SELECT id FROM residents");
$total_residents = $res_count_query->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Household Management - Barangay Lun Padidu MIS</title>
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
            <a href="households.php" class=" flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800">
                <div class="flex items-center gap-3"><span>🏠</span> Households</div>
                
            </a>

            <a href="certificates.php" class=" flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800">
                <div class="flex items-center gap-3"><span>📄</span> Certificates</div>
                
            </a>
             <a href="blotter.php" class=" flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800">
                <div class="flex items-center gap-3"><span>⚖️</span> Blotter</div>
                
            </a>
             <p class="text-[10px] uppercase text-slate-500 font-bold px-3 mt-6 mb-2">System</p>
            <a href="settings.php" class=" flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800">
                <span>⚙️</span> Settings
            </a>
        </nav>

        <div class="p-4 text-[11px] text-slate-400 border-t border-slate-700">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                System Online
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-16 bg-white border-b flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-gray-800">Household Management</h2>
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('householdModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-lg shadow-blue-500/20">
                    + New Household
                </button>
                <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center text-xs font-bold text-slate-600">AD</div>
            </div>
        </header>

        <div class="p-8 overflow-y-auto">
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">Household List</h3>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search Head of Family or Household No..." 
                           class="text-sm border rounded-lg px-4 py-2 w-80 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>

                <table class="w-full text-left text-sm" id="householdTable">
                    <thead class="bg-white text-gray-600 font-medium border-b uppercase text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Household No.</th>
                            <th class="px-6 py-4">Head of Family</th>
                            <th class="px-6 py-4">Purok</th>
                            <th class="px-6 py-4">PWD / Senior</th>
                            <th class="px-6 py-4">Members</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-mono font-bold text-blue-600">
                                    <?php echo htmlspecialchars($row['household_no']); ?>
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['head_of_family']); ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $row['purok']; ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo $row['pwd_member'] == 'Yes' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-400'; ?>">
                                            PWD: <?php echo $row['pwd_member']; ?>
                                        </span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold <?php echo $row['senior_status'] == 'Yes' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-400'; ?>">
                                            SR: <?php echo $row['senior_status']; ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    <span class="bg-gray-100 px-2.5 py-1 rounded text-xs font-semibold">
                                        👥 <?php echo $row['total_members']; ?> Members
                                    </span>
                                </td>
                                <td class="px-6 py-4 flex gap-3">
                                    <a href="households.php?delete_household=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Delete this household? This action cannot be undone.')"
                                       class="text-red-400 hover:text-red-600 transition">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">No household records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="householdModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Add New Household</h3>
                <button onclick="document.getElementById('householdModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <form action="households.php" method="POST" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Household No.</label>
                    <input type="text" name="household_no" required class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Head of Family</label>
                    <input type="text" name="head_of_family" required class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Purok</label>
                        <select name="purok" class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                            <option>Purok 1</option><option>Purok 2</option><option>Purok 3</option>
                            <option>Purok 4</option><option>Purok 5</option><option>Purok 6</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Total Members</label>
                        <input type="number" name="total_members" value="1" min="1" required class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">PWD Member?</label>
                        <select name="pwd_member" class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="No">No</option><option value="Yes">Yes</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Senior Citizen?</label>
                        <select name="senior_status" class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="No">No</option><option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('householdModal').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" name="save_household" class="px-4 py-2 text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 rounded-lg shadow-md transition">Save Household</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function searchTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#householdTable tbody tr");
        rows.forEach(row => {
            if (row.cells.length > 1) {
                row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
            }
        });
    }
    </script>
</body>
</html>