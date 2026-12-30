<?php

return [
    'table' => [
        'columns' => [
            'on-hand'    => '现有库存',
            'forecasted' => '预测',
        ],
    ],

    'navigation' => [
        'title' => '产品',
        'group' => '库存',
    ],

    'form' => [
        'sections' => [
            'inventory' => [
                'title' => '库存',

                'fieldsets' => [
                    'tracking' => [
                        'title' => '追踪',

                        'fields' => [
                            'track-inventory'              => '追踪库存',
                            'track-inventory-hint-tooltip' => '可储存产品是需要库存管理的产品。',
                            'track-by'                     => '追踪方式',
                            'expiration-date'              => '到期日',
                            'expiration-date-hint-tooltip' => '如选中，您可以指定产品及其关联的批次/序列号的到期日。',
                        ],
                    ],

                    'operation' => [
                        'title' => '作业',

                        'fields' => [
                            'routes'              => '路线',
                            'routes-hint-tooltip' => '根据已安装模块，此设置可定义产品的路线，如采购、生产制造或按订单补货。',
                        ],
                    ],

                    'logistics' => [
                        'title' => '物流',

                        'fields' => [
                            'responsible'              => '负责人',
                            'responsible-hint-tooltip' => '交货提前期（天）表示销售订单确认与产品交付之间承诺的时长。',
                            'weight'                   => '重量',
                            'volume'                   => '体积',
                            'sale-delay'               => '客户提前期（天）',
                            'sale-delay-hint-tooltip'  => '交货提前期（天）表示销售订单确认与产品交付之间承诺的时长。',
                        ],
                    ],

                    'traceability' => [
                        'title' => '可追溯性',

                        'fields' => [
                            'expiration-date'               => '到期日（天）',
                            'expiration-date-hint-tooltip'  => '如选中，您可以为产品及其关联的批次/序列号设置到期日。',
                            'best-before-date'              => '最佳食用日期（天）',
                            'best-before-date-hint-tooltip' => '到期日期前产品开始变质但仍可安全使用的天数。根据批次/序列号计算。',
                            'removal-date'                  => '移除日期（天）',
                            'removal-date-hint-tooltip'     => '到期日期前应将产品从库存中移除的天数。根据批次/序列号计算。',
                            'alert-date'                    => '提醒日期（天）',
                            'alert-date-hint-tooltip'       => '到期日期前触发批次/序列号提醒的天数。根据批次/序列号计算。',
                        ],
                    ],
                ],
            ],

            'additional' => [
                'title' => '附加',
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'inventory' => [
                'title' => '库存',

                'entries' => [
                ],

                'fieldsets' => [
                    'tracking' => [
                        'title' => '追踪',

                        'entries' => [
                            'track-inventory' => '追踪库存',
                            'track-by'        => '追踪方式',
                            'expiration-date' => '到期日',
                        ],
                    ],

                    'operation' => [
                        'title' => '作业',

                        'entries' => [
                            'routes' => '路线',
                        ],
                    ],

                    'logistics' => [
                        'title' => '物流',

                        'entries' => [
                            'responsible' => '负责人',
                            'weight'      => '重量',
                            'volume'      => '体积',
                            'sale-delay'  => '客户提前期（天）',
                        ],
                    ],

                    'traceability' => [
                        'title' => '可追溯性',

                        'entries' => [
                            'expiration-date'  => '到期日（天）',
                            'best-before-date' => '最佳食用日期（天）',
                            'removal-date'     => '移除日期（天）',
                            'alert-date'       => '提醒日期（天）',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
