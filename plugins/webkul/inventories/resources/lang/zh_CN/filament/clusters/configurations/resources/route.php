<?php

return [
    'navigation' => [
        'title' => '路线',
        'group' => '仓库管理',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'route'             => '路线',
                    'route-placeholder' => '例如：两步入库',
                    'company'           => '公司',
                ],
            ],

            'applicable-on' => [
                'title'       => '适用于',
                'description' => '选择可应用此路线的库位。',

                'fields' => [
                    'products'                        => '产品',
                    'products-hint-tooltip'           => '如果选中，该路线将可在产品上选择。',
                    'product-categories'              => '产品类别',
                    'product-categories-hint-tooltip' => '如果选中，该路线将可在产品类别上选择。',
                    'warehouses'                      => '仓库',
                    'warehouses-hint-tooltip'         => '当仓库分配给此路线时，该路线将被视为通过该仓库移动产品的默认路线。',
                    'packaging'                       => '包装',
                    'packaging-hint-tooltip'          => '如果选中，该路线将可在包装上选择。',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'route'      => '路线',
            'company'    => '公司',
            'deleted-at' => '删除时间',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'company'  => '公司',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '路线已更新',
                    'body'  => '路线已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '路线已恢复',
                    'body'  => '路线已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '路线已删除',
                    'body'  => '路线已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '路线已强制删除',
                        'body'  => '路线已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '路线无法删除',
                        'body'  => '该路线正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '路线已恢复',
                    'body'  => '这些路线已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '路线已删除',
                    'body'  => '这些路线已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '路线已强制删除',
                        'body'  => '这些路线已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '路线无法删除',
                        'body'  => '这些路线正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'entries' => [
                    'route'             => '路线',
                    'route-placeholder' => '例如：两步入库',
                    'company'           => '公司',
                ],
            ],

            'applicable-on' => [
                'title'       => '适用于',
                'description' => '选择可选择此路线的场所。',

                'entries' => [
                    'products'                        => '产品',
                    'products-hint-tooltip'           => '如果选中，该路线将可在产品上选择。',
                    'product-categories'              => '产品类别',
                    'product-categories-hint-tooltip' => '如果选中，该路线将可在产品类别上选择。',
                    'warehouses'                      => '仓库',
                    'warehouses-hint-tooltip'         => '当仓库分配给此路线时，该路线将被视为通过该仓库移动产品的默认路线。',
                    'packaging'                       => '包装',
                    'packaging-hint-tooltip'          => '如果选中，该路线将可在包装上选择。',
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
