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
    <a href="<?= BASEURL; ?>/settings" class="active">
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
        <h2>Global Settings</h2>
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

    <form action="<?= BASEURL; ?>/settings/update" method="POST">
        <div style="display: grid; grid-template-columns: 1fr; gap: 32px;">
            
            <!-- Section 1: Support footer -->
            <div class="card">
                <h3>Support Prospektiv (Article Footer CTA Component)</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: -15px; margin-bottom: 25px;">Kotak donasi/dukungan pembaca yang muncul di bagian akhir setiap detail artikel.</p>
                
                <div class="form-group">
                    <label for="support_title">Section Title</label>
                    <input type="text" id="support_title" name="support_title" value="<?= htmlspecialchars($data['settings']['support_title'] ?? ''); ?>" placeholder="E.g., ⭐ Dukung Prospektiv.id" required>
                </div>
                <div class="form-group">
                    <label for="support_description">Support Description (HTML Supported)</label>
                    <textarea id="support_description" name="support_description" rows="4" placeholder="Tulis deskripsi / ajakan berdonasi disini..." required><?= htmlspecialchars($data['settings']['support_description'] ?? ''); ?></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="support_button_text">Button Label</label>
                        <input type="text" id="support_button_text" name="support_button_text" value="<?= htmlspecialchars($data['settings']['support_button_text'] ?? ''); ?>" placeholder="E.g., Dukung Kami" required>
                    </div>
                    <div class="form-group">
                        <label for="support_button_link">Button Link (URL)</label>
                        <input type="text" id="support_button_link" name="support_button_link" value="<?= htmlspecialchars($data['settings']['support_button_link'] ?? ''); ?>" placeholder="E.g., https://saweria.co/prospektiv" required>
                    </div>
                </div>
            </div>

            <!-- Section 2: Header cta -->
            <div class="card">
                <h3>Support Prospektiv (Header CTA Button)</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: -15px; margin-bottom: 25px;">Tombol ajakan bertindak (CTA) utama yang selalu menempel di bagian header atas website.</p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="header_cta_text">Button Label</label>
                        <input type="text" id="header_cta_text" name="header_cta_text" value="<?= htmlspecialchars($data['settings']['header_cta_text'] ?? ''); ?>" placeholder="E.g., Dukung Kami" required>
                    </div>
                    <div class="form-group">
                        <label for="header_cta_link">Button Link (URL)</label>
                        <input type="text" id="header_cta_link" name="header_cta_link" value="<?= htmlspecialchars($data['settings']['header_cta_link'] ?? ''); ?>" placeholder="E.g., https://saweria.co/prospektiv" required>
                    </div>
                </div>
            </div>

            <!-- Section 3: Homepage settings -->
            <div class="card">
                <h3>Homepage Custom Branding</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: -15px; margin-bottom: 25px;">Blok informasi editorial atau deskripsi &quot;Tentang Kami&quot; yang ditampilkan pada sidebar homepage utama.</p>
                
                <div class="form-group">
                    <label for="about_us_text">About Us / Editor Notification</label>
                    <textarea id="about_us_text" name="about_us_text" rows="5" placeholder="Tulis penjelasan singkat tentang Prospektiv.id..." required><?= htmlspecialchars($data['settings']['about_us_text'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div style="text-align: right; margin-bottom: 40px;">
                <button type="submit" class="btn btn-success" style="padding: 14px 32px; font-size: 15px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Save Settings
                </button>
            </div>

        </div>
    </form>
</div>

</body>
</html>
