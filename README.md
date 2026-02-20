# Hệ thống biểu mẫu PHP (mở rộng nhiều mẫu)

## Tính năng hiện có
- Trang chủ chọn loại biểu mẫu.
- Mẫu `01/TNDN` nhập liệu + in.
- Mẫu `06-TT` Bảng kê đề nghị thanh toán (in khổ ngang A4).
- Mẫu `02-TT` Phiếu chi (in khổ dọc A4).
- Tra cứu và in lại theo từng loại biểu mẫu.

## Cấu trúc mã nguồn
- `app/Core`: thành phần dùng chung (DB, helper).
- `app/Forms/registry.php`: danh sách biểu mẫu.
- `app/Forms/Form01TNDN`: module 01/TNDN.
- `app/Forms/FormBangKeChi`: module bảng kê đề nghị thanh toán.
- `app/Forms/FormPhieuChi`: module phiếu chi.
- `public`: router đơn giản theo file (`index.php`, `form.php`, `submit.php`, `history.php`, `print.php`).

## Cài đặt nhanh
1. Tạo DB và import schema:
   ```bash
   mysql -u <user> -p <db_name> < schema.sql
   ```
2. Cấu hình DB trong `app/Core/Database.php`.
3. Chạy local:
   ```bash
   php -S 0.0.0.0:8080 -t public
   ```
