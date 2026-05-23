<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title']; ?></title>
    <!-- Google Fonts Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #f8fafc;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --accent-indigo: #4f46e5;
            --accent-purple: #7c3aed;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: #f8fafc;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.05);
        }

        .sidebar h2 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0 0 36px 0;
            padding-left: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #a5b4fc, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            margin-bottom: 6px;
        }

        .sidebar a:hover {
            background: var(--sidebar-hover);
            color: #f8fafc;
        }

        .sidebar a.active {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.15), rgba(124, 58, 237, 0.15));
            border-left: 4px solid var(--accent-indigo);
            color: #ffffff;
            padding-left: 12px;
        }

        /* Main Content Container */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: calc(100% - 260px);
            box-sizing: border-box;
            min-height: 100vh;
        }

        /* Header Area */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.8px;
            color: #0f172a;
        }

        .header-title p {
            color: var(--text-muted);
            margin: 6px 0 0 0;
            font-size: 14px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 16px;
            background: var(--card-bg);
            padding: 10px 20px;
            border-radius: 50px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-purple));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .user-name {
            font-weight: 700;
            font-size: 14px;
            color: #0f172a;
        }

        .user-role {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .btn-logout {
            background: #fee2e2;
            color: #ef4444;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s ease;
            margin-left: 8px;
        }

        .btn-logout:hover {
            background: #fecaca;
            transform: scale(1.02);
        }

        /* Metric Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.02), 0 4px 6px -4px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-info {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .stat-val {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }

        .stat-subtext {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 8px;
            font-weight: 500;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(3deg);
        }

        /* Icon Colors */
        .icon-views { background: rgba(79, 70, 229, 0.08); color: var(--accent-indigo); }
        .icon-articles { background: rgba(124, 58, 237, 0.08); color: var(--accent-purple); }
        .icon-categories { background: rgba(16, 185, 129, 0.08); color: var(--accent-emerald); }
        .icon-users { background: rgba(245, 158, 11, 0.08); color: var(--accent-amber); }

        /* Content Dashboard Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }

        @media (min-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1.1fr 0.9fr;
            }
        }

        .card-container {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border-color);
            padding: 28px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.02), 0 4px 6px -4px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        .card-container:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.03), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 18px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.4px;
        }

        .card-title svg {
            color: var(--accent-indigo);
        }

        .card-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Top Popular Articles Table */
        .table-responsive {
            overflow-x: auto;
        }

        .premium-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .premium-table th {
            padding: 14px 16px;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid #f1f5f9;
        }

        .premium-table td {
            padding: 18px 16px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .premium-table tr:last-child td {
            border-bottom: none;
        }

        .article-title-link {
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
            transition: color 0.2s ease;
        }

        .article-title-link:hover {
            color: var(--accent-indigo);
        }

        .meta-text {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 500;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-published {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-draft {
            background: #f3f4f6;
            color: #374151;
        }

        .views-badge {
            background: rgba(79, 70, 229, 0.06);
            color: var(--accent-indigo);
            font-weight: 800;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Right Hand Charts Panels */
        .charts-container {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .chart-wrapper {
            position: relative;
            height: 260px;
            width: 100%;
            margin-top: 10px;
        }

        .empty-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 200px;
            color: var(--text-muted);
            text-align: center;
            font-size: 14px;
        }

        .empty-placeholder svg {
            margin-bottom: 12px;
            color: #cbd5e1;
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
    <a href="<?= BASEURL; ?>/dashboard" class="active">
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
    <?php if($data['user_role'] == 'super_admin'): ?>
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

<!-- Main Area -->
<div class="main-content">
    <div class="header">
        <div class="header-title">
            <h1>Analitik Dashboard</h1>
            <p>Selamat datang di sistem manajemen konten & performa Prospektiv.id</p>
        </div>
        <div class="user-profile">
            <div class="user-avatar">
                <?= strtoupper(substr($data['user_name'], 0, 1)); ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= $data['user_name']; ?></span>
                <span class="user-role"><?= ucfirst($data['user_role']); ?></span>
            </div>
            <a href="<?= BASEURL; ?>/auth/logout" class="btn-logout">Keluar</a>
        </div>
    </div>

    <!-- Top KPI Row -->
    <div class="stats-grid">
        <!-- KPI 1: Views -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Pembaca</span>
                <span class="stat-val"><?= number_format($data['stats']['total_views'], 0, ',', '.'); ?></span>
                <span class="stat-subtext">Views akumulatif artikel</span>
            </div>
            <div class="stat-icon icon-views">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </div>
        </div>

        <!-- KPI 2: Articles -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Artikel</span>
                <span class="stat-val"><?= $data['stats']['total_articles']; ?></span>
                <span class="stat-subtext"><?= $data['stats']['published_articles']; ?> Terbit • <?= $data['stats']['draft_articles']; ?> Draft</span>
            </div>
            <div class="stat-icon icon-articles">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
        </div>

        <!-- KPI 3: Categories -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Kategori</span>
                <span class="stat-val"><?= $data['stats']['total_categories']; ?></span>
                <span class="stat-subtext">Kategori pembahasan aktif</span>
            </div>
            <div class="stat-icon icon-categories">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
            </div>
        </div>

        <!-- KPI 4: Contributors -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Kontributor</span>
                <span class="stat-val"><?= $data['stats']['total_users']; ?></span>
                <span class="stat-subtext">Penulis & editor terdaftar</span>
            </div>
            <div class="stat-icon icon-users">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
        </div>
    </div>

    <!-- Secondary Dashboard Content Row -->
    <div class="dashboard-grid">
        <!-- Left: Popular Articles Table -->
        <div class="card-container">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    Top 5 Artikel Terpopuler
                </h3>
                <span class="card-subtitle">Berdasarkan jumlah views akumulatif</span>
            </div>

            <?php if(empty($data['top_articles'])): ?>
                <div class="empty-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span>Belum ada data artikel yang tersedia.</span>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Artikel</th>
                                <th>Status</th>
                                <th style="text-align: right;">Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['top_articles'] as $article): ?>
                                <tr>
                                    <td>
                                        <?php $article_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($article['created_at'])) . '/' . $article['id'] . '/' . $article['slug']; ?>
                                        <a href="<?= $article_url; ?>" target="_blank" class="article-title-link">
                                            <?= htmlspecialchars($article['title']); ?>
                                        </a>
                                        <div class="meta-text">
                                            Kategori: <strong><?= htmlspecialchars($article['category_name'] ?? 'Umum'); ?></strong> • 
                                            Penulis: <strong><?= htmlspecialchars($article['author_name'] ?? 'Anonim'); ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $article['status']; ?>">
                                            <?= $article['status']; ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <div class="views-badge">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                            <?= number_format($article['views'], 0, ',', '.'); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Charts Area -->
        <div class="charts-container">
            <!-- Chart Card 1: Views by Category -->
            <div class="card-container">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                        Trafik Per Kategori
                    </h3>
                    <span class="card-subtitle">Perbandingan views antar kategori</span>
                </div>
                
                <?php if(empty($data['views_by_category']) || array_sum(array_column($data['views_by_category'], 'total_views')) == 0): ?>
                    <div class="empty-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                        <span>Belum ada data kunjungan per kategori.</span>
                    </div>
                <?php else: ?>
                    <div class="chart-wrapper">
                        <canvas id="categoryChart"></canvas>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Chart Card 2: Views by Author -->
            <div class="card-container">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                        Kontribusi Penulis
                    </h3>
                    <span class="card-subtitle">Jumlah pembaca yang didapatkan per penulis</span>
                </div>
                
                <?php if(empty($data['views_by_author']) || array_sum(array_column($data['views_by_author'], 'total_views')) == 0): ?>
                    <div class="empty-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        <span>Belum ada data kontribusi penulis.</span>
                    </div>
                <?php else: ?>
                    <div class="chart-wrapper">
                        <canvas id="authorChart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Load Chart.js from CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // ------------------------------------
    // Chart 1: Views by Category (Donut Chart)
    // ------------------------------------
    <?php if(!empty($data['views_by_category']) && array_sum(array_column($data['views_by_category'], 'total_views')) > 0): ?>
    const categoryLabels = <?= json_encode(array_column($data['views_by_category'], 'category_name')); ?>;
    const categoryViews = <?= json_encode(array_map('intval', array_column($data['views_by_category'], 'total_views'))); ?>;
    
    const ctxCat = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCat, {
        type: 'doughnut',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryViews,
                backgroundColor: [
                    '#4f46e5', // indigo
                    '#7c3aed', // purple
                    '#10b981', // emerald
                    '#f59e0b', // amber
                    '#3b82f6', // blue
                    '#ec4899', // pink
                    '#64748b'  // slate
                ],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            weight: '600',
                            size: 12
                        },
                        boxWidth: 12,
                        padding: 15,
                        color: '#1e293b'
                    }
                },
                tooltip: {
                    titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700' },
                    bodyFont: { family: "'Plus Jakarta Sans', sans-serif" },
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed !== null) {
                                label += new Intl.NumberFormat('id-ID').format(context.parsed) + ' views';
                            }
                            return label;
                        }
                    }
                }
            },
            cutout: '65%'
        }
    });
    <?php endif; ?>

    // ------------------------------------
    // Chart 2: Views by Author (Horizontal Bar Chart)
    // ------------------------------------
    <?php if(!empty($data['views_by_author']) && array_sum(array_column($data['views_by_author'], 'total_views')) > 0): ?>
    const authorLabels = <?= json_encode(array_column($data['views_by_author'], 'author_name')); ?>;
    const authorViews = <?= json_encode(array_map('intval', array_column($data['views_by_author'], 'total_views'))); ?>;

    const ctxAut = document.getElementById('authorChart').getContext('2d');
    
    // Create gradient
    const gradient = ctxAut.createLinearGradient(0, 0, 300, 0);
    gradient.addColorStop(0, '#7c3aed'); // Purple
    gradient.addColorStop(1, '#4f46e5'); // Indigo

    new Chart(ctxAut, {
        type: 'bar',
        data: {
            labels: authorLabels,
            datasets: [{
                label: 'Views',
                data: authorViews,
                backgroundColor: gradient,
                borderRadius: 8,
                barThickness: 16,
                maxBarThickness: 24
            }]
        },
        options: {
            indexAxis: 'y', // Makes it horizontal
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // No legend needed for single dataset bar
                },
                tooltip: {
                    titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700' },
                    bodyFont: { family: "'Plus Jakarta Sans', sans-serif" },
                    callbacks: {
                        label: function(context) {
                            return new Intl.NumberFormat('id-ID').format(context.parsed.x) + ' views';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            weight: '500'
                        },
                        color: '#64748b'
                    }
                },
                y: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            weight: '600'
                        },
                        color: '#1e293b'
                    }
                }
            }
        }
    });
    <?php endif; ?>
});
</script>

</body>
</html>
