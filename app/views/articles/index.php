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
    <style>
        .btn-quick-import {
            background: linear-gradient(135deg, #7c3aed, #db2777);
            color: white;
        }
        .btn-quick-import:hover {
            box-shadow: 0 8px 16px rgba(219, 39, 119, 0.25);
        }
    </style>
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
    <a href="<?= BASEURL; ?>/articles" class="active">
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
    <a href="<?= BASEURL; ?>/users">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        Users
    </a>
    <?php endif; ?>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h2>Manage Articles</h2>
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

    <!-- Article Management Card -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; flex-wrap: wrap; gap: 15px;">
            <h3 style="margin: 0; border: none; padding: 0;">Article List</h3>
            <div style="display: flex; gap: 12px;">
                <a href="<?= BASEURL; ?>/articles/import" class="btn btn-quick-import">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    Quick JSON Import
                </a>
                <a href="<?= BASEURL; ?>/articles/create" class="btn btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Create Article
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Article Details</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th style="width: 180px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['articles'] as $article): ?>
                    <tr>
                        <td><strong>#<?= $article['id']; ?></strong></td>
                        <td>
                            <?php $article_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($article['created_at'])) . '/' . $article['id'] . '/' . $article['slug']; ?>
                            <a href="<?= $article_url; ?>" target="_blank" style="font-weight: 700; color: #0f172a; text-decoration: none; line-height: 1.4; transition: color 0.2s ease;" onmouseover="this.style.color='var(--accent-indigo)'" onmouseout="this.style.color='#0f172a'">
                                <?= htmlspecialchars($article['title']); ?>
                            </a>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                Slug: <code><?= htmlspecialchars($article['slug']); ?></code>
                            </div>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: var(--text-main); background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-size: 13px;">
                                <?= htmlspecialchars($article['category_name'] ?? 'General'); ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 500; color: var(--text-main);"><?= htmlspecialchars($article['author_name']); ?></span>
                        </td>
                        <td>
                            <span class="badge badge-<?= $article['status']; ?>">
                                <?= ucfirst($article['status']); ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="<?= BASEURL; ?>/articles/edit/<?= $article['id']; ?>" class="btn" style="padding: 8px 16px; font-size: 13px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                    Edit
                                </a>
                                <a href="<?= BASEURL; ?>/articles/delete/<?= $article['id']; ?>" class="btn btn-danger" style="padding: 8px 16px; font-size: 13px;" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini permanen beserta seluruh section di dalamnya?');">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($data['articles'])): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 40px; color: var(--text-muted);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: #cbd5e1; margin-bottom: 12px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            <div>Belum ada artikel yang diterbitkan. Silakan buat artikel baru!</div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
