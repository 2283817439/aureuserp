<?php

return [
    'navigation' => [
        'title' => '采购协议',
        'group' => '采购',
    ],

    'global-search' => [
        'vendor' => '供应商',
        'type'   => '类型',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'vendor'                => '供应商',
                    'valid-from'            => '生效起始日',
                    'valid-to'              => '生效截止日',
                    'buyer'                 => '买家',
                    'reference'             => '编号',
                    'reference-placeholder' => '例如：PO/123',
                    'agreement-type'        => '协议类型',
                    'company'               => '公司',
                    'currency'              => '货币',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title' => '产品',

                'columns' => [
                    'product'    => '产品',
                    'quantity'   => '数量',
                    'ordered'    => '已订购',
                    'uom'        => '计量单位',
                    'unit-price' => '单价',
                ],

                'fields' => [
                    'product'    => '产品',
                    'quantity'   => '数量',
                    'ordered'    => '已订购',
                    'uom'        => '计量单位',
                    'unit-price' => '单价',
                ],
            ],

            'additional' => [
                'title' => '附加信息',
            ],

            'terms' => [
                'title' => '条款和条件',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'agreement'      => '协议',
            'vendor'         => '供应商',
            'agreement-type' => '协议类型',
            'buyer'          => '买家',
            'company'        => '公司',
            'valid-from'     => '生效起始日',
            'valid-to'       => '生效截止日',
            'reference'      => '编号',
            'status'         => '状态',
        ],

        'groups' => [
            'agreement-type' => '协议类型',
            'vendor'         => '供应商',
            'state'          => '状态',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
        ],

        'filters' => [
            'agreement'      => '协议',
            'vendor'         => '供应商',
            'agreement-type' => '协议类型',
            'buyer'          => '买家',
            'company'        => '公司',
            'valid-from'     => '生效起始日',
            'valid-to'       => '生效截止日',
            'reference'      => '编号',
            'status'         => '状态',
            'created-at'     => '创建时间',
            'updated-at'     => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '采购协议已删除',
                    'body'  => '采购协议已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '采购协议已恢复',
                    'body'  => '采购协议已成功恢复。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '采购协议已永久删除',
                        'body'  => '采购协议已成功永久删除。',
                    ],

                    'error' => [
                        'title' => '采购协议无法删除',
                        'body'  => '该采购协议正在使用中，无法删除。',
                    ],

                    'warning' => [
                        'title' => '采购协议无法删除',
                        'body'  => '只有草稿或已取消状态的采购协议才能删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '采购协议已删除',
                    'body'  => '这些采购协议已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '采购协议已恢复',
                    'body'  => '这些采购协议已成功恢复。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '采购协议已永久删除',
                        'body'  => '这些采购协议已成功永久删除。',
                    ],

                    'error' => [
                        'title' => '采购协议无法删除',
                        'body'  => '这些采购协议正在使用中，无法删除。',
                    ],

                    'warning' => [
                        'title' => '采购协议无法删除',
                        'body'  => '只有草稿或已取消状态的采购协议才能删除。',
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
                    'vendor'                => '供应商',
                    'valid-from'            => '生效起始日',
                    'valid-to'              => '生效截止日',
                    'buyer'                 => '买家',
                    'reference'             => '编号',
                    'reference-placeholder' => '例如：PO/123',
                    'agreement-type'        => '协议类型',
                    'company'               => '公司',
                    'currency'              => '货币',
                ],
            ],

            'metadata' => [
                'title' => '元数据',

                'entries' => [
                    'created-at' => '创建时间',
                    'created-by' => '创建人',
                    'updated-at' => '更新时间',
                ],
            ],
        ],

        'tabs' => [
            'products' => [
                'title' => '产品',

                'entries' => [
                    'product'    => '产品',
                    'quantity'   => '数量',
                    'ordered'    => '已订购',
                    'uom'        => '计量单位',
                    'unit-price' => '单价',
                ],
            ],

            'additional' => [
                'title' => '附加信息',
            ],

            'terms' => [
                'title' => '条款和条件',
            ],
        ],
    ],
];
