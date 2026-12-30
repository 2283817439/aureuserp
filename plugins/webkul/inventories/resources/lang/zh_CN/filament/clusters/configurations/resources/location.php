<?php

return [
    'navigation' => [
        'title' => '库位',
        'group' => '仓库管理',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',

                'fields' => [
                    'location'                     => '库位',
                    'location-placeholder'         => '例如：备用库存',
                    'parent-location'              => '上级库位',
                    'parent-location-hint-tooltip' => '包含此库位的主库位。例如，「发货区」是「1 号门」上级库位的一部分。',
                    'external-notes'               => '外部备注',
                ],
            ],

            'settings' => [
                'title'  => '设置',

                'fields' => [
                    'location-type'                 => '库位类型',
                    'company'                       => '公司',
                    'storage-category'              => '存储类别',
                    'is-scrap'                      => '是报废库位吗？',
                    'is-scrap-hint-tooltip'         => '勾选此复选框，将此库位指定为存放报废或损坏货物的库位。',
                    'is-dock'                       => '是码头库位吗？',
                    'is-dock-hint-tooltip'          => '勾选此复选框，将此库位指定为存放待发货货物的库位。',
                    'is-replenish'                  => '是补货库位吗？',
                    'is-replenish-hint-tooltip'     => '启用此功能以获取该库位补货所需的全部数量。',
                    'logistics'                     => '物流',
                    'removal-strategy'              => '出库策略',
                    'removal-strategy-hint-tooltip' => '指定用于确定拣货确切货架、批次和库位的默认方法。此方法可在产品类别层面强制执行，未在此设置时回退到上级库位。',
                    'cyclic-counting'               => '周期盘点',
                    'inventory-frequency'           => '盘点频率',
                    'last-inventory'                => '上次盘点',
                    'last-inventory-hint-tooltip'   => '该库位上次盘点的日期。',
                    'next-expected'                 => '下次预计',
                    'next-expected-hint-tooltip'    => '根据周期计划确定的下一次计划盘点日期。',
                ],
            ],

            'additional' => [
                'title'  => '附加信息',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'location'         => '库位',
            'type'             => '类型',
            'storage-category' => '存储类别',
            'company'          => '公司',
            'deleted-at'       => '删除时间',
            'created-at'       => '创建时间',
            'updated-at'       => '更新时间',
        ],

        'groups' => [
            'warehouse'       => '仓库',
            'type'            => '类型',
            'created-at'      => '创建时间',
            'updated-at'      => '更新时间',
        ],

        'filters' => [
            'location' => '库位',
            'type'     => '类型',
            'company'  => '公司',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '库位已更新',
                    'body'  => '库位已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '库位已恢复',
                    'body'  => '库位已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '库位已删除',
                    'body'  => '库位已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '库位已强制删除',
                        'body'  => '库位已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '库位无法删除',
                        'body'  => '库位因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'print' => [
                'label' => '打印条码',
            ],

            'restore' => [
                'notification' => [
                    'title' => '库位已恢复',
                    'body'  => '库位已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '库位已删除',
                    'body'  => '库位已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '库位已强制删除',
                        'body'  => '库位已成功强制删除。',
                    ],

                    'error' => [
                        'title' => '库位无法删除',
                        'body'  => '库位因正在使用中而无法删除。',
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
                    'location'                     => '库位',
                    'location-placeholder'         => '例如：备用库存',
                    'parent-location'              => '上级库位',
                    'parent-location-hint-tooltip' => '包含此库位的主库位。例如，「发货区」是「1 号门」上级库位的一部分。',
                    'external-notes'               => '外部备注',
                ],
            ],

            'settings' => [
                'title'  => '设置',

                'entries' => [
                    'location-type'                 => '库位类型',
                    'company'                       => '公司',
                    'storage-category'              => '存储类别',
                    'is-scrap'                      => '是报废库位吗？',
                    'is-scrap-hint-tooltip'         => '勾选此复选框，将此库位指定为存放报废或损坏货物的库位。',
                    'is-dock'                       => '是码头库位吗？',
                    'is-dock-hint-tooltip'          => '勾选此复选框，将此库位指定为存放待发货货物的库位。',
                    'is-replenish'                  => '是补货库位吗？',
                    'is-replenish-hint-tooltip'     => '启用此功能以获取该库位补货所需的全部数量。',
                    'logistics'                     => '物流',
                    'removal-strategy'              => '出库策略',
                    'removal-strategy-hint-tooltip' => '指定用于确定拣货确切货架、批次和库位的默认方法。此方法可在产品类别层面强制执行，未在此设置时回退到上级库位。',
                    'cyclic-counting'               => '周期盘点',
                    'inventory-frequency'           => '盘点频率',
                    'last-inventory'                => '上次盘点',
                    'last-inventory-hint-tooltip'   => '该库位上次盘点的日期。',
                    'next-expected'                 => '下次预计',
                    'next-expected-hint-tooltip'    => '根据周期计划确定的下一次计划盘点日期。',
                ],
            ],

            'additional' => [
                'title'  => '附加信息',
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
