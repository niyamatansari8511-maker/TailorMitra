<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['tailor_id'])) {
    header("Location: index.php");
    exit();
}

$tailor_id = (int)$_SESSION['tailor_id'];

// Get tailor name
$stmt = $conn->prepare("SELECT name FROM tailors WHERE id = ?");
$stmt->bind_param("i", $tailor_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $tailor_name = htmlspecialchars($row['name']);
} else {
    session_destroy();
    header("Location: index.php");
    exit();
}
$stmt->close();

// Handle production submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_work'])) {
    $op_id = (int)($_POST['operation_id'] ?? 0);
    $qty   = (int)($_POST['quantity'] ?? 0);
    $company = trim($_POST['company'] ?? '');
    $colour  = trim($_POST['colour'] ?? '');
    $style   = trim($_POST['style'] ?? '');
    $code    = trim($_POST['code'] ?? '');
    $date = date('Y-m-d');

    if ($op_id > 0 && $qty > 0) {
        $rateStmt = $conn->prepare("SELECT current_rate FROM operations WHERE id = ?");
        $rateStmt->bind_param("i", $op_id);
        $rateStmt->execute();
        $rateResult = $rateStmt->get_result();
        if ($rateRow = $rateResult->fetch_assoc()) {
            $rate = $rateRow['current_rate'];
            $stmt = $conn->prepare("INSERT INTO production (tailor_id, operation_id, quantity, rate_at_time, company_name, colour, style, product_code, production_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidsssss", $tailor_id, $op_id, $qty, $rate, $company, $colour, $style, $code, $date);
            if ($stmt->execute()) {
                $msg = "✅ Work submitted! Rate: ₹$rate/piece";
            } else {
                $msg = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $msg = "❌ Invalid operation selected.";
        }
        $rateStmt->close();
    } else {
        $msg = "❌ Please select operation and valid quantity.";
    }
}

