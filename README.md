# Grand Metropole Hotel & Resort — Hệ Thống Đặt Lịch & Quản Lý Dịch Vụ Khách Sạn 5 Sao

Hệ thống đặt lịch trực tuyến và điều phối dịch vụ nội khu dành cho khách sạn – khu nghỉ dưỡng 5 sao (**Hotel Concierge & Service Booking Management System**).

---

## Tính năng chính

- **Đặt dịch vụ trực tuyến cho khách lưu trú:** Giao diện sang trọng (Navy & Gold), cho phép khách chọn danh mục dịch vụ, chuyên viên/đầu mối phụ trách, ngày giờ trống theo thời gian thực và nhận email xác nhận tự động.
- **Quản lý lịch biểu trực quan (Back-Office):** Xem lịch theo Ngày / Tuần / Tháng hoặc theo từng nhân sự phụ trách; kéo-thả đổi giờ hẹn, khóa lịch nghỉ/bảo trì.
- **Phân quyền 3 cấp:**
  - **Quản trị viên (Admin):** Cấu hình hệ thống, danh mục, dịch vụ, nhân sự, ca làm việc.
  - **Lễ tân / Điều phối viên (Secretary):** Tiếp nhận yêu cầu tại quầy hoặc qua hotline, đặt/sửa/hủy lịch và tra cứu hồ sơ khách.
  - **Nhân viên / Chuyên viên (Provider):** Theo dõi lịch phục vụ cá nhân được phân công.
- **Thông báo Email tự động:** Tích hợp Gmail SMTP gửi thư xác nhận/cập nhật/hủy lịch hẹn cho khách hàng và nhân viên phụ trách.
- **Đóng gói Docker Compose:** Khởi chạy toàn bộ môi trường (Nginx, PHP-FPM, MySQL, phpMyAdmin, Cloudflare Tunnel) chỉ với 1 lệnh.

---

## Danh mục dịch vụ triển khai (5 Nhóm & 14 Dịch vụ Chuẩn 5 Sao)

1. **Lưu trú, Nhận phòng VIP & Tham quan:**
   - Thủ tục Nhận phòng Đặc quyền (*VIP Club Lounge Check-in* – 30 phút – Miễn phí)
   - Gói Nghỉ dưỡng Trong ngày – *Deluxe Day-Use Suite* (240 phút – 2.200.000 VNĐ)
   - Trải nghiệm Tham quan Khách sạn & Tư vấn Hạng phòng (*Hotel Tour* – 45 phút – Miễn phí)
2. **Ẩm thực, Bàn tiệc & Trà chiều:**
   - Đặt bàn Tiệc tối Fine Dining – Nhà hàng Pháp *Le Beaulieu* (120 phút – 1.850.000 VNĐ)
   - Đặt bàn Buffet Hải sản & Tôm hùm Nướng – *The Verandah* (120 phút – 1.250.000 VNĐ)
   - Trà chiều Hoàng gia Anh (*Royal High Tea Set* – 90 phút – 790.000 VNĐ)
3. **Đưa đón Sân bay & Xe sang Limousine:**
   - Xe sang *Mercedes S450* Đón/Tiễn Sân bay Nội Bài 1 chiều (60 phút – 1.500.000 VNĐ)
   - Thuê xe *Limousine DCar* 9 chỗ Tham quan Phố cổ (180 phút – 2.800.000 VNĐ)
4. **Wellness, Spa, Bể bơi & Thể thao:**
   - Liệu trình Hoàng gia – Massage Đá nóng & Thảo mộc tại *Le Spa* (90 phút – 1.150.000 VNĐ)
   - Tổ hợp Xông hơi Đá muối Himalaya & Bồn sục *Onsen* (60 phút – 650.000 VNĐ)
   - Đặt lều nghỉ *Cabana* Riêng tư tại Bể bơi Vô cực tầng 20 (120 phút – 950.000 VNĐ)
   - Thuê Sân *Tennis / Pickleball* Tiêu chuẩn Quốc tế (60 phút – 550.000 VNĐ)
5. **Phòng Họp, Hội nghị & Sự kiện VIP:**
   - Thuê Phòng Họp Hội đồng VIP – *Executive Boardroom* (120 phút – 3.500.000 VNĐ)
   - Tư vấn & Khảo sát Sảnh Tiệc cưới / Hội thảo *Grand Ballroom* (60 phút – Miễn phí)

---

## Hướng dẫn khởi chạy nhanh (Docker)

### 1. Khởi động hệ thống
```powershell
docker compose up -d
```

### 2. Khởi tạo cấu trúc bảng và nạp dữ liệu mẫu khách sạn (chỉ cần chạy lần đầu trên máy mới)
```powershell
docker compose exec php-fpm php index.php console migrate
docker compose exec php-fpm php docker/seed-hotel.php
```

### 3. Truy cập hệ thống
- **Trang khách hàng đặt lịch:** http://localhost/index.php
- **Trang quản trị (Back-Office):** http://localhost/index.php/login
- **Quản lý cơ sở dữ liệu (phpMyAdmin):** http://localhost:8080 (`root` / `secret`)
- **Kiểm tra hộp thư xác nhận (Mailpit):** http://localhost:8025

---

## Tài khoản đăng nhập mặc định

| Vai trò | Tên đăng nhập | Mật khẩu |
| :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `administrator` | `administrator` |
| **Lễ tân / Điều phối (Secretary)** | `lanhuong`, `minhtrang` | `12345678` |
| **Chuyên viên / Nhân viên (Provider)** | `hoangbach`, `khanhlinh`, `baoson`, `thuyduong`, `quoctrung`, `maiphuong`, `giahuy` | `12345678` |
