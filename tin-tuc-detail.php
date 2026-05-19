<?php include 'header.php'; ?>
<?php include 'config/database.php'; ?>
<?php
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';
$post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE slug='$slug' LIMIT 1"));
if(!$post) { header("Location: tin-tuc.php"); exit; }
$related = mysqli_query($conn, "SELECT * FROM posts WHERE category='{$post['category']}' AND id!={$post['id']} ORDER BY created_at DESC LIMIT 3");
?>
<style>
.detail-page{max-width:1100px;margin:32px auto;padding:0 24px 80px}
.detail-layout{display:grid;grid-template-columns:1fr 280px;gap:32px;align-items:start}
@media(max-width:900px){.detail-layout{grid-template-columns:1fr}}
.post-box{background:white;border-radius:16px;padding:36px;border:1.5px solid #f0f0f0;box-shadow:0 2px 12px rgba(0,0,0,.05)}
@media(max-width:540px){.post-box{padding:20px}}
.post-cat{font-size:.75rem;font-weight:700;color:var(--red,#e8192c);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px}
.post-title{font-size:1.7rem;font-weight:900;color:#111;line-height:1.35;margin-bottom:14px}
@media(max-width:540px){.post-title{font-size:1.3rem}}
.post-meta{display:flex;align-items:center;gap:16px;font-size:.8rem;color:#aaa;margin-bottom:24px;padding-bottom:18px;border-bottom:2px solid #f5f5f5}
.post-thumbnail{width:100%;border-radius:12px;overflow:hidden;margin-bottom:28px;aspect-ratio:16/9;background:#f5f5f5}
.post-thumbnail img{width:100%;height:100%;object-fit:cover}
.post-content{font-size:.95rem;color:#333;line-height:1.9}
.post-content h2{font-size:1.2rem;font-weight:800;color:#111;margin:28px 0 12px;padding-left:12px;border-left:4px solid var(--red,#e8192c)}
.post-content h3{font-size:1rem;font-weight:700;color:#222;margin:20px 0 8px}
.post-content p{margin-bottom:14px}
.post-content img{max-width:100%;border-radius:8px;margin:12px 0}
.post-content ul,.post-content ol{padding-left:22px;margin-bottom:14px}
.post-content li{margin-bottom:6px}
.post-content strong{color:#111}
/* Sidebar */
.sidebar-box{background:white;border-radius:12px;border:1.5px solid #f0f0f0;padding:20px;margin-bottom:20px}
.sidebar-box h3{font-size:.88rem;font-weight:800;color:#111;text-transform:uppercase;letter-spacing:.5px;margin-bottom:16px;padding-bottom:10px;border-bottom:2px solid #f0f0f0}
.hot-item{display:flex;gap:12px;padding:10px 0;border-bottom:1px solid #f8f8f8;text-decoration:none}
.hot-item:last-child{border:none}
.hot-img{width:72px;height:54px;border-radius:6px;overflow:hidden;flex-shrink:0;background:#f5f5f5}
.hot-img img{width:100%;height:100%;object-fit:cover}
.hot-title{font-size:.8rem;font-weight:600;color:#333;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.hot-date{font-size:.72rem;color:#aaa;margin-top:4px}
/* Related */
.related-posts{margin-top:40px}
.related-posts h3{font-size:1rem;font-weight:800;color:#111;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid #f0f0f0}
.related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:640px){.related-grid{grid-template-columns:1fr}}
.news-card{background:white;border-radius:12px;overflow:hidden;border:1.5px solid #f0f0f0;transition:all .25s;text-decoration:none;display:block}
.news-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.1);transform:translateY(-4px);border-color:var(--red,#e8192c)}
.news-card-img{width:100%;aspect-ratio:16/9;overflow:hidden;background:#f5f5f5}
.news-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .35s}
.news-card:hover .news-card-img img{transform:scale(1.06)}
.news-card-body{padding:14px}
.news-card-cat{font-size:.72rem;font-weight:700;color:var(--red,#e8192c);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}
.news-card-title{font-size:.88rem;font-weight:700;color:#111;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.news-card-date{font-size:.75rem;color:#aaa;margin-top:6px}
</style>

<div class="container">
  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>›</span>
    <a href="tin-tuc.php">Tin tức</a><span>›</span>
    <span><?php echo htmlspecialchars($post['title']); ?></span>
  </div>
</div>

<div class="detail-page">
  <div class="detail-layout">
    <div>
      <div class="post-box">
        <div class="post-cat"><?php echo htmlspecialchars($post['category']); ?></div>
        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta">
          <span>📅 <?php echo date('d/m/Y', strtotime($post['created_at'])); ?></span>
          <span>✍️ PDTSHOP</span>
        </div>
        <?php if(!empty($post['thumbnail'])): ?>
        <div class="post-thumbnail">
          <img src="<?php echo htmlspecialchars($post['thumbnail']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
        </div>
        <?php endif; ?>
        <div class="post-content">
          <?php echo $post['content']; ?>
        </div>
      </div>

      <!-- Bài liên quan -->
      <?php if(mysqli_num_rows($related) > 0): ?>
      <div class="related-posts">
        <h3>Bài viết liên quan</h3>
        <div class="related-grid">
          <?php while($r = mysqli_fetch_assoc($related)): ?>
          <a href="tin-tuc-detail.php?slug=<?php echo urlencode($r['slug']); ?>" class="news-card">
            <div class="news-card-img">
              <?php if(!empty($r['thumbnail'])): ?>
              <img src="<?php echo htmlspecialchars($r['thumbnail']); ?>" alt="">
              <?php else: ?>
              <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#ccc">📰</div>
              <?php endif; ?>
            </div>
            <div class="news-card-body">
              <div class="news-card-cat"><?php echo htmlspecialchars($r['category']); ?></div>
              <div class="news-card-title"><?php echo htmlspecialchars($r['title']); ?></div>
              <div class="news-card-date"><?php echo date('d/m/Y', strtotime($r['created_at'])); ?></div>
            </div>
          </a>
          <?php endwhile; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div>
      <?php $hot = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT 6"); ?>
      <div class="sidebar-box">
        <h3>🔥 Tin nổi bật</h3>
        <?php while($h = mysqli_fetch_assoc($hot)): ?>
        <a href="tin-tuc-detail.php?slug=<?php echo urlencode($h['slug']); ?>" class="hot-item">
          <div class="hot-img">
            <?php if(!empty($h['thumbnail'])): ?>
            <img src="<?php echo htmlspecialchars($h['thumbnail']); ?>" alt="">
            <?php else: ?>
            <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:1.2rem">📰</div>
            <?php endif; ?>
          </div>
          <div>
            <div class="hot-title"><?php echo htmlspecialchars($h['title']); ?></div>
            <div class="hot-date"><?php echo date('d/m/Y', strtotime($h['created_at'])); ?></div>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
      <div class="sidebar-box">
        <h3>Danh mục</h3>
        <ul style="list-style:none;padding:0;margin:0">
          <?php
          $cats = ['Tin tức, thị trường','Thông tin công nghệ','Đánh giá, so sánh','Mẹo công nghệ','Sự kiện'];
          foreach($cats as $c):
            $cnt = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM posts WHERE category='".mysqli_real_escape_string($conn,$c)."'"))['c'];
          ?>
          <li style="border-bottom:1px solid #f8f8f8">
            <a href="tin-tuc.php?cat=<?php echo urlencode($c); ?>" style="display:flex;justify-content:space-between;padding:9px 0;font-size:.86rem;color:#444;text-decoration:none;font-weight:500">
              <?php echo htmlspecialchars($c); ?>
              <span style="background:#f5f5f5;color:#888;font-size:.72rem;padding:2px 8px;border-radius:20px"><?php echo $cnt; ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>