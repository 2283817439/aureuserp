<?php

return [
    'navigation' => [
        'title' => '批次 / 序列号',
        'group' => '库存',
    ],

    'global-search' => [
        'ref'     => '编号',
        'product' => '产品',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'                   => '名称',
                    'name-placeholder'       => '例如 LOT/0001/20121',
                    'product'                => '产品',
                    'product-hint-tooltip'   => '与此批次/序列号关联的产品。如果已经移动过，则无法更改。',
                    'company'                => '公司',
                    'reference'              => '编号',
                    'reference-hint-tooltip' => '内部编号（如与制造商的批次/序列号不同）。',
                    'description'            => '描述',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'product'      => '产品',
            'on-hand-qty'  => '现有数量',
            'reference'    => '内部编号',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'product'        => '产品',
            'location'       => '库位',
            'created-at'     => '创建时间',
        ],

        'filters' => [
            'product'  => '产品',
            'location' => '库位',
            'creator'  => '创建人',
            'company'  => '公司',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '批次已删除',
                        'body'  => '批次已成功删除。',
                    ],

                    'error' => [
                        'title' => '批次无法删除',
                        'body'  => '该批次正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'print' => [
                'label' => '打印条码',
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '批次已删除',
                        'body'  => '批次已成功删除。',
                    ],

                    'error' => [
                        'title' => '批次无法删除',
                        'body'  => '批次因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '批次/序列号详情',

                'entries' => [
                    'name'        => '批次名称',
                    'product'     => '产品',
                    'reference'   => '编号',
                    'description' => '描述',
                    'on-hand-qty' => '现有数量',
                    'company'     => '公司',
                    'created-at'  => '创建时间',
                    'updated-at'  => '最后更新',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'created-by'   => '创建人',
                    'created-at'   => '创建时间',
                    'last-updated' => '最后更新',
                ],
            ],
        ],
    ],
];