// Mark attendance
if (isset($_POST['mark_attendance'])) {
    $status = $_POST['status'] === 'Present' ? 'Present' : 'Absent';
    $today = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO attendance (tailor_id, attendance_date, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = ?");
    $stmt->bind_param("isss", $tailor_id, $today, $status, $status);
    if ($stmt->execute()) {
        $att_msg = "✅ Attendance marked as $status";
    } else {
        $att_msg = "❌ Failed to mark attendance: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TailorMitra | Tailor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { transition: all 0.2s ease; }
        body { background: #f1f5f9; font-family: 'Inter', system-ui, sans-serif; }
        .sidebar-item:hover { background: #eef2ff; transform: translateX(4px); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -12px rgba(0,0,0,0.1); }
        input, select, textarea { border-radius: 12px; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; width: 100%; }
        input:focus, select:focus { outline: none; border-color: #4f46e5; ring: 2px solid #4f46e5; }
        .table-container { border-radius: 20px; overflow: auto; }
    </style>
</head>
<body class="antialiased">

<div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-72 bg-white shadow-xl z-10 flex flex-col">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <i class="fas fa-cut text-3xl text-indigo-600"></i>
                <span class="text-2xl font-bold text-gray-800">Tailor<span class="text-indigo-600">Mitra</span></span>
            </div>
            <p class="text-xs text-gray-500 mt-2">Garment Production System</p>
        </div>
        <div class="flex-1 py-6 px-4 space-y-2">
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer bg-indigo-50 text-indigo-700 font-semibold" data-tab="rates">
                <i class="fas fa-tags w-5"></i> <span>Piece Rates</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-gray-600 hover:bg-indigo-50" data-tab="attendance">
                <i class="fas fa-calendar-check w-5"></i> <span>Mark Attendance</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-gray-600 hover:bg-indigo-50" data-tab="attendance_history">
                <i class="fas fa-history w-5"></i> <span>Attendance History</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-gray-600 hover:bg-indigo-50" data-tab="submit">
                <i class="fas fa-clipboard-list w-5"></i> <span>Submit Work</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-gray-600 hover:bg-indigo-50" data-tab="mywork">
                <i class="fas fa-chart-line w-5"></i> <span>My Work & Income</span>
            </div>
        </div>
        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center gap-3 px-2 py-2">
                <i class="fas fa-user-circle text-2xl text-indigo-500"></i>
                <div class="flex-1">
                    <p class="text-sm font-bold"><?php echo $tailor_name; ?></p>
                    <p class="text-xs text-gray-500">Tailor</p>
                </div>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full text-sm flex items-center gap-1"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto p-6 md:p-8">
        <div class="flex justify-between items-center mb-8 bg-white p-4 rounded-2xl shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Welcome, <?php echo $tailor_name; ?>!</h1>
                <p class="text-gray-500 text-sm">Manage your daily work and earnings.</p>
            </div>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full font-semibold flex items-center gap-2 shadow-md transition"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Piece Rates Tab -->
        <div id="rates-section" class="tab-content active">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php
                $rates = $conn->query("SELECT operation_name, current_rate FROM operations ORDER BY id");
                if ($rates && $rates->num_rows > 0):
                    while($r = $rates->fetch_assoc()):
                ?>
                <div class="card-hover bg-white rounded-2xl shadow-sm p-5 border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600"><i class="fas fa-tshirt"></i></div>
                        <div>
                            <p class="font-medium text-gray-800"><?php echo htmlspecialchars($r['operation_name']); ?></p>
                            <p class="text-xs text-gray-500">per piece</p>
                        </div>
                    </div>
                    <div class="text-xl font-bold text-indigo-600">₹<?php echo number_format($r['current_rate'], 2); ?></div>
                </div>
                <?php endwhile; endif; ?>
            </div>
        </div>

        <!-- Mark Attendance Tab -->
        <div id="attendance-section" class="tab-content hidden">
            <div class="bg-white rounded-2xl shadow-sm p-6 max-w-md">
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2"><i class="fas fa-fingerprint text-indigo-500"></i> Today's Attendance</h3>
                <?php if(isset($att_msg)): ?>
                    <div class="bg-green-50 text-green-700 p-3 rounded-xl mb-4"><?php echo $att_msg; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Status</label>
                        <select name="status" class="border-gray-200 rounded-xl w-full p-3">
                            <option value="Present">✅ Present</option>
                            <option value="Absent">❌ Absent</option>
                        </select>
                    </div>
                    <button type="submit" name="mark_attendance" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl w-full font-semibold transition"><i class="fas fa-check-circle mr-2"></i>Mark Attendance</button>
                </form>
            </div>
        </div>

        <!-- Attendance History Tab -->
        <div id="attendance_history-section" class="tab-content hidden">
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 font-semibold text-gray-700">
                    <i class="fas fa-history mr-2"></i> Your Attendance Records
                </div>
                <div class="table-container">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php
                            $attStmt = $conn->prepare("SELECT attendance_date, status FROM attendance WHERE tailor_id = ? ORDER BY attendance_date DESC");
                            $attStmt->bind_param("i", $tailor_id);
                            $attStmt->execute();
                            $attResult = $attStmt->get_result();
                            if ($attResult->num_rows == 0):
                            ?>
                            <tr><td colspan="2" class="px-6 py-8 text-center text-gray-400">No attendance records found.</td></tr>
                            <?php else: while($att = $attResult->fetch_assoc()): 
                                $statusClass = $att['status'] == 'Present' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50';
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-700"><?php echo htmlspecialchars($att['attendance_date']); ?></td>
                                <td class="px-6 py-3 text-sm"><span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $statusClass; ?>"><?php echo $att['status']; ?></span></td>
                            </tr>
                            <?php endwhile; endif; $attStmt->close(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Submit Work Tab -->
        <div id="submit-section" class="tab-content hidden">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2"><i class="fas fa-pen-alt text-indigo-500"></i> Submit Completed Work</h3>
                <?php if(isset($msg)): ?>
                    <div class="bg-green-50 text-green-700 p-3 rounded-xl mb-4"><?php echo $msg; ?></div>
                <?php endif; ?>
                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><label class="block text-sm font-medium mb-1">Operation *</label><select name="operation_id" class="border-gray-200" required><?php $ops = $conn->query("SELECT id, operation_name, current_rate FROM operations"); while($op = $ops->fetch_assoc()) echo "<option value='{$op['id']}'>{$op['operation_name']} (₹{$op['current_rate']}/pc)</option>"; ?></select></div>
                        <div><label class="block text-sm font-medium mb-1">Quantity *</label><input type="number" name="quantity" placeholder="Number of pieces" min="1" required></div>
                        <div><label class="block text-sm font-medium mb-1">Company name</label><input type="text" name="company" placeholder="e.g., Arrow"></div>
                        <div><label class="block text-sm font-medium mb-1">Colour</label><input type="text" name="colour" placeholder="e.g., Blue"></div>
                        <div><label class="block text-sm font-medium mb-1">Style</label><input type="text" name="style" placeholder="e.g., Formal"></div>
                        <div><label class="block text-sm font-medium mb-1">Code / PO</label><input type="text" name="code" placeholder="Order reference"></div>
                    </div>
                    <button type="submit" name="submit_work" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold w-full md:w-auto"><i class="fas fa-cloud-upload-alt mr-2"></i> Submit Work</button>
                </form>
            </div>
        </div>

        <!-- My Work & Income Tab -->
        <div id="mywork-section" class="tab-content hidden">
            <?php
            $total_income = 0;
            $stmt = $conn->prepare("SELECT SUM(quantity * rate_at_time) as total FROM production WHERE tailor_id = ?");
            $stmt->bind_param("i", $tailor_id);
            $stmt->execute();
            $total_result = $stmt->get_result();
            if ($total_row = $total_result->fetch_assoc()) {
                $total_income = $total_row['total'] ?? 0;
            }
            $stmt->close();
            ?>
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-2xl p-6 text-white mb-8 flex justify-between items-center">
                <div><i class="fas fa-rupee-sign text-3xl opacity-80"></i><p class="text-sm mt-1">Total Earnings (All Time)</p></div>
                <div class="text-4xl font-bold">₹<?php echo number_format($total_income, 2); ?></div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 font-semibold text-gray-700"><i class="fas fa-history mr-2"></i> Work History</div>
                <div class="table-container">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Date</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Operation</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Qty</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Rate</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Total</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Company</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php
                            $prod_stmt = $conn->prepare("SELECT p.*, o.operation_name FROM production p JOIN operations o ON p.operation_id = o.id WHERE p.tailor_id = ? ORDER BY p.production_date DESC");
                            $prod_stmt->bind_param("i", $tailor_id);
                            $prod_stmt->execute();
                            $prod_result = $prod_stmt->get_result();
                            if ($prod_result->num_rows == 0):
                            ?>
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">No work submitted yet.</td></tr>
                            <?php else: while($r = $prod_result->fetch_assoc()): $total = $r['quantity'] * $r['rate_at_time']; ?>
                            <tr class="hover:bg-gray-50"><td class="px-6 py-3 text-sm"><?php echo htmlspecialchars($r['production_date']); ?></td><td class="px-6 py-3 text-sm"><?php echo htmlspecialchars($r['operation_name']); ?></td><td class="px-6 py-3 text-sm"><?php echo $r['quantity']; ?></td><td class="px-6 py-3 text-sm">₹<?php echo $r['rate_at_time']; ?></td><td class="px-6 py-3 text-sm font-semibold text-green-600">₹<?php echo $total; ?></td><td class="px-6 py-3 text-sm"><?php echo htmlspecialchars($r['company_name'] ?? '-'); ?></td></tr>
                            <?php endwhile; endif; $prod_stmt->close(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.sidebar-item').forEach(item => {
        item.addEventListener('click', () => {
            const tab = item.getAttribute('data-tab');
            document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
            document.getElementById(`${tab}-section`).classList.remove('hidden');
            document.querySelectorAll('.sidebar-item').forEach(si => {
                si.classList.remove('bg-indigo-50', 'text-indigo-700', 'font-semibold');
                si.classList.add('text-gray-600');
            });
            item.classList.add('bg-indigo-50', 'text-indigo-700', 'font-semibold');
            item.classList.remove('text-gray-600');
        });
    });
</script>
</body>
</html>