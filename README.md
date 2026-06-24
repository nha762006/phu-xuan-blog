# 🌟 Dự án phu-xuan-blog - Kiểm tra Giữa kỳ Môn IT3042

Hệ thống Blog Application được xây dựng dựa trên nền tảng **Laravel**, phục vụ cho bài đánh giá giữa kỳ môn **IT3042 – Lập trình Web Nâng cao** tại **Đại học Phú Xuân**.

---

## ✨ Các Tính Năng Đã Hoàn Thành (Phase 2)
- **Quản lý Bài viết (CRUD):** Tích hợp đầy đủ các chức năng Thêm, Sửa, Xóa mềm (SoftDeletes) đưa vào Thùng rác và Khôi phục bài viết.
- **Mối quan hệ Cơ sở dữ liệu:** Thiết lập các liên kết chặt chẽ giữa `User` - `Post`, `Post` - `Comment` (Một - Nhiều) và `Post` - `Tag` (Nhiều - Nhiều).
- **Bộ dữ liệu mẫu (Seeder & Factory):** Tự động điều phối sinh ngẫu nhiên hơn 100 bài viết và 150 bình luận chuẩn mực qua Faker.
- **Local Scope & Accessor nâng cao (Tính năng Bonus):** - Lọc bài viết đã xuất bản (`published()`), sắp xếp theo độ phổ biến lượt xem (`popular()`).
  - Accessor ảo (`reading_time`) tự động tính toán thời gian đọc dựa trên số lượng từ trong bài viết.
- **Bộ lọc tìm kiếm thông minh:** Form tìm kiếm theo từ khóa kết hợp sắp xếp (Mới nhất / Phổ biến nhất) dùng toán tử `when()`.
- **Phân trang tối ưu:** Giới hạn hiển thị 10 bài viết trên một trang (`paginate(10)`) kết hợp kỹ thuật Eager Loading loại bỏ lỗi truy vấn lặp $N+1$.

---

## 🚀 Hướng Dẫn Cài Đặt Dự Án Cho Giảng Viên

Để chạy và chấm điểm dự án trên máy cục bộ, Giảng viên vui lòng thực hiện tuần tự các bước sau tại cửa sổ Terminal:

```bash
# 1. Clone mã nguồn dự án từ GitHub về máy
git clone <Thay_Link_GitHub_Của_Dũng_Vào_Đây>
cd phu-xuan-blog

# 2. Cài đặt các thư viện phụ thuộc vendor
composer install

# 3. Khởi tạo file cấu hình môi trường
cp .env.example .env
php artisan key:generate

# 4. [Cấu hình Database]: Giảng viên vui lòng mở file .env lên và cập nhật lại thông số kết nối DB:
# DB_DATABASE=ten_database_cua_thay
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Reset toàn bộ bảng, chạy Migration và nạp dữ liệu mẫu tự động
php artisan migrate:fresh --seed

# 6. Kích hoạt Server chạy kiểm thử dự án
php artisan serve