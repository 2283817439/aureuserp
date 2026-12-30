<?php

return [
    'title' => '分配',

    'model-label' => '分配',

    'navigation' => [
        'title' => '分配',
    ],

    'global-search' => [
        'employee'      => '员工',
        'time-off-type' => '休假类型',
        'date-from'     => '起始日期',
        'date-to'       => '截止日期',
    ],

    'form' => [
        'fields' => [
            'name'                => '名称',
            'name-placeholder'    => '休假类型（从有效期开始到有效期结束/无限制）',
            'time-off-type'       => '休假类型',
            'employee-name'       => '员工姓名',
            'allocation-type'     => '分配类型',
            'validity-period'     => '有效期',
            'date-from'           => '起始日期',
            'date-to'             => '截止日期',
            'date-to-placeholder' => '无限制',
            'allocation'          => '分配',
            'allocation-suffix'   => '天数',
            'reason'              => '原因',
        ],
    ],

    'table' => [
        'columns' => [
            'employee-name'   => '员工',
            'time-off-type'   => '休假类型',
            'amount'          => '金额',
            'allocation-type' => '分配类型',
            'status'          => '状态',
        ],

        'groups' => [
            'time-off-type'   => '休假类型',
            'employee-name'   => '员工姓名',
            'allocation-type' => '分配类型',
            'status'          => '状态',
            'start-date'      => '开始日期',
        ],

        'actions' => [
            'approve' => [
                'title' => [
                    'validate' => '验证',
                    'approve'  => '批准',
                ],
                'notification' => [
                    'title' => '分配已批准',
                    'body'  => '分配已成功批准。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '分配已删除',
                    'body'  => '分配已成功删除。',
                ],
            ],

            'refused' => [
                'title'        => '拒绝',
                'notification' => [
                    'title' => '分配已拒绝',
                    'body'  => '分配已成功拒绝。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '分配已删除',
                    'body'  => '分配已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'allocation-details' => [
                'title'   => '分配详情',
                'entries' => [
                    'name'                => '名称',
                    'time-off-type'       => '休假类型',
                    'allocation-type'     => '分配类型',
                ],
            ],

            'validity-period' => [
                'title'   => '有效期',
                'entries' => [
                    'date-from' => '起始日期',
                    'date-to'   => '截止日期',
                    'reason'    => '原因',
                ],
            ],
            'allocation-status' => [
                'title'   => '分配状态',
                'entries' => [
                    'date-to-placeholder' => '无限制',
                    'allocation'          => '天数',
                    'allocation-value'    => ':days 天',
                    'state'               => '状态',
                ],
            ],
        ],
    ],
];
