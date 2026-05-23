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
        .grid-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            align-items: start;
        }
        @media (min-width: 1200px) {
            .grid-container {
                grid-template-columns: 1.1fr 0.9fr;
            }
        }
        ul.list-group {
            list-style: none;
            padding: 0;
            margin: 0 0 24px 0;
        }
        ul.list-group li {
            background: #f8fafc;
            padding: 16px 20px;
            border: 1px solid var(--border-color);
            margin-bottom: 12px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }
        ul.list-group li:hover {
            background: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }
        .list-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .list-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
        }
        .list-sub {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .list-actions {
            display: flex;
            gap: 8px;
        }
        .hr-divider {
            margin: 32px 0;
            border: 0;
            border-top: 1px solid #f1f5f9;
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
        <h2>Edit Article</h2>
        <div style="display: flex; align-items: center; gap: 16px;">
            <a href="<?= BASEURL; ?>/articles" class="btn btn-danger" style="padding: 10px 20px; font-size: 13px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 19"></polyline></svg>
                Kembali
            </a>
            <div class="user-profile" style="box-shadow: none;">
                <div class="user-avatar">
                    <?= isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'A'; ?>
                </div>
                <div class="user-details">
                    <span class="user-name"><?= $_SESSION['user_name'] ?? 'Admin'; ?></span>
                    <span class="user-role"><?= isset($_SESSION['user_role']) ? ucfirst($_SESSION['user_role']) : 'Admin'; ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Message -->
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="alert">
            <?= $_SESSION['flash']; ?>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <!-- Section 1: Basic Information -->
    <div class="card" style="margin-bottom: 32px;">
        <h3>1. Metadata & Basic Information</h3>
        <form action="<?= BASEURL; ?>/articles/update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['article']['id']; ?>">
            
            <div class="form-group">
                <label for="title">Article Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($data['article']['title']); ?>" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach($data['categories'] as $cat): ?>
                            <option value="<?= $cat['id']; ?>" <?= ($cat['id'] == $data['article']['category_id']) ? 'selected' : ''; ?>><?= htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Publication Status</label>
                    <select id="status" name="status" required>
                        <option value="draft" <?= ($data['article']['status'] == 'draft') ? 'selected' : ''; ?>>Draft (Private)</option>
                        <option value="published" <?= ($data['article']['status'] == 'published') ? 'selected' : ''; ?>>Published (Live)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="featured_image">Featured Image</label>
                <?php if(!empty($data['article']['featured_image'])): ?>
                    <div style="margin-bottom: 16px; display: inline-block; position: relative;">
                        <img src="<?= BASEURL; ?>/<?= $data['article']['featured_image']; ?>" alt="Featured Image" style="max-width: 240px; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    </div>
                <?php endif; ?>
                <input type="file" id="featured_image" name="featured_image" accept="image/*" style="padding: 10px;">
                <p style="color: var(--text-muted); font-size: 11px; margin-top: 6px; font-weight: 500;">Biarkan kosong jika tidak ingin mengubah gambar sampul.</p>
            </div>

            <div class="form-group">
                <label for="excerpt">Excerpt / Summary</label>
                <textarea id="excerpt" name="excerpt" rows="3" required><?= htmlspecialchars($data['article']['excerpt']); ?></textarea>
            </div>

            <div style="text-align: right; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                <button type="submit" class="btn btn-success" style="padding: 12px 28px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline></svg>
                    Update Basic Info
                </button>
            </div>
        </form>
    </div>

    <!-- Section 2: Two Columns for Content Builder & Sources -->
    <div class="grid-container">
        
        <!-- Left Column: Section Builder -->
        <div class="card">
            <h3>2. Dynamic Section Builder</h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: -15px; margin-bottom: 24px;">Bangun artikel secara modular menggunakan section H2 + paragraf terpisah. Klik edit untuk merubah bagian langsung.</p>
            
            <ul class="list-group">
                <?php foreach($data['sections'] as $sec): ?>
                <li>
                    <div class="list-info">
                        <span class="list-title"><?= htmlspecialchars($sec['title']); ?></span>
                        <span class="list-sub">Urutan: <strong style="color:var(--accent-indigo);"><?= $sec['sort_order']; ?></strong></span>
                    </div>
                    <div class="list-actions">
                        <button type="button" class="btn" style="padding: 6px 12px; font-size:12px; font-weight: 700;" 
                                data-id="<?= $sec['id']; ?>" 
                                data-title="<?= htmlspecialchars($sec['title']); ?>" 
                                data-content="<?= htmlspecialchars($sec['content']); ?>" 
                                data-sort="<?= $sec['sort_order']; ?>" 
                                onclick="editSection(this)">
                            Edit
                        </button>
                        <a href="<?= BASEURL; ?>/articles/deleteSection/<?= $sec['id']; ?>/<?= $data['article']['id']; ?>" class="btn btn-danger" style="padding: 6px 12px; font-size:12px;" onclick="return confirm('Hapus bagian section ini permanen?');">
                            Hapus
                        </a>
                    </div>
                </li>
                <?php endforeach; ?>
                <?php if(empty($data['sections'])): ?>
                    <li style="justify-content: center; color: var(--text-muted); padding: 24px; font-style: italic;">
                        Belum ada bagian section. Silakan tambah section pertama!
                    </li>
                <?php endif; ?>
            </ul>

            <hr class="hr-divider">
            
            <h4 id="section-form-title" style="font-size: 16px; font-weight: 800; color: #0f172a; margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">Add New Section</h4>
            <form id="section-form" action="<?= BASEURL; ?>/articles/storeSection" method="POST">
                <input type="hidden" name="article_id" value="<?= $data['article']['id']; ?>">
                <input type="hidden" name="section_id" id="section_id" value="">
                
                <div class="form-group">
                    <label for="sec_title">Section Title (H2)</label>
                    <input type="text" name="title" id="sec_title" placeholder="E.g., Mengapa Investasi Penting Sejak Dini..." required>
                </div>
                
                <div class="form-group">
                    <label for="sec_content">Section Content (HTML Supported)</label>
                    <textarea name="content" id="sec_content" rows="8" placeholder="Tulis penjelasan mendalam disini. Tag HTML <p>, <a>, <strong> sangat didukung..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="sec_sort_order">Sort Order (Urutan Tampil)</label>
                    <input type="number" name="sort_order" id="sec_sort_order" value="0">
                </div>
                
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" id="sec_cancel_btn" class="btn btn-danger" style="display:none;" onclick="cancelEditSection()">
                        Batal Edit
                    </button>
                    <button type="submit" class="btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline></svg>
                        Simpan Section
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Credible Sources -->
        <div class="card">
            <h3>3. Credible Sources / Rujukan</h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: -15px; margin-bottom: 24px;">Tambahkan referensi atau sumber luar kredibel (Kompas, Reuters, Bloomberg) untuk memperkuat SEO dan reputasi artikel.</p>
            
            <ul class="list-group">
                <?php foreach($data['sources'] as $src): ?>
                <li>
                    <div class="list-info">
                        <span class="list-title"><?= htmlspecialchars($src['source_name']); ?></span>
                        <?php if($src['source_url']): ?> 
                            <span class="list-sub">
                                <a href="<?= $src['source_url']; ?>" target="_blank" style="color: var(--accent-indigo); font-weight: 600; text-decoration: none;">
                                    Tautan Sumber 🔗
                                </a>
                            </span> 
                        <?php endif; ?>
                    </div>
                    <div class="list-actions">
                        <a href="<?= BASEURL; ?>/articles/deleteSource/<?= $src['id']; ?>/<?= $data['article']['id']; ?>" class="btn btn-danger" style="padding: 6px 12px; font-size:12px;" onclick="return confirm('Hapus rujukan sumber ini?');">
                            Hapus
                        </a>
                    </div>
                </li>
                <?php endforeach; ?>
                <?php if(empty($data['sources'])): ?>
                    <li style="justify-content: center; color: var(--text-muted); padding: 24px; font-style: italic;">
                        Belum ada rujukan sumber kredibel yang ditambahkan.
                    </li>
                <?php endif; ?>
            </ul>

            <hr class="hr-divider">
            
            <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">Add New Source</h4>
            <form action="<?= BASEURL; ?>/articles/storeSource" method="POST">
                <input type="hidden" name="article_id" value="<?= $data['article']['id']; ?>">
                
                <div class="form-group">
                    <label>Source Name (E.g., Bloomberg, Reuters)</label>
                    <input type="text" name="source_name" placeholder="E.g., CNBC Indonesia" required>
                </div>
                
                <div class="form-group">
                    <label>Source URL (Optional)</label>
                    <input type="url" name="source_url" placeholder="E.g., https://cnbcindonesia.com/market/..." >
                </div>
                
                <div class="form-group">
                    <label>Sort Order (Urutan)</label>
                    <input type="number" name="sort_order" value="0">
                </div>
                
                <div style="text-align: right;">
                    <button type="submit" class="btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Add Source Link
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
function editSection(btn) {
    document.getElementById('section-form-title').innerText = 'Edit Existing Section';
    document.getElementById('section-form').action = '<?= BASEURL; ?>/articles/updateSection';
    document.getElementById('section_id').value = btn.getAttribute('data-id');
    document.getElementById('sec_title').value = btn.getAttribute('data-title');
    document.getElementById('sec_content').value = btn.getAttribute('data-content');
    document.getElementById('sec_sort_order').value = btn.getAttribute('data-sort');
    document.getElementById('sec_cancel_btn').style.display = 'inline-block';
    // Scroll to form smoothly
    document.getElementById('section-form-title').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function cancelEditSection() {
    document.getElementById('section-form-title').innerText = 'Add New Section';
    document.getElementById('section-form').action = '<?= BASEURL; ?>/articles/storeSection';
    document.getElementById('section_id').value = '';
    document.getElementById('sec_title').value = '';
    document.getElementById('sec_content').value = '';
    document.getElementById('sec_sort_order').value = '0';
    document.getElementById('sec_cancel_btn').style.display = 'none';
}
</script>

</body>
</html>
