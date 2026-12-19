<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>

<div id="about-page" class="container backend-page py-4">
    <div id="about" class="col-lg-8 offset-lg-2">

        <div class="text-center my-4">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= e(setting('company_name')) ?>" class="mb-3" style="max-height: 72px;">
            <div class="text-uppercase fw-semibold mb-1" style="font-size: 12px; letter-spacing: 2px; color: #c59d45;">
                ★ ★ ★ ★ ★ &nbsp;Luxury Hotel &amp; Resort
            </div>
            <h3 class="fw-bold mb-1">
                <?= e(setting('company_name')) ?>
            </h3>
            <h6 class="text-primary">
                Hệ thống Đặt lịch &amp; Điều phối Dịch vụ Nội khu Khách sạn 5 Sao
            </h6>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="fw-semibold mb-0">
                    <i class="fas fa-concierge-bell me-2"></i>Giới thiệu Hệ thống
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    Hệ thống <strong>Hotel Concierge &amp; Service Booking Management System</strong> được thiết kế chuyên biệt cho <strong><?= e(setting('company_name')) ?></strong> nhằm số hóa quy trình đặt trước dịch vụ của khách lưu trú và điều phối công suất phục vụ giữa Quầy Lễ tân (Front Desk) với 5 khối dịch vụ nội khu:
                </p>
                <ul class="mb-0">
                    <li><strong>Lưu trú, Nhận phòng VIP &amp; Tham quan:</strong> VIP Club Lounge Check-in, Deluxe Day-Use Suite, Hotel Tour.</li>
                    <li><strong>Ẩm thực, Bàn tiệc &amp; Trà chiều:</strong> Fine Dining Le Beaulieu, Buffet Hải sản The Verandah, Trà chiều Hoàng gia Anh.</li>
                    <li><strong>Đưa đón Sân bay &amp; Xe sang Limousine:</strong> Mercedes S450 Nội Bài, Limousine DCar 9 chỗ tham quan Phố cổ.</li>
                    <li><strong>Wellness, Spa, Bể bơi &amp; Thể thao:</strong> Massage Đá nóng Le Spa, Xông hơi Đá muối &amp; Onsen, Lều Cabana Bể bơi Vô cực, Sân Tennis/Pickleball.</li>
                    <li><strong>Phòng Họp, Hội nghị &amp; Sự kiện VIP:</strong> Phòng họp Hội đồng Executive Boardroom, Khảo sát Sảnh tiệc Grand Ballroom.</li>
                </ul>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h6 class="fw-semibold mb-0">
                            <i class="fas fa-code-branch me-2 text-primary"></i><?= lang('current_version') ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <strong>Phiên bản <?= config('version') ?> (Hotel Concierge Edition)</strong>
                        <div class="text-muted small mt-1">Nền tảng lõi: Easy!Appointments (GPL-3.0)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h6 class="fw-semibold mb-0">
                            <i class="fas fa-shield-alt me-2 text-primary"></i>Chính sách Phân quyền &amp; Bảo mật
                        </h6>
                    </div>
                    <div class="card-body small">
                        Phân quyền RBAC 4 cấp (Admin, Lễ tân, Chuyên viên, Khách lưu trú) với cơ chế bảo vệ dữ liệu khách VIP và giới hạn phạm vi tra cứu theo bộ phận phụ trách.
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php end_section('content'); ?>
