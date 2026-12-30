<?php

return [
    'navigation' => [
        'title' => '作业',
        'group' => '配置',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用',
                'fields' => [
                    'name'              => '操作',
                    'name-placeholder'  => '例如 Cutting',
                    'bill-of-material'  => '物料清单',
                    'work-center'       => '工作中心',
                    'apply-on-variants' => '应用于变体',
                    'company'           => '公司',
                    'blocked-by'        => '被以下项阻拦',
                ],
            ],
            'settings' => [
                'title'  => '设置',
                'fields' => [
                    'time-mode'                  => '时长计算方式',
                    'time-mode-batch'            => '基于',
                    'time-mode-batch-prefix'     => '最后',
                    'time-mode-batch-suffix'     => '工单',
                    'manual-cycle-time'          => '默认时长',
                    'manual-cycle-time-suffix'   => '分钟',
                ],
            ],
            'worksheet' => [
                'title'  => '工作表',
                'fields' => [
                    'worksheet'                => '工作表',
                    'pdf'                      => 'PDF',
                    'google-slide'             => 'Google 幻灯片',
                    'google-slide-placeholder' => 'Google 幻灯片链接',
                    'description'              => '描述',
                    'description-placeholder'  => '作业描述...',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'              => '操作',
            'bill-of-material'  => '物料清单',
            'work-center'       => '工作中心',
            'time-mode'         => '时长计算方式',
            'manual-cycle-time' => '默认时长',
            'worksheet-type'    => '工作表',
            'deleted-at'        => '删除时间',
            'created-at'        => '创建时间',
            'updated-at'        => '更新时间',
        ],
        'filters' => [
            'work-center'    => '工作中心',
            'time-mode'      => '时长计算方式',
            'worksheet-type' => '工作表',
        ],
        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '作业已恢复',
                    'body'  => '作业已成功恢复。',
                ],
            ],
            'delete' => [
                'notification' => [
                    'title' => '作业已归档',
                    'body'  => '作业已成功归档。',
                ],
            ],
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '作业已删除',
                        'body'  => '作业已永久删除。',
                    ],
                    'error' => [
                        'title' => '作业无法删除',
                        'body'  => '作业因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],
        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '作业已恢复',
                    'body'  => '所选工序已成功恢复。',
                ],
            ],
            'delete' => [
                'notification' => [
                    'title' => '作业已归档',
                    'body'  => '所选工序已成功归档。',
                ],
            ],
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '作业已删除',
                        'body'  => '所选工序已永久删除。',
                    ],
                    'error' => [
                        'title' => '作业无法删除',
                        'body'  => '一个或多个所选作业正在使用中。',
                    ],
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'name'              => '操作',
                    'bill-of-material'  => '物料清单',
                    'work-center'       => '工作中心',
                    'apply-on-variants' => '应用于变体',
                    'company'           => '公司',
                ],
            ],
            'settings' => [
                'title'   => '设置',
                'entries' => [
                    'time-mode'                => '时长计算方式',
                    'time-mode-batch'          => '基于',
                    'manual-cycle-time'        => '默认时长',
                    'manual-cycle-time-suffix' => '分钟',
                ],
            ],
            'worksheet' => [
                'title'   => '工作表',
                'entries' => [
                    'worksheet'    => '工作表',
                    'pdf'          => 'PDF',
                    'google-slide' => 'Google 幻灯片',
                    'description'  => '描述',
                ],
            ],
            'record-information' => [
                'title'   => '记录信息',
                'entries' => [
                    'created-by'   => '创建人',
                    'created-at'   => '创建时间',
                    'last-updated' => '最后更新',
                ],
            ],
        ],
    ],
];
