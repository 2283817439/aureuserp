<?php

return [
    'title'      => '休假类型',
    'navigation' => [
        'title' => '休假类型',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title'  => '通用信息',
                'fields' => [
                    'name'                => '标题',
                    'approval'            => '审批',
                    'requires-allocation' => '需要分配',
                    'employee-requests'   => '员工申请',
                    'display-option'      => '显示选项',
                ],
            ],
            'display-option' => [
                'title'  => '显示选项',
                'fields' => [
                    'color' => '颜色',
                ],
            ],
            'configuration' => [
                'title' => '配置',

                'fields' => [
                    'notified-time-off-officers'          => '已通知的休假审批人',
                    'take-time-off-in'                    => '休假单位',
                    'public-holiday-included'             => '包含公共假期',
                    'allow-to-attach-supporting-document' => '允许附加证明文件',
                    'show-on-dashboard'                   => '在仪表盘上显示',
                    'allow-negative-cap'                  => '允许负上限',
                    'kind-off-time'                       => '时间类型',
                    'max-negative-cap'                    => '最大负值上限',
                    'kind-of-time'                        => '休假类型',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'                      => '名称',
            'company-name'              => '公司',
            'color'                     => '颜色',
            'notified-time-officers'    => '已通知的考勤专员',
            'time-off-approval'         => '休假审批',
            'requires-allocation'       => '需要分配',
            'allocation-approval'       => '分配审批',
            'employee-request'          => '员工申请',
        ],

        'filters' => [
            'name'                => '名称',
            'company-name'        => '公司',
            'time-off-approval'   => '休假审批',
            'requires-allocation' => '需要分配',
            'time-type'           => '时间类型',
            'request-unit'        => '申请单位',
            'created-by'          => '创建人',
            'employee-request'    => '员工申请',
            'created-at'          => '创建时间',
            'updated-at'          => '更新时间',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '休假类型已删除',
                    'body'  => '休假类型已成功删除。',
                ],
            ],
            'restore' => [
                'notification' => [
                    'title' => '休假类型已恢复',
                    'body'  => '休假类型已成功恢复。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '休假类型已恢复',
                    'body'  => '休假类型已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '休假类型已删除',
                    'body'  => '休假类型已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '休假类型已强制删除',
                        'body'  => '休假类型已成功强制删除。',
                    ],
                    'error' => [
                        'title' => '休假类型无法删除',
                        'body'  => '休假类型因正在使用中而无法删除。',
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
                    'name'                => '标题',
                    'approval'            => '审批',
                    'requires-allocation' => '需要分配',
                    'employee-requests'   => '员工申请',
                    'display-option'      => '显示选项',
                ],
            ],
            'display-option' => [
                'title'   => '显示选项',
                'entries' => [
                    'color' => '颜色',
                ],
            ],
            'configuration' => [
                'title' => '配置',

                'entries' => [
                    'notified-time-off-officers'          => '已通知的休假审批人',
                    'take-time-off-in'                    => '休假单位',
                    'public-holiday-included'             => '包含公共假期',
                    'allow-to-attach-supporting-document' => '允许附加证明文件',
                    'show-on-dashboard'                   => '在仪表盘上显示',
                    'kind-off-time'                       => '时间类型',
                    'max-negative-cap'                    => '最大负值上限',
                    'kind-of-time'                        => '休假类型',
                ],
            ],
        ],
    ],
];
