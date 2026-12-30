<?php

return [
    'label'         => '全部生产',
    'partial-label' => '生产',

    'modal' => [
        'consumption-warning' => [
            'heading'     => '消耗警告',
            'description' => '部分产品的实际消耗数量与预期不同。是否按当前数量确认生产订单？',

            'form' => [
                'product'    => '产品',
                'to-consume' => '待消耗',
                'consumed'   => '已消耗',
                'uom'        => '计量单位',
            ],

            'actions' => [
                'confirm' => [
                    'label' => '确认',
                ],

                'set-quantities' => [
                    'label' => '设置数量并确认',
                ],
            ],
        ],

        'produced-warning' => [
            'heading'     => '已生产数量与预期不同',
            'description' => '已生产数量与预期不同。是否要以当前数量确认生产订单？',
        ],
    ],

    'notification' => [
        'success' => [
            'title' => '生产订单已完成',
            'body'  => '生产订单已成功完成。',
        ],
    ],
];
