# 🎓 Hệ thống Quản lý Khóa học (Course Management System)

Dự án quản lý khóa học được xây dựng bằng **Laravel** và **Bootstrap 5**. Hệ thống cho phép quản lý toàn diện các khóa học, bài giảng video, hồ sơ học viên và lượt đăng ký học với các tính năng nâng cao như Eager Loading, Soft Deletes, Local Scopes và xác thực qua Form Request.

## ✨ Tính năng nổi bật

- **🏠 Bảng điều khiển (Dashboard)**: Thống kê tổng quan số lượng khóa học, học viên và tổng lượt đăng ký (Sử dụng widget).
- **📚 Quản lý Khóa học (Courses)**:
  - Thêm/Sửa/Xóa (hỗ trợ Soft Deletes - khôi phục khóa học từ thùng rác).
  - Upload ảnh đại diện cho khóa học (lưu trong thư mục `storage` nội bộ).
  - Tìm kiếm khóa học theo từ khoá, lọc theo trạng thái (Draft/Published) và khoảng giá (Price Range).
  - Phân trang, tự động sắp xếp và tự động tạo `slug` thân thiện từ tên khóa học.
- **🎥 Quản lý Bài học (Lessons)**:
  - Tích hợp bài học đính kèm vào khóa học (Quan hệ 1 - Nhiều).
  - Hỗ trợ nhập link Youtube (hàm `video_url`) và **Preview Demo Video** trực tiếp bằng khung Modal Popup.
- **👨‍🎓 Đăng ký học viên (Enrollments)**:
  - Tổ chức thông tin người học (Tên, Email).
  - Ghi nhận lịch sử ghi danh và đăng ký trên nhiều khóa học (Quan hệ Nhiều - Nhiều).
  - Hiển thị danh sách học viên theo từng khóa trực quan thông qua công cụ thu thập Dropdown Accordion.
- **⚙️ Tối ưu mã nguồn chuẩn Laravel**:
  - Tối ưu hóa truy vấn CSDL bằng **Eager Loading (`with`)** triệt để giúp giải quyết lỗi nghẽn cổ chai **N+1 Query**.
  - Áp dụng các **Local Scopes** như `scopePublished`, `scopePriceBetween` ngay trên class Model để tái sử dụng mã.
  - Tách bạch cấu trúc Logic bằng cách kiểm tra hệ thống điều kiện đầu vào (Validation) thông qua **Form Requests**.
  
## 🛠 Công nghệ sử dụng
- **Backend Framework:** Laravel (PHP)
- **Frontend / Giao diện:** Vanilla Blade Templating, Bootstrap 5, Bootstrap Icons
- **Cơ sở dữ liệu:** MySQL
- **Thiết kế System:** Mockup giao diện và sơ đồ ERD đi kèm đầy đủ bằng phân tích tiếng Việt (nằm trong thư mục `draw.io/`)

## 🚀 Hướng dẫn cài đặt

1. **Clone repository về máy tính:**
   ```bash
   git clone https://github.com/Olus2004/Final_Lab3.git
   cd Final_Lab3
   ```

2. **Cài đặt các gói thư viện (Dependencies):**
   ```bash
   composer install
   ```

3. **Cấu hình môi trường Web:**
   - Copy file cấu hình mẫu thành một file chính thức:
     ```bash
     cp .env.example .env
     ```
   - Tạo khóa Application Key:
     ```bash
     php artisan key:generate
     ```
   - Mở file `.env` để khai báo các thông số máy chủ Cơ sở dữ liệu (MySQL Database connection).

4. **Khai báo bảng và khởi tạo thông số (Migrate & Seed):**
   ```bash
   php artisan migrate --seed
   ```

5. **Link thư mục Storage (Quan trọng để hiển thị ảnh Khóa học):**
   ```bash
   php artisan storage:link
   ```

6. **Chạy máy chủ phát triển:**
   ```bash
   php artisan serve
   ```
   Sau đó bạn có thể mở đường link hiển thị ra trên command line (ví dụ `http://localhost:8000`) bằng trình duyệt.

## 📝 Sơ đồ Thiết kế (Mockups & ERD)
Chi tiết các bản vẽ wireframe định tuyến giao diện do người thiết kế đề xuất có thể xem và tải bản phân tích từ `/draw.io/`.
Toàn bộ các bản mockup bao hàm Dashboard, Giao diện Thêm, Danh sách và cả cấu trúc CSDL đều đã được phân tích bằng **Tiếng Việt**.
