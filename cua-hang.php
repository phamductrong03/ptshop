<?php include 'header.php'; ?>
<style>
.store-page { max-width: 1100px; margin: 36px auto; padding: 0 24px 80px; }
.store-title { text-align:center; font-size:1.5rem; font-weight:800; color:#111; margin-bottom:32px; }

.store-wrap {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 24px;
    align-items: start;
}
@media(max-width:768px){ .store-wrap{grid-template-columns:1fr;} }

/* Panel trái */
.store-panel {
    background: white;
    border-radius: 14px;
    padding: 28px;
    border: 1.5px solid #efefef;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}
.store-panel h3 {
    font-size: 1.1rem; font-weight: 800; color: #111;
    margin-bottom: 20px;
}
.store-list { display: flex; flex-direction: column; gap: 10px; }
.store-item {
    border: 2px solid #e8e8e8;
    border-radius: 10px;
    padding: 14px 16px;
    cursor: pointer;
    transition: all .2s;
    background: white;
}
.store-item:hover { border-color: var(--red,#e8192c); background: #fff5f5; }
.store-item.active { border-color: var(--red,#e8192c); background: #fff5f5; }
.store-item-name {
    font-weight: 700; font-size: .92rem; color: #111;
    margin-bottom: 6px;
    display: flex; align-items: center; gap: 8px;
}
.store-item-name::before {
    content: '';
    width: 10px; height: 10px;
    border-radius: 50%;
    background: #ddd;
    flex-shrink: 0;
    transition: background .2s;
}
.store-item.active .store-item-name::before { background: var(--red,#e8192c); }
.store-item-addr { font-size: .82rem; color: #666; line-height: 1.5; }
.store-item-info { margin-top: 8px; display: flex; flex-direction: column; gap: 4px; }
.store-item-info span { font-size: .8rem; color: #888; display: flex; align-items: center; gap: 6px; }
.store-item-info svg { flex-shrink: 0; color: var(--red,#e8192c); }

/* Chi tiết cửa hàng */
.store-detail {
    background: white;
    border-radius: 14px;
    border: 1.5px solid #efefef;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}
.store-map {
    width: 100%; height: 380px; border: none; display: block;
}
@media(max-width:768px){ .store-map{height:260px;} }

.store-detail-info {
    padding: 22px 24px;
}
.store-detail-name {
    font-size: 1.1rem; font-weight: 800; color: #111; margin-bottom: 16px;
    display: flex; align-items: center; gap: 8px;
}
.store-detail-name span {
    background: var(--red,#e8192c); color: white;
    font-size: .68rem; font-weight: 700;
    padding: 3px 8px; border-radius: 4px; letter-spacing: .5px;
}
.store-detail-rows { display: flex; flex-direction: column; gap: 12px; }
.store-detail-row {
    display: flex; align-items: flex-start; gap: 12px;
    font-size: .88rem; color: #444; line-height: 1.6;
}
.store-detail-row svg { flex-shrink: 0; margin-top: 2px; color: var(--red,#e8192c); }
.store-detail-row a { color: var(--red,#e8192c); font-weight: 600; text-decoration: none; }
.store-detail-row a:hover { text-decoration: underline; }

.btn-direction {
    display: inline-flex; align-items: center; gap: 8px;
    margin-top: 18px;
    background: var(--red,#e8192c); color: white;
    padding: 10px 22px; border-radius: 8px;
    font-size: .88rem; font-weight: 700;
    text-decoration: none; transition: all .2s;
}
.btn-direction:hover { background: #c0121f; transform: translateY(-1px); }
</style>

<div class="container">
  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>›</span>
    <span>Hệ thống cửa hàng</span>
  </div>
</div>

<div class="store-page">
  <h2 class="store-title">Hệ thống cửa hàng</h2>

  <div class="store-wrap">

    <!-- Panel danh sách -->
    <div class="store-panel">
      <h3>📍 Cửa hàng tại Hà Nội</h3>
      <div class="store-list">

        <div class="store-item active" onclick="selectStore(0)">
          <div class="store-item-name">PDTSHOP - Địa Chỉ Nhà </div>
          <div class="store-item-addr">Số 15 Ngách 13/12 Lương Khánh Thiện, Tương Mai, Hoàng Mai, Hà Nội</div>
          <div class="store-item-info">
            <span>
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              8:00 – 21:00 (Tất cả các ngày)
            </span>
            <span>
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1.18h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.73a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              0384 721 981
            </span>
          </div>
        </div>

        <div class="store-item" onclick="selectStore(1)">
          <div class="store-item-name">PDTSHOP - Royal City</div>
          <div class="store-item-addr">72A Nguyễn Trãi, Thanh Xuân Trung, Thanh Xuân, Hà Nội</div>
          <div class="store-item-info">
            <span>
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              8:00 – 21:00 (Tất cả các ngày)
            </span>
            <span>
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1.18h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.73a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              0384 721 981
            </span>
          </div>
        </div>

      </div>
    </div>

    <!-- Chi tiết + bản đồ -->
    <div class="store-detail" id="storeDetail">

      <!-- Map iframe thay đổi theo cửa hàng -->
      <iframe class="store-map" id="storeMap"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.9!2d105.8580!3d20.9870!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac8b4c1c4b1f%3A0x0!2zVMaw4bqhbmcgTWFpLCBIb8OgbmcgTWFpLCBIw6AgTuG7mWk!5e0!3m2!1svi!2svn!4v1"
        allowfullscreen loading="lazy">
      </iframe>

      <div class="store-detail-info">
        <div class="store-detail-name" id="detailName">
          PDTSHOP - Địa Chỉ Nhà  <span>ĐANG MỞ CỬA</span>
        </div>
        <div class="store-detail-rows">
          <div class="store-detail-row">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span id="detailAddr">Số 15 Ngách 13/12 Lương Khánh Thiện, Tương Mai, Hoàng Mai, Hà Nội</span>
          </div>
          <div class="store-detail-row">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1.18h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.73a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span><a href="tel:0384721981">0384 721 981</a></span>
          </div>
          <div class="store-detail-row">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>8:00 – 21:00 (Tất cả các ngày)</span>
          </div>
          <div class="store-detail-row">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span><a href="mailto:phamductrong524@gmail.com">phamductrong524@gmail.com</a></span>
          </div>
        </div>
        <a href="#" class="btn-direction" id="detailDir" target="_blank">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
          Chỉ đường
        </a>
      </div>
    </div>
  </div>
</div>

<script>
const stores = [
  {
    name: 'PDTSHOP - Địa Chỉ Nhà ',
    addr: 'Số 15 Ngách 13/12 Lương Khánh Thiện, Tương Mai, Hoàng Mai, Hà Nội',
    map: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.867!2d105.8437!3d20.9911!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135acb87d2ef089%3A0xbe5e76b79cb0714c!2zVMaw4bqhbmcgTWFpLCBIb8OgbmcgTWFpLCBIw6AgTuG7mWk!5e0!3m2!1svi!2svn!4v1715000001',
    dir: 'https://maps.google.com/?q=Số+15+Ngách+13/12+Lương+Khánh+Thiện+Tương+Mai+Hoàng+Mai+Hà+Nội'
  },
  {
    name: 'PDTSHOP - Royal City',
    addr: '72A Nguyễn Trãi, Thanh Xuân Trung, Thanh Xuân, Hà Nội (Vincom Royal City)',
    map: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.5!2d105.8136!3d21.0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab5a54a48e39%3A0x0!2zVmluY29tIFJveWFsIENpdHksIDcyQSBOZ3V54buFbiBUcuOjaSwgVGhhbmggWHXDom4!5e0!3m2!1svi!2svn!4v1715000002',
    dir: 'https://maps.google.com/?q=72A+Nguyễn+Trãi+Thanh+Xuân+Hà+Nội+Royal+City'
  }
];

function selectStore(idx) {
  // Update active item
  document.querySelectorAll('.store-item').forEach((el,i) => el.classList.toggle('active', i===idx));
  // Update map
  document.getElementById('storeMap').src = stores[idx].map;
  // Update detail
  document.getElementById('detailName').innerHTML = stores[idx].name + ' <span>ĐANG MỞ CỬA</span>';
  document.getElementById('detailAddr').textContent = stores[idx].addr;
  document.getElementById('detailDir').href = stores[idx].dir;
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>