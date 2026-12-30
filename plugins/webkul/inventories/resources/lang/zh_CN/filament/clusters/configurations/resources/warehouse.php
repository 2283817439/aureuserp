<?php

return [
    'navigation' => [
        'title' => '仓库',
        'group' => '仓库管理',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'name'                    => '名称',
                    'name-placeholder'        => '例如 Central Warehouse',
                    'code'                    => '简称',
                    'code-placeholder'        => '例如 CW',
                    'code-hint-tooltip'       => '简称用作仓库的标识符。',
                    'company'                 => '公司',
                    'multi-warehouse-warning' => '创建新仓库将自动启用「存储库位」设置。',
                    'address'                 => '地址',
                ],
            ],

            'settings' => [
                'title'  => '设置',

                'fields' => [
                    'shipment-management'              => '发货管理',
                    'incoming-shipments'               => '入库货件',
                    'incoming-shipments-hint-tooltip'  => '默认入库路线',
                    'outgoing-shipments'               => '发货',
                    'outgoing-shipments-hint-tooltip'  => '默认出库路线',
                    'manufacture'                      => '生产制造',
                    'manufacture-hint-tooltip'         => '默认生产制造路线',
                    'resupply-management'              => '补货管理',
                    'resupply-management-hint-tooltip' => '系统将自动生成路线，从所选仓库为此仓库补货。',
                    'resupply-from'                    => '补货来源',
                ],
            ],

            'additional' => [
                'title'  => '附加信息',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'code'       => '简称',
            'company'    => '公司',
            'address'    => '地址',
            'deleted-at' => '删除时间',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'address'       => '地址',
            'company'       => '公司',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'filters' => [
            'company' => '公司',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '仓库已恢复',
                    'body'  => '仓库已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '仓库已删除',
                    'body'  => '仓库已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '仓库已强制删除',
                        'body'  => '仓库已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '仓库无法删除',
                        'body'  => '该仓库正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '仓库已恢复',
                    'body'  => '这些仓库已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '仓库已删除',
                    'body'  => '这些仓库已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '仓库已强制删除',
                        'body'  => '这些仓库已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '仓库无法删除',
                        'body'  => '这些仓库正在使用中，无法删除。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用信息',

                'entries' => [
                    'name'    => '仓库名称',
                    'code'    => '仓库代码',
                    'company' => '公司',
                    'address' => '地址',
                ],
            ],

            'settings' => [
                'title' => '设置',

                'entries' => [
                    'shipment-management' => '发货管理',
                    'incoming-shipments'  => '入库货件',
                    'outgoing-shipments'  => '发货',
                    'resupply-management' => '补货管理',
                    'resupply-from'       => '补货来源',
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
