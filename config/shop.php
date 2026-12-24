<?php
// Dữ liệu cửa hàng: tỉnh/thành, vận chuyển, voucher, thanh toán.
// Đây là số liệu mẫu để chạy thử, bạn sửa trực tiếp ở file này khi cần.
return [
    // 34 tỉnh, thành phố sau sáp nhập (phải trùng đúng tên với danh sách trong view/home/hoadon.php)
    'provinces' => [
        'Thành phố Hà Nội', 'Thành phố Hồ Chí Minh', 'Thành phố Hải Phòng',
        'Thành phố Đà Nẵng', 'Thành phố Cần Thơ', 'Thành phố Huế',
        'Tỉnh An Giang', 'Tỉnh Bắc Ninh', 'Tỉnh Cà Mau', 'Tỉnh Cao Bằng', 'Tỉnh Đắk Lắk',
        'Tỉnh Điện Biên', 'Tỉnh Đồng Nai', 'Tỉnh Đồng Tháp', 'Tỉnh Gia Lai', 'Tỉnh Hà Tĩnh',
        'Tỉnh Hưng Yên', 'Tỉnh Khánh Hòa', 'Tỉnh Lai Châu', 'Tỉnh Lạng Sơn', 'Tỉnh Lào Cai',
        'Tỉnh Lâm Đồng', 'Tỉnh Nghệ An', 'Tỉnh Ninh Bình', 'Tỉnh Phú Thọ', 'Tỉnh Quảng Ngãi',
        'Tỉnh Quảng Ninh', 'Tỉnh Quảng Trị', 'Tỉnh Sơn La', 'Tỉnh Tây Ninh', 'Tỉnh Thái Nguyên',
        'Tỉnh Thanh Hóa', 'Tỉnh Tuyên Quang', 'Tỉnh Vĩnh Long',
    ],
    // Nơi cửa hàng đặt kho: giao nội thành thì nhanh hơn
    'local_province' => 'Thành phố Hồ Chí Minh',

    'shipping' => [
        'ghn'  => ['code' => 'ghn',  'short' => 'GHN',  'name' => 'Giao Hàng Nhanh',      'service' => 'Giao tiêu chuẩn', 'color' => '#f26522', 'fee' => 25000, 'min_local' => 1, 'max_local' => 2, 'min_other' => 3, 'max_other' => 5],
        'ghtk' => ['code' => 'ghtk', 'short' => 'GHTK', 'name' => 'Giao Hàng Tiết Kiệm',  'service' => 'Giao tiết kiệm',  'color' => '#00904a', 'fee' => 18000, 'min_local' => 2, 'max_local' => 3, 'min_other' => 4, 'max_other' => 7],
        'vtp'  => ['code' => 'vtp',  'short' => 'VTP',  'name' => 'Viettel Post',         'service' => 'Giao tiêu chuẩn', 'color' => '#ee0033', 'fee' => 22000, 'min_local' => 2, 'max_local' => 3, 'min_other' => 3, 'max_other' => 6],
    ],

    // type: freeship (giảm phí ship, tối đa max_discount) | fixed (giảm cố định value) | percent (giảm value %, tối đa max_discount)
    'vouchers' => [
        'FREESHIP' => ['code' => 'FREESHIP', 'title' => 'Miễn phí vận chuyển',  'desc' => 'Giảm tối đa 25.000đ phí ship cho đơn từ 150.000đ', 'min_order' => 150000, 'type' => 'freeship', 'value' => 0,     'max_discount' => 25000],
        'GIAM20K'  => ['code' => 'GIAM20K',  'title' => 'Giảm 20.000đ',         'desc' => 'Cho đơn từ 200.000đ',                              'min_order' => 200000, 'type' => 'fixed',    'value' => 20000, 'max_discount' => 20000],
        'SALE10'   => ['code' => 'SALE10',   'title' => 'Giảm 10%',             'desc' => 'Tối đa 50.000đ cho đơn từ 300.000đ',               'min_order' => 300000, 'type' => 'percent',  'value' => 10,    'max_discount' => 50000],
    ],

    'payment' => [
        'cod'           => ['code' => 'cod',           'name' => 'Thanh toán khi nhận hàng (COD)', 'desc' => 'Trả tiền mặt cho nhân viên giao hàng khi nhận được sản phẩm'],
        'bank_transfer' => ['code' => 'bank_transfer', 'name' => 'Chuyển khoản ngân hàng',        'desc' => 'Chuyển khoản theo thông tin hiển thị sau khi đặt hàng'],
    ],

    // Thông tin demo, thay bằng tài khoản thật của cửa hàng
    'bank' => [
        'bank_name'    => 'Vietcombank (Demo)',
        'account_no'   => '0123456789',
        'account_name' => 'SHAMPOOSTORE DEMO',
        'branch'       => 'Chi nhánh TP. Hồ Chí Minh',
    ],
];
