<?php

return [
    'title' => '管理发票',

    'breadcrumb' => '管理发票',

    'navigation' => [
        'title' => '管理发票',
    ],

    'form' => [
        'invoice-policy' => [
            'label'      => '开票政策',
            'label-help' => '定义如何根据销售订单生成发票。',
            'options'    => [
                'order'    => '根据订购数量生成发票',
                'delivery' => '根据已交付数量生成发票',
            ],
        ],
    ],
];
