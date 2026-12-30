<?php

return [
    'form' => [
        'fields' => [
            'name'               => '名称',
            'rounding-precision' => '舍入精度',
            'rounding-strategy'  => '舍入策略',
            'profit-account'     => '利润科目',
            'loss-account'       => '亏损科目',
            'rounding-method'    => '舍入方式',
        ],
    ],

    'table' => [
        'columns' => [
            'name'                 => '名称',
            'rounding-strategy'    => '舍入策略',
            'rounding-method'      => '舍入方式',
            'created-by'           => '创建人',
            'profit-account'       => '利润科目',
            'loss-account'         => '亏损科目',
        ],

        'groups' => [
            'name'              => '名称',
            'rounding-strategy' => '舍入策略',
            'rounding-method'   => '舍入方式',
            'created-by'        => '创建人',
            'profit-account'    => '利润科目',
            'loss-account'      => '亏损科目',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '现金舍入已更新',
                    'body'  => '现金舍入已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '现金舍入已删除',
                    'body'  => '现金舍入已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '现金舍入已删除',
                    'body'  => '现金舍入已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'name'               => '名称',
            'rounding-precision' => '舍入精度',
            'rounding-strategy'  => '舍入策略',
            'profit-account'     => '利润科目',
            'loss-account'       => '亏损科目',
            'rounding-method'    => '舍入方式',
        ],
    ],
];
