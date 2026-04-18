<?php 
session_start();
include 'db.php'; 

// 1. Handle New Blotter Entry
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_blotter'])) {
    $complainant = mysqli_real_escape_string($conn, $_POST['complainant']);
    $respondent  = mysqli_real_escape_string($conn, $_POST['respondent']);
    $incident    = mysqli_real_escape_string($conn, $_POST['incident']);
    $location    = mysqli_real_escape_string($conn, $_POST['location']);
    $status      = "Pending"; // Default status

    $sql = "INSERT INTO blotter (complainant, respondent, incident, location, status) 
            VALUES ('$complainant', '$respondent', '$incident', '$location', '$status')";

    if ($conn->query($sql)) {
        $_SESSION['success'] = "Incident report successfully filed.";
        header("Location: blotter.php");
        exit();
    }
}

// --- DELETE LOGIC FOR BLOTTER ---
if (isset($_GET['delete_blotter'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_blotter']);
    $delete_query = "DELETE FROM blotter WHERE id = '$id'";
    if ($conn->query($delete_query)) {
        $_SESSION['success'] = "Blotter record deleted successfully.";
        header("Location: blotter.php");
        exit();
    }
}

// 2. Fetch Blotter Records
$query = "SELECT * FROM blotter ORDER BY created_at DESC";
$result = $conn->query($query);
$total_blotter = $result->num_rows;

// Sidebar Counts
$res_count = $conn->query("SELECT id FROM residents")->num_rows;
$hh_count = $conn->query("SELECT id FROM households")->num_rows;
$cert_count = $conn->query("SELECT id FROM certificates")->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blotter Records - Barangay Lun Padidu MIS</title>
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
            <a href="blotter.php" class="sidebar-item-active flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800">
                <div class="flex items-center gap-3"><span>⚖️</span> Blotter</div>
               
            </a>
             <p class="text-[10px] uppercase text-slate-500 font-bold px-3 mt-6 mb-2">System</p>
            <a href="settings.php" class=" flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800">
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
            <h2 class="text-xl font-semibold text-gray-800">Blotter & Incident Records</h2>
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('blotterModal').classList.remove('hidden')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-lg shadow-red-500/20">
                    + File New Case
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
                    <h3 class="font-bold text-gray-700">Incident List</h3>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search Complainant or Incident..." 
                           class="text-sm border rounded-lg px-4 py-2 w-80 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>

                <table class="w-full text-left text-sm" id="blotterTable">
                    <thead class="bg-white text-gray-600 font-medium border-b uppercase text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Complainant</th>
                            <th class="px-6 py-4">Respondent</th>
                            <th class="px-6 py-4">Incident Type</th>
                            <th class="px-6 py-4">Date Filed</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold <?php echo $row['status'] == 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700'; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($row['complainant']); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($row['respondent']); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($row['incident']); ?></td>
                                <td class="px-6 py-4 text-gray-500"><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
                                <td class="px-6 py-4 flex gap-3">
                                    <a href="blotter.php?delete_blotter=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this case?')"
                                       class="text-red-400 hover:text-red-600 transition">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">No blotter records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="blotterModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">File New Blotter Report</h3>
                <button onclick="document.getElementById('blotterModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <form action="blotter.php" method="POST" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Complainant</label>
                        <input type="text" name="complainant" required class="w-full border rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Respondent</label>
                        <input type="text" name="respondent" required class="w-full border rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Incident Type</label>
                    <select name="incident" class="w-full border rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        <option>Theft</option>
                        <option>Physical Abuse</option>
                        <option>Verbal Altercation</option>
                        <option>Land Dispute</option>
                        <option>Others</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Location of Incident</label>
                    <input type="text" name="location" required class="w-full border rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="pt-4 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('blotterModal').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Cancel</button>
                    <button type="submit" name="save_blotter" class="px-4 py-2 text-sm font-medium bg-red-600 text-white hover:bg-red-700 rounded-lg shadow-md transition">Submit Report</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function searchTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#blotterTable tbody tr");
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
        });
    }
    </script>
</body>
</html>