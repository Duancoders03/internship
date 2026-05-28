# 📰 Hệ Thống Tin Tức & Blog 24h (News & Blog Platform)

[![Laravel Version](https://img.shields.io/badge/Laravel-10.x-red.svg?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2-blue.svg?style=flat-square&logo=php)](https://php.net)
[![Docker](https://img.shields.io/badge/Docker-Supported-blue?style=flat-square&logo=docker)](https://www.docker.com/)
[![PWA](https://img.shields.io/badge/PWA-Ready-green?style=flat-square&logo=progressive-web-apps)](https://web.dev/progressive-web-apps/)
[![Cloudinary](https://img.shields.io/badge/Cloudinary-Cloud%20Storage-lightblue?style=flat-square&logo=cloudinary)](https://cloudinary.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

> **News & Blog Platform** là một hệ thống quản lý tin tức và bài viết chuyên nghiệp, bảo mật cao và tối ưu hóa trải nghiệm người dùng. Được xây dựng dựa trên framework **Laravel 10**, hệ thống tích hợp đầy đủ các công nghệ hiện đại như phân quyền nâng cao (**RBAC**), lưu trữ đám mây (**Cloudinary**), trình soạn thảo WYSIWYG chuyên nghiệp (**Froala Editor**), và khả năng hoạt động ngoại tuyến dưới dạng một ứng dụng di động tiến trình (**PWA**).

---

## ⚡ Các Tính Năng Nổi Bật

### 🌐 Giao diện Người dùng (Client Side)
*   **Trang chủ Hiện đại & Dynamic**:
    *   Tích hợp thanh Slider tiêu điểm mượt mà (sử dụng **Swiper 11**).
    *   Mục **"Tin nóng/Xem nhiều nhất"** tự động xếp hạng dựa trên lượt đọc thực tế.
    *   Phân trang AJAX tải tin tức nhanh chóng không giật lag.
*   **Bộ lọc Tin tức theo Danh mục**: Hiển thị bài viết theo chuyên mục tương ứng với bộ lọc bài viết thịnh hành riêng biệt.
*   **Chi tiết Bài viết Đa phương tiện**:
    *   Hiển thị nội dung phong phú với định dạng HTML từ Froala Editor.
    *   **Tự động đếm lượt xem (Views Counter)** thời gian thực có cơ chế chống spam cơ bản.
    *   Đề xuất 8 bài viết liên quan ngẫu nhiên cùng chuyên mục nhằm tăng thời gian tương tác của người dùng.
*   **Live Search (Tìm kiếm Tức thời)**: Tìm kiếm tin tức ngay khi gõ từ khóa trên Header Desktop mà không cần tải lại trang.
*   **Công nghệ PWA (Progressive Web App)**:
    *   Cho phép người dùng **"Cài đặt ứng dụng"** trực tiếp lên điện thoại hoặc máy tính (Add to Home Screen).
    *   Sử dụng **Service Worker** để lưu cache tài nguyên tĩnh, tăng tốc độ phản hồi và hỗ trợ xem offline.

### 🛡️ Trang Quản trị (Admin Dashboard)
*   **Phân quyền chặt chẽ (RBAC)**: Tích hợp gói **Spatie Laravel Permission** chia hệ thống thành 3 nhóm quyền chính:
    *   `Admin`: Toàn quyền hệ thống (Quản lý User, Phân vai trò, Quản trị Danh mục, Bài viết).
    *   `Author` (Tác giả): Có quyền tạo mới, chỉnh sửa và quản lý danh mục & bài viết của chính mình.
    *   `Guest`: Tài khoản đọc giả tiêu chuẩn.
*   **Quản lý Bài viết (Blog CRUD)**:
    *   Tích hợp **Froala WYSIWYG Editor** cao cấp hỗ trợ chèn ảnh, video, định dạng văn bản chuẩn SEO.
    *   Tự động tạo URL thân thiện chuẩn SEO (**Slug**) mã hóa bằng Base64 thời gian thực để đảm bảo tính duy nhất.
    *   Bật/Tắt trạng thái hiển thị (`active`/`inactive`) nhanh chóng.
    *   *Đặc biệt*: Khi một Danh mục bị tắt trạng thái hiển thị, toàn bộ các bài viết thuộc danh mục đó sẽ tự động chuyển sang trạng thái ẩn (`inactive`) để bảo toàn tính logic của luồng dữ liệu.
*   **Đồng bộ Lưu trữ Đám mây Cloudinary**:
    *   Hình ảnh (Thumbnail & Banner) được tải lên và phân phối qua CDN của **Cloudinary**.
    *   **Tự động dọn dẹp bộ nhớ**: Khi một bài viết bị xóa hoặc cập nhật ảnh mới, hệ thống tự động gọi API Cloudinary để hủy ảnh cũ dựa trên Regex bóc tách `public_id` thông minh.
*   **Giao diện quản lý nâng cao**:
    *   Bảng biểu dữ liệu tích hợp **DataTables** hỗ trợ phân trang, tìm kiếm và lọc dữ liệu cực nhanh.
    *   Thông báo tương tác đẹp mắt với **SweetAlert2**.

---

## 🛠️ Công Nghệ & Thư Viện Sử Dụng

### Backend (Phía Máy chủ)
*   **PHP 8.2** & **Laravel 10.x** (Framework PHP hiện đại).
*   **Cloudinary Labs SDK**: Quản lý và lưu trữ đa phương tiện.
*   **Spatie Laravel Permission**: Quản lý phân quyền người dùng.
*   **RealRashid SweetAlert**: Hiển thị thông báo đẹp mắt từ controller.

### Frontend (Giao diện)
*   **Bootstrap 5.3.0**: Hệ thống Grid & Components đáp ứng (Responsive).
*   **FontAwesome 6.7.2**: Bộ icon vector sắc nét.
*   **DataTables 2.2.2**: Quản lý bảng dữ liệu thông minh cho Admin.
*   **Froala Editor**: Trình soạn thảo văn bản giàu tính năng.
*   **Swiper 11**: Hiệu ứng chuyển động slide chuyên nghiệp.
*   **PWA Assets**: `manifest.json` và `serviceworker.js` tiêu chuẩn.

### Môi trường phát triển (DevOps)
*   **Docker & Docker Compose**: Đóng gói ứng dụng chạy độc lập.
*   **Nginx (Alpine)**: Máy chủ web tối ưu hóa cao.
*   **MySQL 8.0**: Hệ quản trị cơ sở dữ liệu quan hệ mạnh mẽ.

---

## 🗄️ Thiết Kế Cơ Sở Dữ Liệu (Database Schema)

Hệ thống bao gồm các bảng chính và mối quan hệ như sau:

### 1. Bảng `users` (Quản lý người dùng)
*   `id` (BIGINT, Primary Key)
*   `name` (VARCHAR): Tên người dùng.
*   `email` (VARCHAR, Unique): Địa chỉ email đăng nhập.
*   `status` (ENUM: `active`, `inactive`): Trạng thái hoạt động tài khoản.
*   `password` (VARCHAR): Mật khẩu băm (Hash).
*   `timestamps` (`created_at`, `updated_at`)

### 2. Bảng `categories` (Quản lý danh mục)
*   `id` (BIGINT, Primary Key)
*   `title` (VARCHAR): Tên danh mục.
*   `status` (ENUM: `active`, `inactive`): Trạng thái hiển thị danh mục.
*   `slug` (VARCHAR, Unique): Đường dẫn thân thiện (ví dụ: `giao-duc`).
*   `timestamps`

### 3. Bảng `blogs` (Quản lý bài viết)
*   `id` (BIGINT, Primary Key)
*   `category_id` (BIGINT, Foreign Key): Liên kết tới bảng `categories`.
*   `user_id` (INT, Nullable): Người viết bài (Liên kết tới bảng `users`).
*   `title` (VARCHAR): Tiêu đề bài viết.
*   `slug` (VARCHAR, Unique): Đường dẫn SEO (Tiêu đề + Base64 Timestamp).
*   `description` (TEXT): Tóm tắt ngắn.
*   `content` (LONGTEXT): Nội dung chi tiết bài viết (chứa mã HTML).
*   `thumbnail` (VARCHAR): Đường dẫn ảnh thu nhỏ trên Cloudinary.
*   `banner` (VARCHAR): Đường dẫn ảnh lớn biểu ngữ trên Cloudinary.
*   `status` (ENUM: `active`, `inactive`): Trạng thái bài viết.
*   `keyword` (TEXT): Từ khóa hỗ trợ tìm kiếm & SEO.
*   `views` (BIGINT, Default: 0): Số lượt xem.
*   `timestamps`

> [!NOTE]
> Ngoài ra, hệ thống tích hợp các bảng cấu hình quyền của Spatie (`roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`) và bảng lưu trữ phiên đăng nhập (`sessions`).

---

## 🚀 Hướng Dẫn Cài Đặt & Chạy Ứng Dụng

Bạn có thể chạy hệ thống bằng hai cách: qua **Docker (Khuyến nghị)** hoặc **Môi trường cục bộ (Local PHP)**.

### Cách 1: Chạy bằng Docker & Docker Compose (Khuyến nghị)

Môi trường Docker đã được cấu hình sẵn các cổng tránh xung đột với các dự án khác:
*   **Nginx Web Server**: Cổng `8001` (Truy cập: `http://localhost:8001`)
*   **MySQL Database**: Cổng `3309` (Kết nối ngoài: host `127.0.0.1`, port `3309`)

#### Bước 1: Chuẩn bị file cấu hình `.env`
Sao chép file `.env.example` thành `.env`:
```bash
cp .env.example .env
```

#### Bước 2: Cập nhật thông số kết nối Database trong `.env`
Cấu hình `.env` để kết nối chính xác trong môi trường container Docker:
```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=blog_db
DB_USERNAME=root
DB_PASSWORD=password
```

#### Bước 3: Cấu hình tài khoản Cloudinary trong `.env`
Đảm bảo bạn nhập đúng khóa cấu hình Cloudinary để tải ảnh lên đám mây:
```env
CLOUDINARY_URL=cloudinary://<your_api_key>:<your_api_secret>@<your_cloud_name>
CLOUDINARY_UPLOAD_PRESET=ml_default
```

#### Bước 4: Khởi động các Container
Chạy lệnh sau để Docker tự động tải ảnh, xây dựng môi trường PHP và Nginx trong chế độ chạy ngầm:
```bash
docker-compose up -d --build
```

#### Bước 5: Cài đặt Dependencies & Khởi tạo dữ liệu bên trong Container
Chạy các lệnh thiết lập Laravel thông qua container `blog-api-container`:
```bash
# Tạo Application Key mới
docker exec -it blog-api-container php artisan key:generate

# Tiến hành Migrate bảng dữ liệu và Seed tài khoản mẫu
docker exec -it blog-api-container php artisan migrate --seed

# Thiết lập phân quyền thư mục lưu trữ (nếu cần)
docker exec -it blog-api-container chmod -R 777 storage bootstrap/cache
```

Giờ đây bạn có thể truy cập hệ thống tại địa chỉ: **[http://localhost:8001](http://localhost:8001)**.

---

### Cách 2: Chạy trực tiếp trên máy cục bộ (Local PHP)

Yêu cầu máy của bạn đã cài sẵn **PHP >= 8.1**, **Composer**, và **MySQL**.

#### Bước 1: Sao chép `.env` và cấu hình
```bash
cp .env.example .env
```
Cập nhật thông tin Database cục bộ của bạn và cấu hình Cloudinary URL trong `.env`.

#### Bước 2: Cài đặt thư viện phụ thuộc
```bash
composer install
npm install && npm run build
```

#### Bước 3: Tạo khóa bảo mật & Chạy Database
```bash
php artisan key:generate
php artisan migrate --seed
```

#### Bước 4: Chạy Local Server
```bash
php artisan serve
```
Hệ thống sẽ chạy tại địa chỉ: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**.

---

## 🔑 Tài Khoản Đăng Nhập Mẫu

Sau khi chạy lệnh `php artisan migrate --seed` (hoặc khởi tạo seeder), hệ thống sẽ tạo sẵn 3 tài khoản với các quyền tương ứng để bạn kiểm tra thử:

| Vai trò (Role) | Email đăng nhập | Mật khẩu | Các Quyền Hạn Chính |
| :--- | :--- | :--- | :--- |
| **👑 Admin** | `admin@gmail.com` | `2003` | Toàn quyền hệ thống, quản lý User, phân Role, duyệt bài, bật/tắt Category. |
| **✍️ Author** | `author@gmail.com` | `2003` | Quản lý & Tạo danh mục mới; Viết bài, Sửa bài, Xóa bài viết cá nhân. |
| **👤 Guest** | `guest@gmail.com` | `2003` | Tài khoản bạn đọc tiêu chuẩn (đăng nhập để trải nghiệm). |

Để truy cập bảng quản trị Admin, bạn hãy đăng nhập bằng tài khoản **Admin** hoặc **Author**, sau đó nhấn nút vào **Trang Quản Trị** hoặc truy cập trực tiếp đường dẫn: `http://localhost:8001/admin/blogs` (nếu chạy Docker) hoặc `http://127.0.0.1:8000/admin/blogs` (nếu chạy local).

---

## 📂 Sơ Đồ Cấu Trúc Thư Mục Quan Trọng

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/             # Bộ điều khiển các chức năng quản trị
│   │   │   │   ├── AccountController.php   # Quản lý User accounts
│   │   │   │   ├── BlogController.php      # Quản lý bài viết (Xử lý tải ảnh/xóa ảnh Cloudinary)
│   │   │   │   ├── CategoryController.php  # Quản lý danh mục tin tức
│   │   │   │   └── RoleController.php      # Quản lý vai trò phân quyền
│   │   │   ├── AuthController.php          # Đăng nhập & Đăng ký người dùng
│   │   │   └── ClientController.php        # Phục vụ luồng dữ liệu trang chủ, chi tiết bài viết
│   ├── Models/
│   │   ├── Blog.php       # Model Bài viết (Chứa Eloquent Accessor định dạng ngày, lượt xem)
│   │   ├── Category.php   # Model Danh mục bài viết
│   │   └── User.php       # Model Người dùng (Liên kết Spatie Permission)
├── database/
│   ├── migrations/        # Định nghĩa các bảng dữ liệu
│   └── seeders/           # Tạo dữ liệu mẫu và phân quyền hệ thống ban đầu
├── public/
│   ├── manifest.json      # Cấu hình PWA cài đặt ứng dụng di động
│   ├── serviceworker.js   # Script Service Worker xử lý cache/offline PWA
├── resources/
│   ├── views/
│   │   ├── layout/        # Layout dùng chung cho dự án (master.blade.php, header, footer)
│   │   ├── pages/         # Giao diện chi tiết các chức năng
│   │   │   ├── blogs/         # Giao diện thêm/sửa/danh sách bài viết Admin
│   │   │   ├── categories/    # Giao diện danh mục Admin
│   │   │   ├── users/         # Giao diện quản lý tài khoản Admin
│   │   │   ├── home.blade.php      # Trang chủ tin tức Client
│   │   │   ├── detail.blade.php    # Chi tiết bài viết Client
│   │   │   └── category.blade.php  # Bài viết theo danh mục Client
└── routes/
    └── web.php            # Định nghĩa toàn bộ Routes của ứng dụng
```

---

## 🐳 Cấu Hình Môi Trường Docker Tiện Lợi

### Dockerfile (`Dockerfile`)
Sử dụng image base `php:8.2-fpm` tối giản, cài đặt đầy đủ các PHP extensions phục vụ Laravel như `pdo_mysql`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd`, đồng thời copy composer trực tiếp giúp giảm tối đa dung lượng build.

### Nginx Config (`nginx/app.conf`)
Được thiết lập chuẩn xác để lắng nghe trên container port `80`, tự động rewrite mọi request về `/index.php` giúp Laravel xử lý Router mượt mà và chuyển tiếp PHP requests sang container `app:9000` thông qua giao thức FastCGI.

---

## 📄 Bản Quyền (License)

Dự án này được phân phối dưới giấy phép **MIT**. Bạn có toàn quyền sử dụng, chỉnh sửa và phát triển lại mã nguồn này cho mục đích học tập cũng như thương mại.
