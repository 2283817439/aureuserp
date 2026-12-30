<?php

return [
    'navigation' => [
        'title' => '报废',
        'group' => '调整',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'product'              => '产品',
                    'package'              => '包装',
                    'quantity'             => '数量',
                    'unit'                 => '计量单位',
                    'lot'                  => '批次/序列号',
                    'tags'                 => '标签',
                    'name'                 => '名称',
                    'color'                => '颜色',
                    'owner'                => '所有者',
                    'source-location'      => '源库位',
                    'destination-location' => '报废库位',
                    'source-document'      => '源单据',
                    'company'              => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'date'            => '日期',
            'reference'       => '编号',
            'product'         => '产品',
            'package'         => '包装',
            'quantity'        => '数量',
            'uom'             => '计量单位',
            'source-location' => '源库位',
            'scrap-location'  => '报废库位',
            'unit'            => '计量单位',
            'lot'             => '批次/序列号',
            'tags'            => '标签',
            'state'           => '状态',
        ],

        'groups' => [
            'product'              => '产品',
            'source-location'      => '源库位',
            'destination-location' => '报废库位',
        ],

        'filters' => [
            'source-location'      => '源库位',
            'destination-location' => '报废库位',
            'product'              => '产品',
            'state'                => '状态',
            'product-category'     => '产品类别',
            'uom'                  => '计量单位',
            'lot'                  => '批次/序列号',
            'package'              => '包装',
            'tags'                 => '标签',
            'company'              => '公司',
            'quantity'             => '数量',
            'creator'              => '创建人',
            'closed-at'            => '关闭时间',
            'created-at'           => '创建时间',
            'updated-at'           => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '报废已删除',
                        'body'  => '报废已成功删除。',
                    ],

                    'error' => [
                        'title' => '报废无法删除',
                        'body'  => '该报废正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '报废已删除',
                        'body'  => '所选报废已成功删除。',
                    ],

                    'error' => [
                        'title' => '报废无法删除',
                        'body'  => '这些报废正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '报废详情',

                'entries' => [
                    'product'              => '产品',
                    'quantity'             => '数量',
                    'lot'                  => '批次',
                    'tags'                 => '标签',
                    'package'              => '包装',
                    'owner'                => '所有者',
                    'source-location'      => '源库位',
                    'destination-location' => '报废库位',
                    'source-document'      => '源单据',
                    'company'              => '公司',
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
