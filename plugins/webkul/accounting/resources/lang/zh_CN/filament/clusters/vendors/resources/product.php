<?php

return [
    'navigation' => [
        'title' => '产品',
        'group' => '库存',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'             => '名称',
                    'name-placeholder' => '例如：T 恤',
                    'description'      => '描述',
                    'tags'             => '标签',
                    'sales'            => '销售',
                    'purchase'         => '采购',
                ],
            ],

            'invoice-policy' => [
                'title'            => '开票政策',
                'ordered-policy'   => '您可以在货物交付前开具发票。',
                'delivered-policy' => '交付后开票，依据已交付数量而非已订购数量。',
            ],

            'images' => [
                'title' => '图片',
            ],

            'settings' => [
                'title' => '设置',

                'fields' => [
                    'type'      => '类型',
                    'reference' => '编号',
                    'barcode'   => '条码',
                    'category'  => '类别',
                    'company'   => '公司',
                ],
            ],

            'category-and-tags' => [
                'title' => '类别与标签',

                'fields' => [
                    'category' => '类别',
                    'tags'     => '标签',
                ],
            ],

            'pricing' => [
                'title' => '定价',

                'fields' => [
                    'price' => '价格',
                    'cost'  => '成本',
                ],
            ],

            'additional' => [
                'title' => '附加',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'        => '名称',
            'images'      => '图片',
            'type'        => '类型',
            'reference'   => '编号',
            'responsible' => '负责人',
            'barcode'     => '条码',
            'category'    => '类别',
            'company'     => '公司',
            'price'       => '价格',
            'cost'        => '成本',
            'tags'        => '标签',
            'deleted-at'  => '删除时间',
            'created-at'  => '创建时间',
            'updated-at'  => '更新时间',
        ],

        'groups' => [
            'type'       => '类型',
            'category'   => '类别',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'name'        => '名称',
            'type'        => '类型',
            'reference'   => '编号',
            'barcode'     => '条码',
            'category'    => '类别',
            'company'     => '公司',
            'price'       => '价格',
            'cost'        => '成本',
            'is-favorite' => '是否收藏',
            'weight'      => '重量',
            'volume'      => '体积',
            'tags'        => '标签',
            'responsible' => '负责人',
            'created-at'  => '创建时间',
            'updated-at'  => '更新时间',
            'creator'     => '创建人',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '产品已恢复',
                    'body'  => '产品已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '产品已删除',
                    'body'  => '产品已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '产品已强制删除',
                    'body'  => '产品已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '产品已恢复',
                    'body'  => '产品已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '产品已删除',
                    'body'  => '产品已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '产品已强制删除',
                    'body'  => '产品已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'name'             => '名称',
                    'name-placeholder' => '例如：T 恤',
                    'description'      => '描述',
                    'tags'             => '标签',
                ],
            ],

            'images' => [
                'title' => '图片',

                'entries' => [],
            ],

            'settings' => [
                'title' => '设置',

                'entries' => [
                    'type'      => '类型',
                    'reference' => '编号',
                    'barcode'   => '条码',
                    'category'  => '类别',
                    'company'   => '公司',
                ],
            ],

            'pricing' => [
                'title' => '定价',

                'entries' => [
                    'price' => '价格',
                    'cost'  => '成本',
                ],
            ],

            'inventory' => [
                'title' => '库存',

                'entries' => [],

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

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'created-at' => '创建时间',
                    'created-by' => '创建人',
                    'updated-at' => '更新时间',
                ],
            ],
        ],
    ],
];
