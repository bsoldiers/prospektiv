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
        @media (min-width: 1024px) {
            .grid-container {
                grid-template-columns: 1fr 1.5fr;
            }
        }
        pre {
            background: #0f172a;
            color: #38bdf8;
            padding: 16px;
            border-radius: 12px;
            overflow-x: auto;
            font-size: 12px;
            font-family: 'Courier New', Courier, monospace;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
            margin: 16px 0;
            border: 1px solid #1e293b;
        }
        textarea {
            width: 100%;
            font-family: 'Courier New', Courier, monospace;
            padding: 16px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background-color: #f8fafc;
            color: var(--text-main);
            box-sizing: border-box;
            font-size: 13px;
            line-height: 1.5;
            transition: all 0.2s ease;
        }
        textarea:focus {
            outline: none;
            border-color: var(--accent-indigo);
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .status-box {
            padding: 18px 24px;
            margin-top: 24px;
            border-radius: 12px;
            display: none;
            font-size: 14px;
            line-height: 1.6;
        }
        .status-box.active {
            display: block;
        }
        .status-box.info {
            background: #eff6ff;
            border-left: 5px solid var(--accent-indigo);
            color: #1e3a8a;
        }
        .status-box.error {
            background: #fef2f2;
            border-left: 5px solid var(--accent-danger);
            color: #991b1b;
        }
        .status-box h4 {
            margin-top: 0;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 12px;
        }
        .status-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .status-box li {
            margin-bottom: 6px;
        }
        .progress-container {
            width: 100%;
            background-color: #f1f5f9;
            border-radius: 30px;
            margin-top: 24px;
            display: none;
            overflow: hidden;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
            padding: 4px;
        }
        .progress-bar {
            width: 0%;
            height: 24px;
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-purple));
            border-radius: 30px;
            transition: width 0.4s ease;
            text-align: center;
            color: white;
            font-size: 12px;
            font-weight: 800;
            line-height: 24px;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
        }
        .guide-list {
            margin: 0;
            padding-left: 20px;
        }
        .guide-list li {
            margin-bottom: 10px;
            font-size: 14px;
            color: #475569;
            font-weight: 500;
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
        <h2>Quick JSON Import</h2>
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

    <div class="grid-container">
        <!-- Instructions Panel -->
        <div class="card">
            <h3>Panduan Import</h3>
            <p style="color: var(--text-muted); font-size: 14px; line-height: 1.5; margin-bottom: 24px;">Tempel kode struktur JSON artikel di panel kanan untuk mengimpor secara masal. Sangat cocok dan dirancang ramah untuk alur kerja generator AI.</p>
            
            <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Ketentuan Media & Gambar:</h4>
            <ul class="guide-list" style="margin-bottom: 24px;">
                <li>Server mengunduh dan menyimpan lokal gambar otomatis dari <code>featured_image_url</code>.</li>
                <li>Format wajib: JPG, JPEG, PNG, WEBP.</li>
                <li>Batas maksimal ukuran: <strong>1 MB</strong>.</li>
            </ul>

            <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Contoh Format JSON Valid:</h4>
            <pre>{
  "title": "Judul Artikel",
  "category_id": 1,
  "excerpt": "Ringkasan pendek...",
  "featured_image_url": "https://img.com/a.jpg",
  "status": "published",
  "sections": [
    {
      "title": "Sub Judul",
      "content": "Isi html...",
      "sort_order": 1
    }
  ],
  "sources": [
    {
      "name": "Reuters",
      "url": "https://reuters.com",
      "sort_order": 1
    }
  ]
}</pre>
        </div>

        <!-- Editor Panel -->
        <div class="card">
            <h3>Input JSON String</h3>
            <textarea id="json_input" rows="18" placeholder="Tempel kode JSON Anda di sini..."></textarea>
            
            <div style="margin-top: 20px;">
                <button type="button" class="btn" onclick="validateJson()" style="width: 100%; justify-content: center; padding: 14px 20px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    Cek Validasi Struktur (Pre-Flight AJAX)
                </button>
            </div>

            <!-- Status Box -->
            <div id="status_box" class="status-box"></div>

            <!-- Action Form -->
            <form id="import_form" action="<?= BASEURL; ?>/articles/processImport" method="POST" style="display:none; margin-top:24px; border-top:1px solid #f1f5f9; padding-top:24px;" onsubmit="startProgress()">
                <input type="hidden" name="json_data" id="json_data">
                <p style="font-size: 14px; font-weight: 500; color: #475569; margin-bottom: 16px;"><strong>Langkah 2:</strong> Jika semua validasi lolos atau Anda mentoleransi peringatan (warning), klik tombol di bawah untuk menyuntikkan data.</p>
                
                <div id="action-buttons" style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-success" style="flex: 2; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                        LANJUTKAN IMPORT SEKARANG
                    </button>
                    <button type="button" class="btn btn-danger" onclick="cancelImport()" style="flex: 1; justify-content: center;">
                        BATALKAN
                    </button>
                </div>
                
                <div id="progress_container" class="progress-container">
                    <div id="progress_bar" class="progress-bar">0%</div>
                    <p style="text-align:center; font-size:12px; color:var(--text-muted); margin-top:10px; font-weight: 600;">Mengunduh media & memproses transaksi database...</p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateJson() {
    const jsonText = document.getElementById('json_input').value;
    const statusBox = document.getElementById('status_box');
    const form = document.getElementById('import_form');
    const hiddenInput = document.getElementById('json_data');
    
    statusBox.className = 'status-box active info';
    statusBox.innerHTML = 'Memvalidasi payload JSON... Mohon tunggu.';
    form.style.display = 'none';

    // Check basic JSON syntax first
    let parsedData = null;
    try {
        parsedData = JSON.parse(jsonText);
    } catch (e) {
        statusBox.className = 'status-box active error';
        statusBox.innerHTML = '<h4>❌ Syntax Error:</h4>JSON string tidak valid. Silakan periksa kembali tanda koma, tanda petik, atau kurung kurawal.<br><br><code>' + e.message + '</code>';
        return;
    }

    // Ping server via AJAX to validate further
    fetch('<?= BASEURL; ?>/articles/validateImport', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: jsonText
    })
    .then(response => response.json())
    .then(data => {
        let html = '<h4>Laporan Validasi Pra-Terbang (Pre-Flight):</h4><ul>';
        let hasFatalError = false;

        data.report.forEach(item => {
            if(item.status === 'error') {
                html += `<li style="color:#ef4444; font-weight:700;">❌ ${item.message}</li>`;
                if(item.fatal) hasFatalError = true;
            } else if(item.status === 'warning') {
                html += `<li style="color:#f59e0b; font-weight:600;">⚠️ ${item.message}</li>`;
            } else {
                html += `<li style="color:#10b981; font-weight:600;">✅ ${item.message}</li>`;
            }
        });
        html += '</ul>';
        
        statusBox.innerHTML = html;
        statusBox.className = hasFatalError ? 'status-box active error' : 'status-box active info';

        if(!hasFatalError) {
            hiddenInput.value = jsonText;
            form.style.display = 'block';
        }
    })
    .catch(error => {
        statusBox.className = 'status-box active error';
        statusBox.innerHTML = '<h4>❌ Error Server:</h4>Gagal melakukan validasi. Periksa koneksi lokal PHP atau format data Anda.';
    });
}

function cancelImport() {
    document.getElementById('import_form').style.display = 'none';
    document.getElementById('status_box').className = 'status-box';
    document.getElementById('json_input').value = '';
}

function startProgress() {
    document.getElementById('action-buttons').style.display = 'none';
    document.getElementById('progress_container').style.display = 'block';
    
    let elem = document.getElementById("progress_bar");   
    let width = 0;
    let id = setInterval(frame, 50);
    
    function frame() {
        if (width >= 95) { 
            clearInterval(id);
        } else {
            width++; 
            elem.style.width = width + '%'; 
            elem.innerHTML = width + '%';
        }
    }
    return true; 
}
</script>

</body>
</html>
