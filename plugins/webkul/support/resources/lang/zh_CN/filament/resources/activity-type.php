<?php

return [
    'title' => '部门',

    'navigation' => [
        'title' => '部门',
        'group' => '员工',
    ],

    'form' => [
        'sections' => [
            'activity-type-details' => [
                'title' => '通用信息',

                'fields' => [
                    'name'                => '活动类型',
                    'name-tooltip'        => '输入正式的活动类型名称',
                    'action'              => '操作',
                    'default-user'        => '默认用户',
                    'summary'             => '摘要',
                    'note'                => '备注',
                ],
            ],

            'delay-information' => [
                'title' => '延迟信息',

                'fields' => [
                    'delay-count'            => '延迟次数',
                    'delay-unit'             => '延迟单位',
                    'delay-form'             => '延期申请表',
                    'delay-form-helper-text' => '延迟计算来源',
                ],
            ],

            'advanced-information' => [
                'title' => '高级信息',

                'fields' => [
                    'icon'                => '图标',
                    'decoration-type'     => '装饰类型',
                    'chaining-type'       => '链式类型',
                    'suggest'             => '建议',
                    'trigger'             => '触发器',
                ],
            ],

            'status-and-configuration-information' => [
                'title' => '状态与配置',

                'fields' => [
                    'status'               => '状态',
                    'keep-done-activities' => '保留已完成活动',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '活动类型',
            'summary'    => '摘要',
            'planned-in' => '计划入库',
            'type'       => '类型',
            'action'     => '操作',
            'status'     => '状态',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'groups' => [
            'name'             => '名称',
            'action-category'  => '操作类别',
            'status'           => '状态',
            'delay-count'      => '延迟次数',
            'delay-unit'       => '延迟单位',
            'delay-source'     => '延迟来源',
            'associated-model' => '关联模型',
            'chaining-type'    => '链式类型',
            'decoration-type'  => '装饰类型',
            'default-user'     => '默认用户',
            'creation-date'    => '创建日期',
            'last-update'      => '上次更新',
        ],

        'filters' => [
            'action'    => '操作',
            'status'    => '状态',
            'has-delay' => '存在延迟',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '活动类型已恢复',
                    'body'  => '活动类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动类型已删除',
                    'body'  => '活动类型已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '活动类型已强制删除',
                        'body'  => '活动类型已成功强制删除。',
                    ],
                    'error' => [
                        'title' => '活动类型无法删除',
                        'body'  => '活动类型因正在使用中而无法删除。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '活动类型已恢复',
                    'body'  => '活动类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动类型已删除',
                    'body'  => '活动类型已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '活动类型已强制删除',
                    'body'  => '活动类型已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'activity-type-details' => [
                'title' => '通用信息',

                'entries' => [
                    'name'                => '活动类型',
                    'name-tooltip'        => '输入正式的活动类型名称',
                    'action'              => '操作',
                    'default-user'        => '默认用户',
                    'plugin'              => '插件',
                    'summary'             => '摘要',
                    'note'                => '备注',
                ],
            ],

            'delay-information' => [
                'title' => '延迟信息',

                'entries' => [
                    'delay-count'            => '延迟次数',
                    'delay-unit'             => '延迟单位',
                    'delay-form'             => '延期申请表',
                    'delay-form-helper-text' => '延迟计算来源',
                ],
            ],

            'advanced-information' => [
                'title' => '高级信息',

                'entries' => [
                    'icon'                => '图标',
                    'decoration-type'     => '装饰类型',
                    'chaining-type'       => '链式类型',
                    'suggest'             => '建议',
                    'trigger'             => '触发器',
                ],
            ],

            'status-and-configuration-information' => [
                'title' => '状态与配置',

                'entries' => [
                    'status'               => '状态',
                    'keep-done-activities' => '保留已完成活动',
                ],
            ],
        ],
    ],
];
