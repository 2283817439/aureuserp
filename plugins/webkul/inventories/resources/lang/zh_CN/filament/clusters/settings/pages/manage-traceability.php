<?php

return [
    'title' => '管理可追溯性',

    'form' => [
        'enable-lots-serial-numbers'                             => '批次与序列号',
        'enable-lots-serial-numbers-helper-text'                 => '实现从供应商到客户的完整可追溯性',
        'configure-lots'                                         => '配置批次',
        'enable-expiration-dates'                                => '到期日',
        'enable-expiration-dates-helper-text'                    => '为批次与序列号设置到期日期',
        'display-on-delivery-slips'                              => '在出库单上显示',
        'display-on-delivery-slips-helper-text'                  => '批次与序列号将显示在出库单上',
        'display-expiration-dates-on-delivery-slips'             => '在出库单上显示到期日',
        'display-expiration-dates-on-delivery-slips-helper-text' => '到期日将显示在出库单上',
        'enable-consignments'                                    => '寄售',
        'enable-consignments-helper-text'                        => '为库存产品设置所有者',
    ],

    'before-save' => [
        'notification' => [
            'warning' => [
                'title' => '您库存中有已启用批次/序列号跟踪的产品。 ',
                'body'  => '关闭此设置前，请先关闭所有产品的追踪。',
            ],
        ],
    ],
];
