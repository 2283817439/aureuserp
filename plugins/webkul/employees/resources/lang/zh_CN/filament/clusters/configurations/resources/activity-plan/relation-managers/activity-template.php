<?php

return [
    'form' => [
        'sections' => [
            'activity-details' => [
                'title' => '活动详情',

                'fields' => [
                    'activity-type' => '活动类型',
                    'summary'       => '摘要',
                    'note'          => '备注',
                ],
            ],

            'assignment' => [
                'title' => '指派',

                'fields' => [
                    'assignment' => '指派',
                    'assignee'   => '受派人',
                ],
            ],

            'delay-information' => [
                'title' => '延迟信息',

                'fields' => [
                    'delay-count'            => '延迟次数',
                    'delay-unit'             => '延迟单位',
                    'delay-from'             => '延迟起算',
                    'delay-from-helper-text' => '延迟计算来源',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'activity-type' => '活动类型',
            'summary'       => '摘要',
            'assignment'    => '指派',
            'assigned-to'   => '指派给',
            'interval'      => '间隔',
            'delay-unit'    => '延迟单位',
            'delay-from'    => '延迟起算',
            'created-by'    => '创建人',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'groups' => [
            'activity-type' => '活动类型',
            'assignment'    => '指派',
            'assigned-to'   => '指派给',
            'interval'      => '间隔',
            'delay-unit'    => '延迟单位',
            'delay-from'    => '延迟起算',
            'created-by'    => '创建人',
            'created-at'    => '创建时间',
            'updated-at'    => '更新时间',
        ],

        'filters' => [
            'activity-type'   => '活动类型',
            'activity-status' => '活动状态',
            'has-delay'       => '存在延迟',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '活动模板已更新',
                    'body'  => '活动模板已成功更新。',
                ],
            ],

            'create' => [
                'notification' => [
                    'title' => '活动模板已创建',
                    'body'  => '活动模板已成功创建。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '活动模板已删除',
                    'body'  => '活动模板已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '活动模板已删除',
                    'body'  => '活动模板已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'activity-details' => [
                'title' => '活动详情',

                'entries' => [
                    'activity-type' => '活动类型',
                    'summary'       => '摘要',
                ],
            ],

            'assignment' => [
                'title' => '指派',

                'entries' => [
                    'assignment' => '指派',
                    'assignee'   => '受派人',
                ],
            ],

            'delay-information' => [
                'title' => '延迟信息',

                'entries' => [
                    'delay-count'            => '延迟次数',
                    'delay-unit'             => '延迟单位',
                    'delay-from'             => '延迟起算',
                    'delay-from-helper-text' => '延迟计算来源',
                ],
            ],
        ],

        'note' => '备注',
    ],
];
