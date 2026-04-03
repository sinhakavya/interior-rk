<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$db = Database::getInstance()->getConnection();

// Handle actions
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = in_array($_GET['status'], ['new', 'contacted', 'closed']) ? $_GET['status'] : 'new';
    
    $stmt = $db->prepare("UPDATE enquiries SET status=? WHERE id=?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    
    logAdminAction('status_change', "Changed enquiry #$id status to $status");
    header('Location: dashboard.php');
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $stmt = $db->prepare("DELETE FROM enquiries WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    logAdminAction('delete', "Deleted enquiry #$id");
    header('Location: dashboard.php');
    exit;
}

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rk-enquiries-' . date('Y-m-d') . '.csv"');
    
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Project Type', 'Budget', 'Services', 'Message', 'Status', 'Date']);
    
    $result = $db->query("SELECT * FROM enquiries ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

// Pagination and filters
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

// Get total count
$total = $db->query("SELECT COUNT(*) as count FROM enquiries")->fetch_assoc()['count'];
$totalPages = ceil($total / $perPage);

// Fetch enquiries
$stmt = $db->prepare("SELECT * FROM enquiries ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$enquiries = $stmt->get_result();

// Get statistics
$stats = $db->query("
    SELECT 
        COUNT(*) as total,
        SUM(status = 'new') as new_count,
        SUM(status = 'contacted') as contacted_count,
        SUM(status = 'closed') as closed_count,
        SUM(DATE(created_at) = CURDATE()) as today_count
    FROM enquiries
")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RK Interiors - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <nav class="navbar">
            <div class="nav-brand">
                <div class="logo-small">RK</div>
                <div>
                    <h2>RK Interiors</h2>
                    <small>Enquiry Management Dashboard</small>
                </div>
            </div>
            <div class="nav-user">
                <span>Welcome, <?= htmlspecialchars($_SESSION['rk_user']) ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </nav>
        
        <div class="container">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Enquiries</h3>
                    <div class="stat-number"><?= $stats['total'] ?></div>
                </div>
                <div class="stat-card stat-today">
                    <h3>Today</h3>
                    <div class="stat-number"><?= $stats['today_count'] ?></div>
                </div>
                <div class="stat-card stat-new">
                    <h3>New</h3>
                    <div class="stat-number"><?= $stats['new_count'] ?></div>
                </div>
                <div class="stat-card stat-contacted">
                    <h3>Contacted</h3>
                    <div class="stat-number"><?= $stats['contacted_count'] ?></div>
                </div>
                <div class="stat-card stat-closed">
                    <h3>Closed</h3>
                    <div class="stat-number"><?= $stats['closed_count'] ?></div>
                </div>
            </div>
            
            <!-- Actions Bar -->
            <div class="actions-bar">
                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search by name or phone..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <button type="submit" class="btn-primary">Search</button>
                    <a href="dashboard.php?export=1" class="btn-export">Export CSV</a>
                </form>
            </div>
            
            <!-- Enquiries Table -->
            <div class="table-container">
                <table class="enquiries-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Project</th>
                            <th>Budget</th>
                            <th>Services</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $enquiries->fetch_assoc()): ?>
                        <tr class="status-<?= $row['status'] ?>">
                            <td><?= $row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                            <td><a href="tel:<?= $row['phone'] ?>"><?= htmlspecialchars($row['phone']) ?></a></td>
                            <td><?= htmlspecialchars($row['email'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($row['project_type'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($row['budget'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($row['services'] ?: '—') ?></td>
                            <td class="message-cell"><?= truncate($row['message'] ?? '', 80) ?></td>
                            <td><?= getStatusBadge($row['status']) ?></td>
                            <td><?= formatDate($row['created_at']) ?></td>
                            <td class="actions">
                                <?php if ($row['status'] !== 'contacted'): ?>
                                    <a href="?status=contacted&id=<?= $row['id'] ?>" class="btn-status contacted">Contacted</a>
                                <?php endif; ?>
                                <?php if ($row['status'] !== 'closed'): ?>
                                    <a href="?status=closed&id=<?= $row['id'] ?>" class="btn-status closed">Close</a>
                                <?php endif; ?>
                                <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Delete this enquiry?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>