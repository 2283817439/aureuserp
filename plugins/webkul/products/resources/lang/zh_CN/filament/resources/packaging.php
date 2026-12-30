<?php

return [
    'form' => [
        'name'    => '名称',
        'barcode' => '条码',
        'product' => '产品',
        'routes'  => '路线',
        'qty'     => '数量',
        'company' => '公司',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'product'    => '产品',
            'routes'     => '路线',
            'qty'        => '数量',
            'company'    => '公司',
            'barcode'    => '条码',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'product'    => '产品',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'product' => '产品',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '包装更新',
                    'body'  => '包装已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '包装已删除',
                        'body'  => '包装已成功删除。',
                    ],

                    'error' => [
                        'title' => '包装无法删除',
                        'body'  => '该包装正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'print' => [
                'label' => '打印',
            ],

            'delete' => [
                'notification' => [
                    'success' => [
                        'title' => '包装已删除',
                        'body'  => '这些包装已成功删除。',
                    ],

                    'error' => [
                        'title' => '包装无法删除',
                        'body'  => '这些包装正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'label' => '新建包装',

                'notification' => [
                    'title' => '包装已创建',
                    'body'  => '包装已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name'    => '包裹名称',
                    'barcode' => '条码',
                    'product' => '产品',
                    'qty'     => '数量',
                ],
            ],

            'organization' => [
                'title' => '组织详情',

                'entries' => [
                    'company'    => '公司',
                    'creator'    => '创建人',
                    'created_at' => '创建时间',
                    'updated_at' => '最后更新时间',
                ],
            ],
        ],
    ],
];
