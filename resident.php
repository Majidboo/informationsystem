<?php 
session_start();
include 'db.php'; 

// --- DELETE LOGIC START ---
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM residents WHERE id = '$id'";
    if ($conn->query($delete_query)) {
        $_SESSION['success'] = "Resident record deleted successfully.";
        header("Location: resident.php");
        exit();
    }
}
// --- DELETE LOGIC END ---

// Fetch all residents
$query = "SELECT * FROM residents ORDER BY last_name ASC";
$result = $conn->query($query);
$total_residents = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Management - Barangay Lun Padidu MIS</title>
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
            <a href="resident.php" class="sidebar-item-active flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800">
                <div class="flex items-center gap-3"><span>👥</span> Residents</div>
            </a>
            <a href="households.php" class="flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <span>🏠</span> Households
            </a>

            <a href="certificates.php" class="flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <div class="flex items-center gap-3"><span>📄</span> Certificates</div>
            </a>
             <a href="blotter.php" class="flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
                <div class="flex items-center gap-3"><span>⚖️</span> Blotter</div>
            </a>
             <p class="text-[10px] uppercase text-slate-500 font-bold px-3 mt-6 mb-2">System</p>
            <a href="settings.php" class="flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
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
            <h2 class="text-xl font-semibold text-gray-800">Resident Management</h2>
            <div class="flex items-center gap-4">
                <button onclick="window.location.href='index.php'" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-lg shadow-blue-500/20">
                    + New Record
                </button>
                <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center text-xs font-bold text-slate-600">AD</div>
            </div>
        </header>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="mx-8 mt-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex justify-between">
                <span>✨ <?php echo $_SESSION['success']; ?></span>
                <button onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="p-8 overflow-y-auto">
            
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">Complete Registry</h3>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search names, purok, or contact..." 
                           class="text-sm border rounded-lg px-4 py-2 w-72 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>

                <table class="w-full text-left text-sm" id="residentTable">
                    <thead class="bg-white text-gray-600 font-medium border-b uppercase text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Full Name</th>
                            <th class="px-6 py-4">Age / Sex</th>
                            <th class="px-6 py-4">Purok</th>
                            <th class="px-6 py-4">Voter</th>
                            <th class="px-6 py-4">Contact</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): 
                                $birthDate = new DateTime($row['dob']);
                                $today = new DateTime();
                                $age = $today->diff($birthDate)->y;
                            ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['last_name'] . ', ' . $row['first_name']); ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    <?php echo $age; ?> yrs / <?php echo $row['sex']; ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $row['purok']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold <?php echo $row['voter_status'] == 'Yes' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                        <?php echo $row['voter_status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 font-mono"><?php echo $row['contact_number']; ?></td>
                                <td class="px-6 py-4 flex gap-3">
                                    <a href="edit_resident.php?id=<?php echo $row['id']; ?>" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                    <button onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['first_name'].' '.$row['last_name']); ?>')" class="text-gray-400 hover:text-red-600">Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">No resident records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
    function searchTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#residentTable tbody tr");
        rows.forEach(row => {
            if (row.cells.length > 1) {
                row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
            }
        });
    }

    function confirmDelete(id, name) {
        if (confirm("Are you sure you want to delete the record for " + name + "?")) {
            window.location.href = "resident.php?delete=" + id;
        }
    }
    </script>
</body>
</html>