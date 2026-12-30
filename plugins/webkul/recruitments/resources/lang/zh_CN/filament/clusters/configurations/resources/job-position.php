<?php

return [
    'navigation' => [
        'title' => '职位',
        'group' => '职位',
    ],

    'global-search' => [
        'name'            => '职位',
        'department'      => '部门',
        'employment-type' => '雇佣类型',
        'company'         => '公司',
        'created-by'      => '创建人',
    ],

    'form' => [
        'sections' => [
            'employment-information' => [
                'title' => '雇佣信息',

                'fields' => [
                    'job-position-title'         => '职位名称',
                    'job-position-title-tooltip' => '输入正式的职位名称',
                    'department'                 => '部门',
                    'department-modal-title'     => '创建部门',
                    'job-location'               => '工作地点',
                    'job-location-modal-title'   => '创建地址',
                    'industry'                   => '行业',
                    'company'                    => '公司',
                    'company-modal-title'        => '创建公司',
                    'employment-type'            => '雇佣类型',
                    'interviewers'               => '面试官',
                    'recruiter'                  => '招聘专员',
                    'recruiter-modal-title'      => '创建招聘人员',
                    'manager'                    => '经理',
                ],
            ],

            'job-description' => [
                'title' => '职位描述',

                'fields' => [
                    'job-description'  => '职位描述',
                    'job-requirements' => '职位要求',
                ],
            ],

            'workforce-planning' => [
                'title' => '劳动力规划',

                'fields' => [
                    'recruitment-target' => '招聘目标',
                    'date-from'          => '起始日期',
                    'date-to'            => '截止日期',
                    'expected-skills'    => '期望技能',
                    'employment-type'    => '雇佣类型',
                    'status'             => '状态',
                ],
            ],

            'position-status' => [
                'title' => '职位状态',

                'fields' => [
                    'status' => '状态',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'id'                 => 'ID',
            'name'               => '职位',
            'department'         => '部门',
            'job-position'       => '职位',
            'company'            => '公司',
            'expected-employees' => '预期员工数',
            'current-employees'  => '当前员工',
            'status'             => '状态',
            'created-by'         => '创建人',
            'created-at'         => '创建时间',
            'updated-at'         => '更新时间',
        ],

        'filters' => [
            'department'      => '部门',
            'employment-type' => '雇佣类型',
            'job-position'    => '职位',
            'company'         => '公司',
            'status'          => '状态',
            'created-by'      => '创建人',
            'updated-at'      => '更新时间',
            'created-at'      => '创建时间',
        ],

        'groups' => [
            'job-position'    => '职位',
            'company'         => '公司',
            'department'      => '部门',
            'employment-type' => '雇佣类型',
            'created-by'      => '创建人',
            'created-at'      => '创建时间',
            'updated-at'      => '更新时间',
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '职位已恢复',
                    'body'  => '职位已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '职位已删除',
                    'body'  => '职位已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '职位已恢复',
                    'body'  => '职位已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '职位已删除',
                    'body'  => '职位已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '职位已强制删除',
                    'body'  => '职位已成功强制删除。',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '职位',
                    'body'  => '职位已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'employment-information' => [
                'title' => '雇佣信息',

                'entries' => [
                    'job-position-title' => '职位名称',
                    'department'         => '部门',
                    'company'            => '公司',
                    'employment-type'    => '雇佣类型',
                    'job-location'       => '工作地点',
                    'industry'           => '行业',
                    'manager'            => '经理',
                    'recruiter'          => '招聘专员',
                    'interviewers'       => '面试官',
                ],
            ],
            'job-description' => [
                'title' => '职位描述',

                'entries' => [
                    'job-description'  => '职位描述',
                    'job-requirements' => '职位要求',
                ],
            ],
            'work-planning' => [
                'title' => '劳动力规划',

                'entries' => [
                    'expected-employees' => '预期员工数',
                    'current-employees'  => '当前员工',
                    'date-from'          => '起始日期',
                    'date-to'            => '截止日期',
                    'recruitment-target' => '招聘目标',
                ],
            ],
            'position-status' => [
                'title' => '职位状态',

                'entries' => [
                    'status' => '状态',
                ],
            ],
        ],
    ],
];
