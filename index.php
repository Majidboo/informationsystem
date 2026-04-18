<?php 
session_start();
include 'db.php'; 

// --- DELETE LOGIC START ---
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM residents WHERE id = '$id'";
    if ($conn->query($delete_query)) {
        $_SESSION['success'] = "Resident record deleted successfully.";
        header("Location: index.php");
        exit();
    }
}
// --- DELETE LOGIC END ---

// --- EDIT/UPDATE LOGIC START ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_resident'])) {
    $id      = mysqli_real_escape_string($conn, $_POST['res_id']);
    $fname   = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob     = $_POST['dob'];
    $sex     = $_POST['sex'];
    $purok   = $_POST['purok'];
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $voter   = $_POST['voter_status'];
    
    $sql = "UPDATE residents SET first_name=?, last_name=?, dob=?, sex=?, purok=?, contact_number=?, voter_status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $fname, $lname, $dob, $sex, $purok, $contact, $voter, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Resident record updated successfully!";
        header("Location: index.php");
        exit();
    }
}
// --- EDIT/UPDATE LOGIC END ---

// 1. Handle Resident Registration Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_resident'])) {
    $fname   = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob     = $_POST['dob'];
    $sex     = $_POST['sex'];
    $purok   = $_POST['purok'];
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $voter   = $_POST['voter_status'];
    
    $status  = "Single"; 
    $address = ""; 

    $sql = "INSERT INTO residents (first_name, last_name, dob, sex, civil_status, purok, address, contact_number, voter_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $fname, $lname, $dob, $sex, $status, $purok, $address, $contact, $voter);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Resident record for $fname $lname added successfully!";
        header("Location: index.php");
        exit();
    } else {
        $error = "Error adding record: " . $conn->error;
    }
}

// 2. Fetch Residents and Counts
$result = $conn->query("SELECT *, FLOOR(DATEDIFF(CURDATE(), dob) / 365.25) AS age FROM residents ORDER BY created_at DESC");
$total_residents = $result->num_rows;

