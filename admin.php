<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Shoe";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all orders
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - StepUp Shoes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: var(--bg);
            min-height: 100vh;
        }

        /* ========== ADMIN HEADER ========== */
        .admin-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: white;
            padding: 2rem;
        }

        .admin-header-inner {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .admin-header h1 span {
            color: var(--accent);
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-store {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s;
        }

        .btn-store:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .btn-logout {
            background: var(--accent);
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        /* ========== STATS BAR ========== */
        .stats-bar {
            max-width: 1300px;
            margin: -1.5rem auto 2rem;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-icon.orders { background: #ede9fe; }
        .stat-icon.revenue { background: #dcfce7; }
        .stat-icon.latest { background: #fef3c7; }

        .stat-info h3 {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text);
        }

        .stat-info p {
            font-size: 0.8rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* ========== TABLE SECTION ========== */
        .table-section {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        .table-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .table-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 1.15rem;
            font-weight: 600;
        }

        .table-header .order-count {
            font-size: 0.85rem;
            color: var(--text-light);
            background: var(--bg);
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            font-weight: 500;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        thead th {
            padding: 0.85rem 1.25rem;
            text-align: left;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody td {
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            color: var(--text);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .td-id {
            font-weight: 600;
            color: var(--accent);
        }

        .td-price {
            font-weight: 600;
            color: #059669;
        }

        .td-shoe {
            font-weight: 500;
        }

        /* ========== REMOVE BUTTON ========== */
        .btn-remove {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 0.45rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-remove:hover {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        /* ========== TOAST NOTIFICATION ========== */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #1a1a2e;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 10px 40px rgba(0,0,0,0.25);
            z-index: 9999;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s ease;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success { border-left: 4px solid #10b981; }
        .toast.error { border-left: 4px solid #dc2626; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .admin-header-inner {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            .stats-bar {
                grid-template-columns: 1fr;
                margin-top: -1rem;
            }
            .table-header {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <!-- ADMIN HEADER -->
    <div class="admin-header">
        <div class="admin-header-inner">
            <h1>Step<span>Up</span> Admin Panel</h1>
            <div class="header-actions">
                <a href="index.php" class="btn-store">← Back to Store</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-bar">
        <div class="stat-card">
            <div class="stat-icon orders">📦</div>
            <div class="stat-info">
                <h3><?php echo $result ? $result->num_rows : 0; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon revenue">💰</div>
            <div class="stat-info">
                <?php
                    $totalRevenue = 0;
                    $orders = [];
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $orders[] = $row;
                            // Extract numeric value from price string
                            $price = preg_replace('/[^0-9]/', '', $row['shoe_price']);
                            $totalRevenue += (int)$price;
                        }
                    }
                ?>
                <h3>₹<?php echo number_format($totalRevenue); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon latest">📅</div>
            <div class="stat-info">
                <h3><?php echo date("d M Y"); ?></h3>
                <p>Today's Date</p>
            </div>
        </div>
    </div>

    <!-- ORDERS TABLE -->
    <div class="table-section">
        <div class="table-card">
            <div class="table-header">
                <h2>📋 All Orders</h2>
                <span class="order-count"><?php echo count($orders); ?> orders found</span>
            </div>

            <?php if (count($orders) > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Shoe Name</th>
                            <th>Price</th>
                            <th>Size</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTable">
                        <?php foreach ($orders as $row): ?>
                        <tr id="row-<?php echo $row['id']; ?>">
                            <td class="td-id">#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td class="td-shoe"><?php echo htmlspecialchars($row['shoe_name']); ?></td>
                            <td class="td-price"><?php echo htmlspecialchars($row['shoe_price']); ?></td>
                            <td>UK <?php echo htmlspecialchars($row['size']); ?></td>
                            <td><?php echo htmlspecialchars($row['address']); ?></td>
                            <td>
                                <button class="btn-remove" onclick="removeOrder(<?php echo $row['id']; ?>)">
                                    ✕ Remove
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>No orders yet</h3>
                <p>When customers place orders, they'll appear here.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast" id="toast"></div>

    <script>
        function removeOrder(id) {
            if (!confirm('Are you sure you want to remove this order?')) return;

            fetch('delete_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Animate row removal
                    const row = document.getElementById('row-' + id);
                    row.style.transition = 'all 0.4s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(30px)';
                    setTimeout(() => {
                        row.remove();
                        // Check if table is empty
                        const tbody = document.getElementById('ordersTable');
                        if (tbody && tbody.children.length === 0) {
                            location.reload();
                        }
                    }, 400);
                    showToast('Order #' + id + ' removed successfully', 'success');
                } else {
                    showToast('Failed to remove order: ' + data.message, 'error');
                }
            })
            .catch(() => {
                showToast('Something went wrong!', 'error');
            });
        }

        function showToast(message, type) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast ' + type + ' show';
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    </script>

</body>
</html>
<?php $conn->close(); ?>
