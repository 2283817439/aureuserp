<?php

return [
    'title' => '货币',

    'navigation' => [
        'title' => '货币',
    ],

    'form' => [
        'sections' => [
            'currency-details' => [
                'title' => '货币信息',

                'fields' => [
                    'name'         => '货币名称',
                    'name-tooltip' => '输入货币的官方名称',
                    'symbol'       => '货币符号',
                    'full-name'    => '全名',
                    'iso-numeric'  => 'ISO 数字代码',
                ],
            ],

            'format-information' => [
                'title' => '格式配置',

                'fields' => [
                    'decimal-places'        => '小数位数',
                    'rounding'              => '舍入精度',
                    'rounding-helper-text'  => '设置货币计算的取整精度',
                ],
            ],

            'status-and-configuration-information' => [
                'title' => '状态与配置',

                'fields' => [
                    'status' => '状态',
                ],
            ],

            'rates' => [
                'title'       => '货币汇率',
                'description' => '管理此货币相对于基准货币（USD）的历史汇率。',

                'fields' => [
                    'name'              => '日期',
                    'unit-per-currency' => '每 :currency 的单位',
                    'currency-per-unit' => '每单位 :currency',
                ],

                'add-rate'   => '添加费率',
                'item-label' => '费率',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'           => '货币名称',
            'symbol'         => '符号',
            'full-name'      => '全名',
            'iso-numeric'    => 'ISO 代码',
            'decimal-places' => '小数位数',
            'rounding'       => '舍入',
            'status'         => '状态',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
        ],

        'groups' => [
            'name'           => '名称',
            'status'         => '状态',
            'decimal-places' => '小数位数',
            'creation-date'  => '创建日期',
            'last-update'    => '上次更新',
        ],

        'filters' => [
            'status' => '状态',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title'   => '货币已删除',
                    'body'    => '货币已成功删除。',

                    'success' => [
                        'title' => '货币已删除',
                        'body'  => '货币已成功删除。',
                    ],

                    'error' => [
                        'title' => '货币无法删除',
                        'body'  => '该货币正在使用中，无法删除。',
                    ],
                ],
            ],

            'deactivate' => [
                'notification' => [
                    'title' => '货币无法停用',
                    'body'  => '此货币正被一家或多家公司使用，无法停用。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '货币已删除',
                    'body'  => '货币已成功删除。',

                    'error' => [
                        'title' => '货币无法删除',
                        'body'  => '部分所选货币正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'currency-details' => [
                'title' => '货币信息',

                'entries' => [
                    'name'         => '货币名称',
                    'symbol'       => '货币符号',
                    'full-name'    => '全名',
                    'iso-numeric'  => 'ISO 数字代码',
                ],
            ],

            'format-information' => [
                'title' => '格式配置',

                'entries' => [
                    'decimal-places' => '小数位数',
                    'rounding'       => '舍入精度',
                ],
            ],

            'status-and-configuration-information' => [
                'title' => '状态与配置',

                'entries' => [
                    'status' => '状态',
                ],
            ],

            'rates' => [
                'title'       => '货币汇率',

                'entries' => [
                    'name'              => '日期',
                    'unit-per-currency' => '每 :currency 的单位',
                    'currency-per-unit' => '每单位 :currency',
                ],
            ],
        ],
    ],
];
