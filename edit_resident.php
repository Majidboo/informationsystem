<?php 
session_start();
include 'db.php'; 

// 1. Fetch existing resident data
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = $conn->query("SELECT * FROM residents WHERE id = '$id'");
    if ($res->num_rows > 0) {
        $resident = $res->fetch_assoc();
    } else {
        header("Location: resident.php");
        exit();
    }
} else {
    header("Location: resident.php");
    exit();
}

// 2. Handle Update Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_resident'])) {
    $fname   = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob     = $_POST['dob'];
    $sex     = $_POST['sex'];
    $purok   = $_POST['purok'];
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $voter   = $_POST['voter_status'];
    
    $sql = "UPDATE residents SET 
            first_name = ?, 
            last_name = ?, 
            dob = ?, 
            sex = ?, 
            purok = ?, 
            contact_number = ?, 
            voter_status = ? 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $fname, $lname, $dob, $sex, $purok, $contact, $voter, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Resident record updated successfully!";
        header("Location: resident.php");
        exit();
    } else {
        $error = "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resident - Barangay Lun Padidu MIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden border border-gray-200">
        <div class="p-6 border-b bg-slate-900 text-white flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold">Edit Resident Record</h3>
                <p class="text-xs text-slate-400">Updating information for ID: <?php echo $id; ?></p>
            </div>
            <a href="resident.php" class="text-slate-400 hover:text-white transition">✕</a>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="m-6 p-4 bg-red-50 text-red-700 border border-red-200 rounded-lg">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="p-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">First Name</label>
                    <input name="first_name" required value="<?php echo htmlspecialchars($resident['first_name']); ?>" 
                           class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Last Name</label>
                    <input name="last_name" required value="<?php echo htmlspecialchars($resident['last_name']); ?>" 
                           class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Date of Birth</label>
                    <input name="dob" id="dobInput" type="date" required value="<?php echo $resident['dob']; ?>" 
                           class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Age (Auto-calculated)</label>
                    <input id="ageInput" readonly class="border bg-gray-50 rounded-lg p-2.5 text-gray-500 outline-none" placeholder="Loading...">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Sex</label>
                    <select name="sex" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <option value="Male" <?php echo ($resident['sex'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($resident['sex'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Purok</label>
                    <select name="purok" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <?php for($i=1; $i<=7; $i++): 
                            $val = "Purok $i";
                            $selected = ($resident['purok'] == $val) ? 'selected' : '';
                            echo "<option value='$val' $selected>$val</option>"; 
                        endfor; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Voter Status</label>
                    <select name="voter_status" class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <option value="Yes" <?php echo ($resident['voter_status'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                        <option value="No" <?php echo ($resident['voter_status'] == 'No') ? 'selected' : ''; ?>>No</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Contact Number</label>
                    <input name="contact_number" value="<?php echo htmlspecialchars($resident['contact_number']); ?>" 
                           class="border rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                <a href="resident.php" class="px-6 py-2.5 rounded-lg border font-semibold text-gray-600 hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" name="update_resident" class="px-6 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">
                    Update Record
                </button>
            </div>
        </form>
    </div>

    <script>
    function calculateAge() {
        const dobValue = document.getElementById('dobInput').value;
        if (dobValue) {
            const birthDate = new Date(dobValue);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            document.getElementById('ageInput').value = age + " yrs old";
        }
    }

    // Run on load and on change
    document.getElementById('dobInput').addEventListener('change', calculateAge);
    window.onload = calculateAge;
    </script>
</body>
</html>