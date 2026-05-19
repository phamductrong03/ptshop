<?php include 'header.php'; ?>
<?php include 'config/database.php'; ?>

<?php
$cat = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 9;
$offset = ($page - 1) * $per_page;

$where = $cat ? "WHERE category='$cat'" : "";
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM posts $where"))['c'];
$total_pages = ceil($total / $per_page);

$posts = mysqli_query($conn, "SELECT * FROM posts $where ORDER BY created_at DESC LIMIT $per_page OFFSET $offset");

$categories = ['Tin tức, thị trường', 'Thông tin công nghệ', 'Đánh giá, so sánh', 'Mẹo công nghệ', 'Sự kiện'];
?>

<style>
.news-page { max-width:1200px; margin:32px auto; padding:0 24px 80px; }
.news-header { margin-bottom:32px; padding-bottom:20px; border-bottom:2px solid #f0f0f0; }
.news-header h1 { font-size:1.6rem; font-weight:900; color:#111; margin-bottom:4px; }
.news-header p  { font-size:.9rem; color:#888; }

.news-layout { display:grid; grid-template-columns:1fr 280px; gap:32px; align-items:start; }
@media(max-width:900px){ .news-layout{grid-template-columns:1fr;} }

/* Grid bài viết */
.news-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
@media(max-width:900px){ .news-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:540px){ .news-grid{grid-template-columns:1fr;} }

/* Card bài viết */
.news-card { background:white; border-radius:12px; overflow:hidden; border:1.5px solid #f0f0f0; transition:all .25s; text-decoration:none; display:block; }
.news-card:hover { box-shadow:0 8px 28px rgba(0,0,0,.1); transform:translateY(-4px); border-color:var(--red,#e8192c); }
.news-card-img { width:100%; aspect-ratio:16/9; overflow:hidden; background:#f5f5f5; }
.news-card-img img { width:100%; height:100%; object-fit:cover; transition:transform .35s; }
.news-card:hover .news-card-img img { transform:scale(1.06); }
.news-card-no-img { width:100%; aspect-ratio:16/9; background:linear-gradient(135deg,#f0f0f0,#e8e8e8); display:flex; align-items:center; justify-content:center; font-size:2.5rem; color:#ccc; }
.news-card-body { padding:16px; }
.news-card-cat { font-size:.72rem; font-weight:700; color:var(--red,#e8192c); text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px; }
.news-card-title { font-size:.92rem; font-weight:700; color:#111; line-height:1.5; margin-bottom:8px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.news-card-summary { font-size:.8rem; color:#888; line-height:1.6; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; margin-bottom:10px; }
.news-card-date { font-size:.75rem; color:#aaa; }

/* Sidebar */
.news-sidebar {}
.sidebar-box { background:white; border-radius:12px; border:1.5px solid #f0f0f0; padding:20px; margin-bottom:20px; }
.sidebar-box h3 { font-size:.88rem; font-weight:800; color:#111; text-transform:uppercase; letter-spacing:.5px; margin-bottom:16px; padding-bottom:10px; border-bottom:2px solid #f0f0f0; }
.cat-list { list-style:none; padding:0; margin:0; }
.cat-list li { border-bottom:1px solid #f8f8f8; }
.cat-list li:last-child { border:none; }
.cat-list a { display:flex; justify-content:space-between; align-items:center; padding:10px 0; font-size:.86rem; color:#444; text-decoration:none; transition:color .2s; font-weight:500; }
.cat-list a:hover, .cat-list a.active { color:var(--red,#e8192c); font-weight:700; }
.cat-list span { background:#f5f5f5; color:#888; font-size:.72rem; padding:2px 8px; border-radius:20px; }

/* Hot news sidebar */
.hot-item { display:flex; gap:12px; padding:10px 0; border-bottom:1px solid #f8f8f8; text-decoration:none; }
.hot-item:last-child { border:none; }
.hot-img { width:72px; height:54px; border-radius:6px; overflow:hidden; flex-shrink:0; background:#f5f5f5; }
.hot-img img { width:100%; height:100%; object-fit:cover; }
.hot-title { font-size:.8rem; font-weight:600; color:#333; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.hot-date  { font-size:.72rem; color:#aaa; margin-top:4px; }

/* Pagination */
.pagination { display:flex; justify-content:center; gap:6px; margin-top:32px; }
.pg-btn { width:36px; height:36px; border-radius:8px; border:1.5px solid #e0e0e0; background:white; font-size:.88rem; font-weight:600; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#555; text-decoration:none; transition:all .2s; }
.pg-btn:hover, .pg-btn.active { background:var(--red,#e8192c); color:white; border-color:var(--red,#e8192c); }

.no-posts { text-align:center; padding:60px 20px; color:#888; grid-column:1/-1; }
.no-posts p:first-child { font-size:3rem; margin-bottom:12px; }
</style>

<div class="container">
  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>›</span>
    <span>Tin tức công nghệ</span>
    <?php if($cat): ?><span>›</span><span><?php echo htmlspecialchars($cat); ?></span><?php endif; ?>
  </div>
</div>

<div class="news-page">
  <div class="news-header">
    <h1>📰 Tin tức công nghệ</h1>
    <p>Cập nhật những thông tin mới nhất về công nghệ, đánh giá sản phẩm và mẹo sử dụng</p>
  </div>

  <div class="news-layout">
    <!-- Bài viết -->
    <div>
      <div class="news-grid">
        <?php if(mysqli_num_rows($posts) > 0): ?>
          <?php while($post = mysqli_fetch_assoc($posts)): ?>
          <a href="tin-tuc-detail.php?slug=<?php echo urlencode($post['slug']); ?>" class="news-card">
            <div class="news-card-img">
              <?php if(!empty($post['thumbnail'])): ?>
              <img src="<?php echo htmlspecialchars($post['thumbnail']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
              <?php else: ?>
              <div class="news-card-no-img">📰</div>
              <?php endif; ?>
            </div>
            <div class="news-card-body">
              <div class="news-card-cat"><?php echo htmlspecialchars($post['category']); ?></div>
              <div class="news-card-title"><?php echo htmlspecialchars($post['title']); ?></div>
              <div class="news-card-summary"><?php echo htmlspecialchars($post['summary']); ?></div>
              <div class="news-card-date"><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></div>
            </div>
          </a>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="no-posts">
            <p>📰</p>
            <p style="font-weight:600">Chưa có bài viết nào</p>
            <p style="font-size:.85rem;margin-top:8px">Bài viết sẽ sớm được cập nhật!</p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <?php if($total_pages > 1): ?>
      <div class="pagination">
        <?php if($page > 1): ?>
        <a href="?<?php echo $cat?"cat=".urlencode($cat)."&":""; ?>page=<?php echo $page-1; ?>" class="pg-btn">‹</a>
        <?php endif; ?>
        <?php for($i=1; $i<=$total_pages; $i++): ?>
        <a href="?<?php echo $cat?"cat=".urlencode($cat)."&":""; ?>page=<?php echo $i; ?>"
           class="pg-btn <?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if($page < $total_pages): ?>
        <a href="?<?php echo $cat?"cat=".urlencode($cat)."&":""; ?>page=<?php echo $page+1; ?>" class="pg-btn">›</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="news-sidebar">
      <!-- Danh mục -->
      <div class="sidebar-box">
        <h3>Danh mục</h3>
        <ul class="cat-list">
          <li>
            <a href="tin-tuc.php" class="<?php echo !$cat?'active':''; ?>">
              Tất cả <span><?php echo mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM posts"))['c']; ?></span>
            </a>
          </li>
          <?php foreach($categories as $c): ?>
          <?php $cnt = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM posts WHERE category='".mysqli_real_escape_string($conn,$c)."'"))['c']; ?>
          <li>
            <a href="tin-tuc.php?cat=<?php echo urlencode($c); ?>" class="<?php echo $cat===$c?'active':''; ?>">
              <?php echo htmlspecialchars($c); ?> <span><?php echo $cnt; ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Tin nổi bật -->
      <?php $hot = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT 5"); ?>
      <?php if(mysqli_num_rows($hot) > 0): ?>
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
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>