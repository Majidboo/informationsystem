<?php 
session_start();
include 'db.php'; 

// 1. Handle Certificate Issuance (Save to Database)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['issue_cert'])) {
    $resident_id = mysqli_real_escape_string($conn, $_POST['resident_id']);
    $cert_type   = mysqli_real_escape_string($conn, $_POST['cert_type']);
    $purpose     = mysqli_real_escape_string($conn, $_POST['purpose']);
    $ref_no      = "CERT-" . date("Ymd") . "-" . rand(100, 999);

    $sql = "INSERT INTO certificates (resident_id, cert_type, purpose, reference_no, status) 
            VALUES ('$resident_id', '$cert_type', '$purpose', '$ref_no', 'Issued')";

    if ($conn->query($sql)) {
        $_SESSION['success'] = "Certificate $ref_no generated successfully!";
        header("Location: certificates.php");
        exit();
    }
}

// FIX: Using 'fullname' directly as per your table structure
$query = "SELECT c.*, r.fullname 
          FROM certificates c 
          JOIN residents r ON c.resident_id = r.id 
          ORDER BY c.created_at DESC";
$result = $conn->query($query);
$total_certs = $result->num_rows;

// Fetch counts for Sidebar
$res_count_res = $conn->query("SELECT id FROM residents");
$res_count = $res_count_res->num_rows;

$hh_count_res = $conn->query("SELECT id FROM households");
$hh_count = $hh_count_res->num_rows;

// FIX: Corrected duplicate query to ensure the dropdown works
$residents_list = $conn->query("SELECT id, fullname FROM residents ORDER BY fullname ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificates - Barangay Lun Padidu MIS</title>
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
            <a href="certificates.php" class="sidebar-item-active flex items-center justify-between px-3 py-2 rounded transition hover:bg-slate-800">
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

        <div class="p-4 text-[11px] text-slate-400 border-t border-slate-700 text-center">
            System Online
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-16 bg-white border-b flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-gray-800">Certificate Issuance</h2>
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('certModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-lg shadow-blue-500/20">
                    + Issue Certificate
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
                    <h3 class="font-bold text-gray-700">Recent Transactions</h3>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search Reference or Name..." 
                           class="text-sm border rounded-lg px-4 py-2 w-80 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>

                <table class="w-full text-left text-sm" id="certTable">
                    <thead class="bg-white text-gray-600 font-medium border-b uppercase text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Ref No.</th>
                            <th class="px-6 py-4">Resident Name</th>
                            <th class="px-6 py-4">Certificate Type</th>
                            <th class="px-6 py-4">Purpose</th>
                            <th class="px-6 py-4">Date Issued</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-mono text-blue-600 font-bold"><?php echo $row['reference_no']; ?></td>
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 uppercase">
                                        <?php echo $row['cert_type']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 italic"><?php echo $row['purpose']; ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-600 hover:underline font-bold">Print</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">No certificates issued yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="certModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-6 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Issue New Certificate</h3>
                <button onclick="document.getElementById('certModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <form action="certificates.php" method="POST" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Select Resident</label>
                    <select name="resident_id" required class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choose Resident --</option>
                        <?php if($residents_list): ?>
                            <?php while($res = $residents_list->fetch_assoc()): ?>
                                <option value="<?php echo $res['id']; ?>"><?php echo htmlspecialchars($res['fullname']); ?></option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Certificate Type</label>
                    <select name="cert_type" class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                        <option>Barangay Clearance</option>
                        <option>Certificate of Residency</option>
                        <option>Certificate of Indigency</option>
                        <option>First Time Job Seeker</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Purpose</label>
                    <textarea name="purpose" required class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500" rows="3" placeholder="e.g. Local Employment, Scholarship, ID application"></textarea>
                </div>
                <div class="pt-4 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('certModal').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" name="issue_cert" class="px-4 py-2 text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 rounded-lg shadow-md transition">Generate Cert</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function searchTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#certTable tbody tr");
        rows.forEach(row => {
            if(row.innerText.toLowerCase().includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
    </script>
</body>
</html>