<?php
session_start();
include 'db.php';

$message = "";
$messageClass = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic Validation
    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $messageClass = "bg-red-100 text-red-600";
    } else {
        // Check if username already exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $message = "Username is already taken.";
            $messageClass = "bg-red-100 text-red-600";
        } else {
            // Hash password and Save
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, full_name) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $full_name);

            if ($stmt->execute()) {
                $message = "Account created successfully! <a href='login.php' class='underline'>Login here</a>";
                $messageClass = "bg-green-100 text-green-700";
            } else {
                $message = "Error: " . $conn->error;
                $messageClass = "bg-red-100 text-red-600";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Register - Barangay MIS</title>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
        <div class="text-center mb-8">
            <span class="text-4xl">🏛️</span>
            <h2 class="text-2xl font-bold text-slate-800 mt-4">Create Account</h2>
            <p class="text-slate-500 text-sm">Register a new system administrator</p>
        </div>

        <?php if($message): ?>
            <div class="<?php echo $messageClass; ?> p-3 rounded-lg text-sm mb-4">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Full Name</label>
                <input type="text" name="full_name" required class="w-full border rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Username</label>
                <input type="text" name="username" required class="w-full border rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Confirm Password</label>
                <input type="password" name="confirm_password" required class="w-full border rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition mt-2 shadow-lg shadow-blue-500/30">
                Register Account
            </button>
        </form>

        <div class="text-center mt-6">
            <p class="text-sm text-slate-500">
                Already have an account? 
                <a href="login.php" class="text-blue-600 font-bold hover:underline">Login</a>
            </p>
        </div>
    </div>
</body>
</html>