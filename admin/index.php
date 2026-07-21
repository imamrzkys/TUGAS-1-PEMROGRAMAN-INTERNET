<?php
/**
 * Admin Dashboard
 * CV Multi-User Application
 */

require_once '../config/database.php';
require_once '../config/session.php';

requireAdmin();

// Get statistics
$conn = getDBConnection();

// Total users
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 0");
$total_users = $result->fetch_assoc()['total'];

// Total admins
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 1");
$total_admins = $result->fetch_assoc()['total'];

// Get default CV username
$stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'default_cv_username'");
$stmt->execute();
$result = $stmt->get_result();
$default_username = 'imam_rizki';
if ($result->num_rows > 0) {
    $default_username = $result->fetch_assoc()['setting_value'];
}
$stmt->close();

// Get all users
$users = [];
$result = $conn->query("SELECT u.id, u.username, u.email, u.full_name, u.is_admin, u.created_at, cv.ipk, cv.semester FROM users u LEFT JOIN cv_data cv ON u.id = cv.user_id ORDER BY u.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

closeDBConnection($conn);

// Handle logout
if (isset($_GET['logout'])) {
    logout();
}

// Handle set default CV
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_default'])) {
    $new_default = $_POST['default_username'];
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'default_cv_username'");
    $stmt->bind_param("s", $new_default);
    $stmt->execute();
    $stmt->close();
    closeDBConnection($conn);
    header("Location: index.php?success=default_updated");
    exit();
}

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND is_admin = 0");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    closeDBConnection($conn);
    header("Location: index.php?success=user_deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CV Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #0a1628 0%, #1a3a6b 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            text-align: center;
        }
        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: #0a1628;
            font-family: 'Playfair Display', serif;
        }
        .stat-label {
            font-size: 14px;
            color: #64748b;
            margin-top: 5px;
        }
        .users-table {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            font-size: 13px;
            color: #64748b;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        tr:hover {
            background: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-admin {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-user {
            background: #dbeafe;
            color: #1e40af;
        }
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
            display: inline-block;
        }
        .btn-view {
            background: #0a1628;
            color: white;
        }
        .btn-delete {
            background: #dc2626;
            color: white;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        .default-cv-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            margin-bottom: 30px;
        }
        .default-cv-section h3 {
            margin-bottom: 15px;
        }
        .default-cv-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .default-cv-form select {
            flex: 1;
            padding: 10px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
        }
        .default-cv-form button {
            padding: 10px 24px;
            background: #0a1628;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fa-solid fa-shield-halved"></i> Admin Panel</h2>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="index.php"><i class="fa-solid fa-home"></i> Dashboard</a></li>
                <li><a href="/project_cv/<?= $default_username ?>" target="_blank"><i class="fa-solid fa-eye"></i> Lihat CV Default</a></li>
                <li><a href="?logout=1"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <div class="admin-header">
                <h1><i class="fa-solid fa-chart-line"></i> Admin Dashboard</h1>
                <p>Kelola pengguna dan pengaturan platform CV</p>
            </div>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check-circle"></i> 
                    <?php if ($_GET['success'] == 'default_updated'): ?>
                        CV default berhasil diperbarui!
                    <?php elseif ($_GET['success'] == 'user_deleted'): ?>
                        User berhasil dihapus!
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?= $total_users ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $total_admins ?></div>
                    <div class="stat-label">Total Admins</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $total_users + $total_admins ?></div>
                    <div class="stat-label">Total Accounts</div>
                </div>
            </div>
            
            <div class="default-cv-section">
                <h3><i class="fa-solid fa-star"></i> Pengaturan CV Default</h3>
                <p style="color: #64748b; font-size: 13px; margin-bottom: 15px;">
                    CV ini akan ditampilkan ketika pengguna mengakses <code>/project_cv/</code>
                </p>
                <form method="POST" class="default-cv-form">
                    <select name="default_username" required>
                        <?php foreach ($users as $user): ?>
                            <?php if ($user['is_admin'] == 0): ?>
                                <option value="<?= htmlspecialchars($user['username']) ?>" <?= $user['username'] == $default_username ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($user['full_name']) ?> (@<?= htmlspecialchars($user['username']) ?>)
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="set_default">
                        <i class="fa-solid fa-save"></i> Simpan
                    </button>
                </form>
            </div>
            
            <div class="users-table">
                <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-users"></i> Daftar Pengguna</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>IPK</th>
                            <th>Semester</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <?php if ($user['is_admin']): ?>
                                    <span class="badge badge-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge badge-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $user['ipk'] ? number_format($user['ipk'], 2) : '-' ?></td>
                            <td><?= $user['semester'] ?? '-' ?></td>
                            <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <a href="/project_cv/<?= htmlspecialchars($user['username']) ?>" target="_blank" class="btn-action btn-view">
                                    <i class="fa-solid fa-eye"></i> Lihat
                                </a>
                                <?php if (!$user['is_admin']): ?>
                                    <a href="?delete=<?= $user['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
