<?php

return [
    'navigation' => [
        'group' => '维护',
        'title' => '维护请求',
    ],

    'form' => [
        'sections' => [
            'request' => [
                'title'  => '申请',
                'fields' => [
                    'name'                      => '申请',
                    'name-placeholder'          => '例如 Screen not working',
                    'equipment'                 => '设备',
                    'category'                  => '类别',
                    'requested-at'              => '请求日期',
                    'requested-at-hint-tooltip' => '报告维护申请的日期。',
                    'closed-at'                 => '关闭日期',
                    'maintenance-type'          => '维护类型',
                    'recurrent'                 => '周期性',
                    'repeat-every'              => '重复间隔',
                    'maintenance-type-options'  => [
                        'corrective' => '纠正性',
                        'preventive' => '预防性',
                    ],
                ],
                'tabs' => [
                    'notes' => [
                        'title'  => '备注',
                        'fields' => [
                            'description'             => '内部备注',
                            'description-placeholder' => '内部备注',
                        ],
                    ],
                    'instructions' => [
                        'title'  => '说明',
                        'fields' => [
                            'instruction-type'         => '指令类型',
                            'instruction-type-options' => [
                                'pdf'          => 'PDF',
                                'google-slide' => 'Google 幻灯片',
                                'text'         => '文本',
                            ],
                            'instruction-pdf'              => 'PDF',
                            'instruction-google-slide'     => 'Google 幻灯片',
                            'instruction-text'             => '描述',
                            'instruction-text-placeholder' => '描述',
                        ],
                    ],
                ],
            ],

            'settings' => [
                'title'  => '设置',
                'fields' => [
                    'team'                      => '团队',
                    'responsible'               => '负责人',
                    'scheduled-at'              => '计划日期',
                    'scheduled-at-hint-tooltip' => '计划开始此维护工作的日期和时间。',
                    'duration'                  => '时长',
                    'duration-hint-tooltip'     => '预期维护时长。',
                    'duration-suffix'           => '小时',
                    'priority'                  => '优先级',
                    'company'                   => '公司',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '科目',
            'creator'    => '由用户创建',
            'technician' => '技术人员',
            'category'   => '类别',
            'stage'      => '阶段',
            'company'    => '公司',
        ],

        'groups' => [
            'stage'       => '阶段',
            'assigned-to' => '分配给',
            'category'    => '类别',
            'created-by'  => '创建人',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '维护请求已恢复',
                    'body'  => '维护申请已成功恢复。',
                ],
            ],
            'delete' => [
                'notification' => [
                    'title' => '维护请求已归档',
                    'body'  => '维护请求已成功归档。',
                ],
            ],
            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '维护请求已删除',
                        'body'  => '维护申请已永久删除。',
                    ],
                    'error' => [
                        'title' => '维护请求无法删除',
                        'body'  => '此维护请求被其他记录引用。',
                    ],
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '维护请求已恢复',
                    'body'  => '所选维护请求已成功恢复。',
                ],
            ],
            'delete' => [
                'notification' => [
                    'title' => '维护请求已归档',
                    'body'  => '所选维护请求已成功归档。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'request' => [
                'title'   => '申请',
                'entries' => [
                    'name'                     => '申请',
                    'equipment'                => '设备',
                    'category'                 => '类别',
                    'requested-at'             => '请求日期',
                    'closed-at'                => '关闭日期',
                    'maintenance-type'         => '维护类型',
                    'instruction-type'         => '指令类型',
                    'instruction-pdf'          => 'PDF',
                    'instruction-google-slide' => 'Google 幻灯片',
                    'description'              => '内部备注',
                    'instruction-text'         => '描述',
                ],
            ],

            'settings' => [
                'title'   => '设置',
                'entries' => [
                    'team'            => '团队',
                    'responsible'     => '负责人',
                    'scheduled-at'    => '计划日期',
                    'duration'        => '时长',
                    'duration-suffix' => '小时',
                    'priority'        => '优先级',
                    'company'         => '公司',
                ],
            ],
        ],
    ],
];
