<?php

return [
    'global-search' => [
        'reference' => '编号',
        'barcode'   => '条码',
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
                ],
            ],

            'images' => [
                'title' => '图片',
            ],

            'inventory' => [
                'title' => '库存',

                'fields' => [],

                'fieldsets' => [
                    'logistics' => [
                        'title' => '物流',

                        'fields' => [
                            'weight' => '重量',
                            'volume' => '体积',
                        ],
                    ],
                ],
            ],

            'settings' => [
                'title' => '设置',

                'fields' => [
                    'type'                => '类型',
                    'reference'           => '编号',
                    'barcode'             => '条码',
                    'category'            => '类别',
                    'company'             => '公司',
                    'company-placeholder' => '全部公司',
                ],
            ],

            'pricing' => [
                'title' => '定价',

                'fields' => [
                    'price'           => '价格',
                    'cost'            => '成本',
                    'uom-placeholder' => '计量单位',
                ],
            ],

            'additional' => [
                'title' => '附加',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'favorite'            => '收藏',
            'name'                => '名称',
            'variants'            => '变体',
            'images'              => '图片',
            'type'                => '类型',
            'reference'           => '编号',
            'responsible'         => '负责人',
            'barcode'             => '条码',
            'category'            => '类别',
            'company'             => '公司',
            'company-placeholder' => '全部公司',
            'price'               => '价格',
            'cost'                => '成本',
            'on-hand'             => '现有库存',
            'tags'                => '标签',
            'deleted-at'          => '删除时间',
            'created-at'          => '创建时间',
            'updated-at'          => '更新时间',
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
                    'success' => [
                        'title' => '产品已强制删除',
                        'body'  => '产品已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '产品无法删除',
                        'body'  => '该产品正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'print' => [
                'label' => '打印标签',

                'form' => [
                    'fields' => [
                        'quantity' => '标签数量',
                        'format'   => '格式',

                        'format-options' => [
                            'dymo'       => 'Dymo',
                            '2x7_price'  => '2x7 带价格',
                            '4x7_price'  => '4x7 带价格',
                            '4x12'       => '4x12',
                            '4x12_price' => '4x12 带价格',
                        ],
                    ],
                ],
            ],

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
                    'success' => [
                        'title' => '产品已强制删除',
                        'body'  => '产品已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '产品无法删除',
                        'body'  => '这些产品正在使用中，无法删除。',
                    ],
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

                'fieldsets' => [
                    'logistics' => [
                        'title' => '物流',

                        'entries' => [
                            'weight' => '重量',
                            'volume' => '体积',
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
