<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title']; ?></title>
    <!-- Google Fonts Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Link Unified CMS Styling -->
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/cms.css">
</head>
<body>

<!-- Sidebar Menu -->
<div class="sidebar">
    <h2>
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
        Prospektiv.id
    </h2>
    <a href="<?= BASEURL; ?>/dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
        Dashboard
    </a>
    <a href="<?= BASEURL; ?>/articles">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        Articles
    </a>
    <a href="<?= BASEURL; ?>/categories">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
        Categories
    </a>
    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'super_admin'): ?>
    <a href="<?= BASEURL; ?>/settings">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
        Settings
    </a>
    <a href="<?= BASEURL; ?>/users" class="active">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        Users
    </a>
    <?php endif; ?>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Manage Users</h2>
        <div class="user-profile">
            <div class="user-avatar">
                <?= isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'A'; ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= $_SESSION['user_name'] ?? 'Admin'; ?></span>
                <span class="user-role"><?= isset($_SESSION['user_role']) ? ucfirst($_SESSION['user_role']) : 'Admin'; ?></span>
            </div>
            <a href="<?= BASEURL; ?>/auth/logout" class="btn-logout">Logout</a>
        </div>
    </div>

    <!-- Alert / Flash Message -->
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="alert">
            <?= $_SESSION['flash']; ?>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr; gap: 32px;">
        <!-- Add New User Card -->
        <div class="card">
            <h3>Add New User</h3>
            <form action="<?= BASEURL; ?>/users/store" method="POST">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="john@prospektiv.id" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="role">User Role</label>
                        <select id="role" name="role" required>
                            <option value="editor">Editor</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="16" y1="11" x2="22" y2="11"></line></svg>
                    Add Contributor
                </button>
            </form>
        </div>

        <!-- User List Card -->
        <div class="card">
            <h3>Registered Users & Contributors</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>User Details</th>
                        <th>Email Address</th>
                        <th>Role Badge</th>
                        <th>Date Registered</th>
                        <th style="width: 120px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['users'] as $user): ?>
                    <tr>
                        <td><strong>#<?= $user['id']; ?></strong></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--accent-indigo);">
                                    <?= strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <span style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($user['name']); ?></span>
                            </div>
                        </td>
                        <td><code style="background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-size: 13px; color: var(--text-main);"><?= htmlspecialchars($user['email']); ?></code></td>
                        <td>
                            <span class="badge badge-<?= $user['role'] == 'super_admin' ? 'admin' : 'editor'; ?>">
                                <?= $user['role'] == 'super_admin' ? 'Super Admin' : 'Editor'; ?>
                            </span>
                        </td>
                        <td><span style="font-weight: 500; color: var(--text-muted);"><?= date('d M Y', strtotime($user['created_at'])); ?></span></td>
                        <td style="text-align: right;">
                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <a href="<?= BASEURL; ?>/users/delete/<?= $user['id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus pengguna ini? Semua artikel yang mereka tulis mungkin tidak lagi terhubung dengan kontributor aktif.');">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                Delete
                            </a>
                            <?php else: ?>
                            <span style="font-weight: 700; color: var(--accent-indigo); font-size: 13px; display: inline-flex; align-items: center; gap: 4px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                Active (You)
                            </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
