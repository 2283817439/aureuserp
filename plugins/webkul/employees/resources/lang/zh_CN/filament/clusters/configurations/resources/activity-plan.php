<?php

return [
    'navigation' => [
        'title' => '活动计划',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用信息',
                'fields' => [
                    'name'       => '名称',
                    'status'     => '状态',
                    'department' => '部门',
                    'company'    => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'status'     => '状态',
            'department' => '部门',
            'company'    => '公司',
            'manager'    => '经理',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'name'           => '名称',
            'plugin'         => '插件',
            'activity-types' => '活动类型',
            'company'        => '公司',
            'department'     => '部门',
            'is-active'      => '状态',
            'updated-at'     => '更新时间',
            'created-at'     => '创建时间',
        ],

        'groups' => [
            'status'     => '状态',
            'name'       => '名称',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '活动计划已恢复',
                    'body'  => '活动计划已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动计划已删除',
                    'body'  => '活动计划已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '活动计划已强制删除',
                    'body'  => '活动计划已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '活动计划已恢复',
                    'body'  => '活动计划已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动计划已删除',
                    'body'  => '活动计划已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '活动计划已强制删除',
                    'body'  => '活动计划已成功强制删除。',
                ],
            ],
        ],

        'activity-plan' => [
            'create' => [
                'notification' => [
                    'title' => '活动计划已创建',
                    'body'  => '活动计划已成功创建。',
                ],
            ],
        ],

        'empty-state' => [
            'create' => [
                'notification' => [
                    'title' => '活动计划已创建',
                    'body'  => '活动计划已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title'   => '通用信息',
                'entries' => [
                    'name'       => '名称',
                    'status'     => '状态',
                    'department' => '部门',
                    'manager'    => '经理',
                    'company'    => '公司',
                ],
            ],
        ],
    ],
];
