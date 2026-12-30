<?php

return [
    'navigation' => [
        'title' => '工作中心',
        'group' => '配置',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'name'                     => '名称',
                    'name-placeholder'         => '例如 Assembly Line 1',
                    'code'                     => '代码',
                    'code-placeholder'         => '例如 AL1',
                    'working-state'            => '在职状态',
                    'color'                    => '颜色',
                    'tags'                     => '标签',
                    'alternative-work-centers' => '备选工作中心',
                    'company'                  => '公司',
                    'calendar'                 => '工作时间',
                ],
            ],

            'information' => [
                'title'     => '通用信息',
                'fieldsets' => [
                    'production-information' => '生产信息',
                    'costing-information'    => '成本信息',
                ],
                'fields' => [
                    'default-capacity' => '默认容量',
                    'time-efficiency'  => '时间效率',
                    'oee-target'       => 'OEE 目标',
                    'costs-per-hour'   => '每小时成本',
                    'cost-suffix'      => '每小时',
                    'setup-time'       => '设置时间',
                    'cleanup-time'     => '清理时间',
                    'time-suffix'      => '分钟',
                ],
            ],

            'description' => [
                'title'  => '描述',
                'fields' => [
                    'note'             => '描述',
                    'note-placeholder' => '工作中心描述...',
                ],
            ],

            'specific-capacity' => [
                'title'  => '特定容量',
                'fields' => [
                    'records' => '特定容量',
                ],
                'columns' => [
                    'product'      => '产品',
                    'product-uom'  => '计量单位',
                    'capacity'     => '产能',
                    'setup-time'   => '设置时间',
                    'cleanup-time' => '清理时间',
                ],
                'actions' => [
                    'add' => '添加一行',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'             => '名称',
            'code'             => '代码',
            'company'          => '公司',
            'calendar'         => '工作时间',
            'working-state'    => '在职状态',
            'default-capacity' => '产能',
            'time-efficiency'  => '效率',
            'costs-per-hour'   => '每小时成本',
            'deleted-at'       => '删除时间',
            'created-at'       => '创建时间',
            'updated-at'       => '更新时间',
        ],

        'groups' => [
            'company' => '公司',
        ],

        'filters' => [
            'company'       => '公司',
            'working-state' => '在职状态',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '工作中心已恢复',
                    'body'  => '工作中心已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '工作中心已归档',
                    'body'  => '工作中心已成功归档。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '工作中心已删除',
                        'body'  => '工作中心已永久删除。',
                    ],

                    'error' => [
                        'title' => '工作中心无法删除',
                        'body'  => '该工作中心正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '工作中心已恢复',
                    'body'  => '所选工作中心已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '工作中心已归档',
                    'body'  => '所选工作中心已成功归档。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '工作中心已删除',
                        'body'  => '所选工作中心已永久删除。',
                    ],

                    'error' => [
                        'title' => '工作中心无法删除',
                        'body'  => '一个或多个所选工作中心正在使用中。',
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
                    'name'                     => '工作中心名称',
                    'code'                     => '代码',
                    'working-state'            => '在职状态',
                    'tags'                     => '标签',
                    'alternative-work-centers' => '备选工作中心',
                    'company'                  => '公司',
                    'calendar'                 => '工作时间',
                ],
            ],

            'information' => [
                'title'     => '通用信息',
                'fieldsets' => [
                    'production-information' => '生产信息',
                    'costing-information'    => '成本信息',
                ],

                'entries' => [
                    'default-capacity' => '默认容量',
                    'time-efficiency'  => '时间效率',
                    'oee-target'       => 'OEE 目标',
                    'costs-per-hour'   => '每小时成本',
                    'cost-suffix'      => '每个工作中心',
                    'setup-time'       => '设置时间',
                    'cleanup-time'     => '清理时间',
                    'time-suffix'      => '分钟',
                ],
            ],

            'description' => [
                'title'   => '描述',
                'entries' => [
                    'note' => '描述',
                ],
            ],

            'specific-capacity' => [
                'title'   => '特定产能',
                'columns' => [
                    'product'      => '产品',
                    'product-uom'  => '计量单位',
                    'capacity'     => '产能',
                    'setup-time'   => '设置时间',
                    'cleanup-time' => '清理时间',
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
