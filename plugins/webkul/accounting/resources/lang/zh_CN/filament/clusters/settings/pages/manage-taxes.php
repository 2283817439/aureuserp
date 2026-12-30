<?php

return [
    'title' => '管理税款',

    'form' => [
        'default-taxes' => [
            'label'       => '默认税',
            'helper-text' => '如未选择税种，将对产品应用默认值',
        ],

        'sales-tax' => [
            'label' => '销售税',
        ],

        'purchase-tax' => [
            'label' => '采购税',
        ],

        'prices' => [
            'label' => '价格',
        ],

        'rounding-method' => [
            'label'       => '舍入方式',
            'helper-text' => '税额四舍五入方法',

            'options' => [
                'round-per-line' => '按行取整',
                'round-globally' => '全局取整',
            ],
        ],

        'fiscal-country' => [
            'label' => '税务国家/地区',
        ],
    ],
];
