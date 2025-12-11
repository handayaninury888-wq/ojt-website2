<?php
session_start();
include 'config.php';

// Ambil ID artikel dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    die("ID artikel tidak valid.");
}

// Ambil data artikel dari database
$sql = "SELECT * FROM posts WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Artikel tidak ditemukan.");
}

$post = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - Bhakti Mandiri Wisata Indonesia</title>
    <style>
        :root {
            --primary: #28a745;
            --secondary: #007bff;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --white: #fff;
            --border: #dee2e6;
            --shadow: rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fafafa;
            color: var(--dark);
            line-height: 1.7;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .article-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .article-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .article-meta {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .article-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .featured-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 16px var(--shadow);
            margin-bottom: 25px;
            transition: transform 0.3s ease;
        }

        .featured-image:hover {
            transform: scale(1.01);
        }

        .article-content {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .article-content p {
            margin-bottom: 1.2em;
        }

        .article-content h2,
        .article-content h3 {
            margin: 1.5em 0 0.5em;
            color: var(--secondary);
            font-weight: 600;
        }

        .article-content h2 {
            font-size: 1.8rem;
        }

        .article-content h3 {
            font-size: 1.5rem;
        }

        .article-content ul,
        .article-content ol {
            margin: 1em 0 1em 2em;
            padding-left: 1em;
        }

        .article-content li {
            margin-bottom: 0.5em;
        }

        .read-more {
            display: block;
            margin-top: 30px;
            padding: 12px 24px;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .read-more:hover {
            background-color: #218838;
        }

        .related-posts {
            margin-top: 50px;
            padding: 30px;
            background-color: var(--light);
            border-radius: 12px;
            box-shadow: 0 2px 10px var(--shadow);
        }

        .related-posts h3 {
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 20px;
            text-align: center;
        }

        .related-post-item {
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px var(--shadow);
        }

        .related-post-item a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .related-post-item a:hover {
            text-decoration: underline;
        }

        .related-post-item .date {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            .article-title {
                font-size: 2rem;
            }
            .featured-image {
                max-height: 250px;
            }
            .article-meta {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>

    <!-- Header Artikel -->
    <div class="article-header">
        <h1 class="article-title"><?= htmlspecialchars($post['title']) ?></h1>
        <div class="article-meta">
            <span><i class="far fa-calendar"></i> Dipublikasikan: <?= date('d M Y H:i', strtotime($post['created_at'])) ?></span>
            <!-- Jika ingin tambahkan penulis, tambahkan kolom author di database -->
            <!-- <span><i class="far fa-user"></i> Oleh: Admin</span> -->
        </div>
    </div>

    <!-- Gambar Utama (Featured Image) -->
    <?php if (!empty($post['image'])): ?>
        <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="featured-image">
    <?php else: ?>
        <!-- Placeholder jika tidak ada gambar -->
        <div style="width: 100%; height: 300px; background: linear-gradient(45deg, #66ff99, #007bff); display: flex; align-items: center; justify-content: center; border-radius: 12px; color: white; font-size: 1.5rem; font-weight: bold;">
            📷 Gambar Utama Tidak Tersedia
        </div>
    <?php endif; ?>

    <!-- Konten Artikel -->
    <div class="article-content">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>

    <!-- Baca Juga / Artikel Terkait -->
    <div class="related-posts">
        <h3>📚 Baca Juga</h3>
        <?php
        // Ambil 3 artikel terbaru selain artikel ini
        $related_sql = "SELECT id, title, created_at FROM posts WHERE id != $id ORDER BY created_at DESC LIMIT 3";
        $related_result = mysqli_query($conn, $related_sql);

        if ($related_result && mysqli_num_rows($related_result) > 0):
            while ($related = mysqli_fetch_assoc($related_result)):
        ?>
            <div class="related-post-item">
                <a href="post_detail.php?id=<?= $related['id'] ?>">
                    <?= htmlspecialchars($related['title']) ?>
                </a>
                <div class="date">📅 <?= date('d M Y', strtotime($related['created_at'])) ?></div>
            </div>
        <?php
            endwhile;
        else:
        ?>
            <p>Tidak ada artikel terkait.</p>
        <?php endif; ?>
    </div>

    <!-- Tombol Kembali ke Beranda -->
    <a href="index.php" class="read-more">← Kembali ke Beranda</a>

</body>
</html>