<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= htmlspecialchars($data['title']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Literata:opsz,wght@7..72,400;7..72,500;7..72,600;7..72,700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet"/>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --reader-bg: #1a1a2e;
            --reader-surface: #16213e;
            --reader-page: #faf8f0;
            --reader-text: #2d2d2d;
            --reader-accent: #4361ee;
            --reader-accent-glow: rgba(67, 97, 238, 0.3);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--reader-bg);
            color: #e0e0e0;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }

        /* Top Bar */
        .reader-topbar {
            background: var(--reader-surface);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            z-index: 20;
        }
        .reader-topbar .book-title {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            max-width: 500px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .reader-topbar .book-author {
            font-size: 11px;
            color: #8892b0;
            margin-top: 1px;
        }
        .topbar-btn {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            color: #ccd6f6;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .topbar-btn:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
        .topbar-btn .material-symbols-outlined { font-size: 18px; }

        /* Main Reader Area */
        .reader-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 100%;
        }

        embed {
            width: 100%;
            height: 100%;
            border: none;
        }

        .no-pdf {
            color: #fff;
            text-align: center;
            padding: 40px;
        }
    </style>
</head>
<body>

<!-- Top Bar -->
<div class="reader-topbar">
    <a href="<?= BASEURL ?>/buku/detail/<?= $data['buku']['id'] ?>" class="topbar-btn">
        <span class="material-symbols-outlined">arrow_back</span>
        Kembali ke Detail
    </a>
    
    <div style="text-align: center;">
        <div class="book-title"><?= htmlspecialchars($data['buku']['judul']) ?></div>
        <div class="book-author"><?= htmlspecialchars($data['buku']['penulis']) ?></div>
    </div>
    
    <div style="width: 100px;"></div> <!-- placeholder for flex balance -->
</div>

<!-- Main Reader Area -->
<div class="reader-main">
    <?php if (!empty($data['buku']['file_pdf'])): ?>
        <?php 
            $pdfUrl = $data['buku']['file_pdf'];
            if (strpos($pdfUrl, 'http') === false) {
                $pdfUrl = BASEURL . '/public/uploads/pdf/' . ltrim($pdfUrl, '/');
            }
        ?>
        <embed src="<?= $pdfUrl ?>#toolbar=0&navpanes=0&scrollbar=0" type="application/pdf" width="100%" height="100%" />
    <?php else: ?>
        <div class="no-pdf">
            <span class="material-symbols-outlined" style="font-size: 64px; color: #666; margin-bottom: 20px;">description</span>
            <h2>File PDF tidak tersedia</h2>
            <p style="color: #999; margin-top: 10px;">Buku ini belum memiliki file PDF yang diunggah.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
