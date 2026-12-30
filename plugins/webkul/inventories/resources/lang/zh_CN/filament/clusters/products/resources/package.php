<?php

return [
    'navigation' => [
        'title' => '包装',
        'group' => '库存',
    ],

    'global-search' => [
        'name'         => '名称',
        'package-type' => '包装类型',
        'location'     => '库位',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'name'             => '名称',
                    'name-placeholder' => '例如 PACK007',
                    'package-type'     => '包装类型',
                    'pack-date'        => '打包日期',
                    'location'         => '库位',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'package-type' => '包装类型',
            'location'     => '库位',
            'company'      => '公司',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'package-type'   => '包装类型',
            'location'       => '库位',
            'created-at'     => '创建时间',
        ],

        'filters' => [
            'package-type' => '包装类型',
            'location'     => '库位',
            'creator'      => '创建人',
            'company'      => '公司',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '包裹已删除',
                        'body'  => '包裹已成功删除。',
                    ],

                    'error' => [
                        'title' => '包裹无法删除',
                        'body'  => '该包裹正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'print-without-content' => [
                'label' => '打印条码',
            ],

            'print-with-content' => [
                'label' => '打印带内容的条码',
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '包裹已删除',
                        'body'  => '这些包裹已成功删除。',
                    ],

                    'error' => [
                        'title' => '包裹无法删除',
                        'body'  => '这些包裹正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '包裹详情',

                'entries' => [
                    'name'         => '包裹名称',
                    'package-type' => '包装类型',
                    'pack-date'    => '打包日期',
                    'location'     => '库位',
                    'company'      => '公司',
                    'created-at'   => '创建时间',
                    'updated-at'   => '最后更新',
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