// Sidebar Counts
$hh_count = $conn->query("SELECT id FROM households")->num_rows;
$cert_count = $conn->query("SELECT id FROM certificates")->num_rows;
$blotter_count = $conn->query("SELECT id FROM blotter")->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Lun Padidu MIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-item-active { background: rgba(255,255,255,0.1); border-left: 4px solid #fff; }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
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
            <a href="index.php" class="sidebar-item-active flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800">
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
            <a href="settings.php" class="flex items-center gap-3 px-3 py-2 rounded transition hover:bg-slate-800 text-slate-300">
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
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('modal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-lg shadow-blue-500/20">
                    + New Record
                </button>
                <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center text-xs font-bold text-slate-600">AD</div>
            </div>
        </header>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="mx-8 mt-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex justify-between">
                <span class="flex items-center gap-2">✨ <?php echo $_SESSION['success']; ?></span>
                <button onclick="this.parentElement.remove()" class="font-bold hover:text-green-900">&times;</button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="p-8 overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-gray-500 text-xs font-bold uppercase">Total Residents</p>
                    <h3 class="text-2xl font-bold mt-1"><?php echo $total_residents; ?></h3>
                    <p class="text-green-500 text-xs mt-2">↑ Active Database</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">Resident Registry</h3>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search residents..." class="text-sm border rounded-lg px-4 py-2 w-64 focus:outline-blue-500 transition">
                </div>
                <table class="w-full text-left text-sm" id="residentTable">
                    <thead class="bg-white text-gray-600 font-medium border-b uppercase text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Full Name</th>
                            <th class="px-6 py-4">Age</th>
                            <th class="px-6 py-4">Sex</th>
                            <th class="px-6 py-4">Purok</th>
                            <th class="px-6 py-4 text-center">Voter</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $row['age']; ?> yrs old</td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $row['sex']; ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $row['purok']; ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold <?php echo $row['voter_status'] == 'Yes' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                        <?php echo $row['voter_status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 flex justify-center gap-3">
                                    <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)" class="text-blue-600 hover:text-blue-800 font-medium">Edit</button>
                                    <button onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['first_name'].' '.$row['last_name']); ?>')" class="text-gray-400 hover:text-red-600">Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">No resident records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in">
            <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">New Resident Entry</h3>
                    <p class="text-xs text-slate-500">Add a new resident to the Barangay database</p>
                </div>
                <button onclick="document.getElementById('modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-xl">✕</button>
            </div>
            
            <form action="index.php" method="POST" class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">First Name</label>
                        <input name="first_name" required class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Last Name</label>
                        <input name="last_name" required class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Date of Birth</label>
                        <input name="dob" id="dobInput" type="date" required class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Age</label>
                        <input name="age" id="ageInput" type="number" readonly class="border bg-gray-50 rounded-lg p-2.5 text-gray-500 outline-none transition" placeholder="Calculated automatically">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Sex</label>
                        <select name="sex" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Purok</label>
                        <select name="purok" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <?php for($i=1; $i<=7; $i++) echo "<option value='Purok $i'>Purok $i</option>"; ?>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Voter Status</label>
                        <select name="voter_status" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Contact Number</label>
                        <input name="contact_number" placeholder="09xxxxxxxxx" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                    <button type="button" onclick="document.getElementById('modal').classList.add('hidden')" class="px-6 py-2.5 rounded-lg border font-semibold text-gray-600 hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" name="save_resident" class="px-6 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">
                        Save Resident Record
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in border border-blue-100">
            <div class="p-6 border-b bg-blue-50 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Edit Resident Record</h3>
                    <p class="text-xs text-slate-500">Modify existing resident information</p>
                </div>
                <button onclick="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-xl">✕</button>
            </div>
            
            <form action="index.php" method="POST" class="p-6">
                <input type="hidden" name="res_id" id="edit_id">
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">First Name</label>
                        <input name="first_name" id="edit_fname" required class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Last Name</label>
                        <input name="last_name" id="edit_lname" required class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Date of Birth</label>
                        <input name="dob" id="edit_dob" type="date" required class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Sex</label>
                        <select name="sex" id="edit_sex" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Purok</label>
                        <select name="purok" id="edit_purok" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <?php for($i=1; $i<=7; $i++) echo "<option value='Purok $i'>Purok $i</option>"; ?>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Voter Status</label>
                        <select name="voter_status" id="edit_voter" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 col-span-2">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Contact Number</label>
                        <input name="contact_number" id="edit_contact" placeholder="09xxxxxxxxx" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-6 py-2.5 rounded-lg border font-semibold text-gray-600 hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" name="update_resident" class="px-6 py-2.5 rounded-lg bg-slate-800 text-white font-semibold hover:bg-slate-900 shadow-lg transition">
                        Update Resident Record
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Logic for Search
    function searchTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#residentTable tbody tr");
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
        });
    }

    // Logic for Auto-calculating Age based on DOB
    document.getElementById('dobInput').addEventListener('change', function() {
        const birthDate = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        document.getElementById('ageInput').value = age >= 0 ? age : 0;
    });

    // OPEN EDIT MODAL & FILL DATA
    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_fname').value = data.first_name;
        document.getElementById('edit_lname').value = data.last_name;
        document.getElementById('edit_dob').value = data.dob;
        document.getElementById('edit_sex').value = data.sex;
        document.getElementById('edit_purok').value = data.purok;
        document.getElementById('edit_voter').value = data.voter_status;
        document.getElementById('edit_contact').value = data.contact_number;
        
        document.getElementById('editModal').classList.remove('hidden');
    }

    // CONFIRM DELETE
    function confirmDelete(id, name) {
        if (confirm("Are you sure you want to delete the record for " + name + "? This action cannot be undone.")) {
            window.location.href = "index.php?delete=" + id;
        }
    }
    </script>
</body>
</html>