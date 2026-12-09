# Cửa hàng
docker exec -it postgres-project-2 psql -U tri -d my_store
Dự án dùng PHP với extension `pdo_pgsql` và PostgreSQL.

Khởi động PostgreSQL từ thư mục dự án.

```powershell
docker compose up -d
```

Chỉ chạy lệnh sau nếu cơ sở dữ liệu còn trống. Script tạo bảng sản phẩm, danh mục và thêm dữ liệu mẫu cho danh mục.

```powershell
Get-Content -Raw -Encoding UTF8 app/database/create_table.sql | docker compose exec -T postgres psql -v ON_ERROR_STOP=1 -U tri -d my_store
```

Chạy lệnh sau cho cả cơ sở dữ liệu mới và cơ sở dữ liệu đã có sản phẩm để tạo bảng đơn hàng và chi tiết đơn hàng.

```powershell
Get-Content -Raw app/database/create_orders.sql | docker compose exec -T postgres psql -v ON_ERROR_STOP=1 -U tri -d my_store
```

Tạo bảng tài khoản cho chức năng đăng ký và đăng nhập.

```powershell
Get-Content -Raw app/database/create_account.sql | docker compose exec -T postgres psql -v ON_ERROR_STOP=1 -U tri -d my_store
```

Khởi động PHP và mở [trang sản phẩm](http://localhost:8000/Product).

```powershell
php -S localhost:8000 router.php
```

Chọn **Đăng ký** để tạo tài khoản, sau đó đăng nhập. Tài khoản mới có quyền `user`, có thể xem và mua sản phẩm. Để cấp quyền quản trị, đăng ký tài khoản dành cho quản trị viên rồi thay `ten_quan_tri` trong lệnh sau bằng đúng tên đăng nhập của tài khoản đó.

```powershell
docker compose exec postgres psql -U tri -d my_store -c "UPDATE account SET role = 'admin' WHERE username = 'ten_quan_tri';"
```

Đăng nhập lại để nhận quyền mới. Admin có thể thêm, sửa, xóa sản phẩm và danh mục.

Thêm một sản phẩm vào giỏ, cập nhật số lượng, rồi chọn **Thanh toán**. Điền họ tên, số điện thoại và địa chỉ giao hàng, sau đó nhấn **Đặt hàng**. Trang xác nhận hiển thị mã đơn sau khi PostgreSQL đã lưu đơn và chi tiết.
