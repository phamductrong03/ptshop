<?php include 'header.php'; ?>
<style>
.policy-wrap{max-width:860px;margin:40px auto;padding:0 20px 80px}
.policy-wrap h1{font-size:1.6rem;font-weight:900;color:var(--dark);margin-bottom:6px}
.policy-meta{font-size:.82rem;color:#aaa;margin-bottom:32px;padding-bottom:16px;border-bottom:2px solid #f0f0f0}
.policy-wrap p{color:#555;line-height:1.8;margin-bottom:12px;font-size:.93rem}
.faq-item{border:1px solid #efefef;border-radius:12px;margin-bottom:10px;overflow:hidden}
.faq-q{padding:16px 20px;font-weight:700;font-size:.93rem;color:var(--dark);cursor:pointer;display:flex;justify-content:space-between;align-items:center;transition:background .2s}
.faq-q:hover{background:#fafafa}
.faq-q.open{background:#fff5f5;color:var(--red)}
.faq-a{padding:0 20px;max-height:0;overflow:hidden;transition:all .3s;font-size:.88rem;color:#555;line-height:1.8}
.faq-a.open{max-height:300px;padding:12px 20px 16px}
.faq-icon{font-size:1.2rem;transition:transform .3s;flex-shrink:0}
.faq-q.open .faq-icon{transform:rotate(45deg)}
.policy-nav{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:32px}
.policy-nav a{padding:7px 14px;border-radius:8px;border:1.5px solid #e0e0e0;font-size:.8rem;font-weight:600;color:#555;text-decoration:none;transition:all .2s}
.policy-nav a:hover,.policy-nav a.active{border-color:var(--red);color:var(--red);background:#fff5f5}
</style>
<div class="container">
  <div class="policy-wrap">
    <div class="breadcrumb"><a href="index.php">Trang chủ</a><span>›</span><span>Câu hỏi thường gặp</span></div>
    <div class="policy-nav">
      <a href="chinh-sach-bao-mat.php">Bảo mật</a>
      <a href="chinh-sach-doi-tra.php">Đổi trả</a>
      <a href="chinh-sach-bao-hanh.php">Bảo hành</a>
      <a href="chinh-sach-giao-hang.php">Giao hàng</a>
      <a href="huong-dan-mua-hang.php">Hướng dẫn mua</a>
      <a href="cau-hoi-thuong-gap.php" class="active">Câu hỏi thường gặp</a>
    </div>
    <h1>Câu Hỏi Thường Gặp</h1>
    <p class="policy-meta">Cập nhật lần cuối: 01/01/2026 &nbsp;|&nbsp; PDTSHOP</p>

    <?php
    $faqs = [
      ["PDTSHOP có bán hàng chính hãng không?", "Có, 100% sản phẩm tại PDTSHOP đều là hàng chính hãng, có đầy đủ hóa đơn và tem bảo hành chính hãng từ nhà sản xuất."],
      ["Tôi có thể kiểm tra hàng trước khi nhận không?", "Bạn hoàn toàn có thể yêu cầu shipper chờ để kiểm tra sản phẩm trước khi nhận. Nếu hàng không đúng như mô tả, bạn có quyền từ chối nhận."],
      ["Thời gian giao hàng là bao lâu?", "Nội thành Hà Nội: 1-2 ngày. Các tỉnh lân cận: 2-3 ngày. Toàn quốc: 3-7 ngày tùy khu vực."],
      ["Tôi có thể đổi màu/phiên bản sau khi đặt không?", "Bạn có thể thay đổi trong vòng 30 phút sau khi đặt hàng bằng cách gọi ngay hotline 0384 721 981. Sau khi đơn đã được xử lý sẽ không thể thay đổi."],
      ["Chuyển khoản xong nhưng chưa thấy xác nhận thì sao?", "Sau khi chuyển khoản, vui lòng gửi ảnh bill chuyển tiền qua Zalo/email. Đơn hàng sẽ được xác nhận trong vòng 15-30 phút trong giờ làm việc."],
      ["Sản phẩm bị lỗi sau vài ngày sử dụng thì xử lý thế nào?", "Liên hệ hotline 0384 721 981. Nếu trong thời hạn 7 ngày đổi trả và lỗi do nhà sản xuất, PDTSHOP sẽ đổi sản phẩm mới miễn phí."],
      ["PDTSHOP có hỗ trợ trả góp không?", "Hiện tại PDTSHOP chưa hỗ trợ trả góp. Chúng tôi nhận thanh toán COD và chuyển khoản ngân hàng."],
      ["Làm sao để theo dõi đơn hàng?", "Đăng nhập vào tài khoản và vào mục 'Đơn hàng của tôi' để xem trạng thái đơn. Hoặc liên hệ hotline 0384 721 981 để được hỗ trợ."],
    ];
    foreach($faqs as $i => $faq): ?>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(<?php echo $i; ?>)" id="q<?php echo $i; ?>">
        <?php echo $faq[0]; ?>
        <span class="faq-icon">+</span>
      </div>
      <div class="faq-a" id="a<?php echo $i; ?>"><?php echo $faq[1]; ?></div>
    </div>
    <?php endforeach; ?>

    <div style="margin-top:32px;background:#f9f9f9;border-radius:12px;padding:20px 24px">
      <p style="font-weight:700;color:var(--dark);margin-bottom:8px">Không tìm thấy câu trả lời?</p>
      <p>Liên hệ trực tiếp với chúng tôi:<br>
      📞 <strong>0384 721 981</strong> (8:00 – 21:00 tất cả các ngày)<br>
      📧 <strong>phamductrong524@gmail.com</strong></p>
    </div>
  </div>
</div>
<script>
function toggleFaq(i){
  const q=document.getElementById('q'+i);
  const a=document.getElementById('a'+i);
  q.classList.toggle('open');
  a.classList.toggle('open');
}
</script>
<?php include 'footer.php'; ?>
</body></html>