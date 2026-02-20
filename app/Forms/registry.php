<?php

declare(strict_types=1);

return [
    'form_01_tndn' => [
        'code' => '01/TNDN',
        'name' => 'Bảng kê thu mua hàng hóa, dịch vụ mua vào không có hóa đơn',
        'module' => __DIR__ . '/Form01TNDN/module.php',
    ],
    'form_bang_ke_chi' => [
        'code' => '06-TT',
        'name' => 'Bảng kê đề nghị thanh toán',
        'module' => __DIR__ . '/FormBangKeChi/module.php',
    ],
    'form_phieu_chi' => [
        'code' => '02-TT',
        'name' => 'Phiếu chi',
        'module' => __DIR__ . '/FormPhieuChi/module.php',
    ],
];
