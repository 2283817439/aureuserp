<?php

return [
    'title' => '申请人',

    'navigation' => [
        'title' => '申请人',
    ],

    'global-search' => [
        'department' => '部门',
        'work-email' => '工作邮箱',
        'work-phone' => '工作电话',
    ],

    'form' => [
        'sections' => [
            'general-information' => [
                'title' => '通用信息',

                'fields' => [
                    'evaluation-good'           => '评价：良好',
                    'evaluation-very-good'      => '评价：非常好',
                    'evaluation-very-excellent' => '评价：非常优秀',
                    'hired'                     => '已录用',
                    'candidate-name'            => '候选人姓名',
                    'email'                     => '电子邮件',
                    'phone'                     => '电话',
                    'linkedin-profile'          => 'LinkedIn 个人主页',
                    'recruiter'                 => '招聘专员',
                    'interviewer'               => '面试官',
                    'tags'                      => '标签',
                    'notes'                     => '备注',
                    'hired-date'                => '入职日期',
                    'job-position'              => '职位',
                ],
            ],

            'education-and-availability' => [
                'title' => '教育与可用时间',

                'fields' => [
                    'degree'            => '学历',
                    'availability-date' => '可用日期',
                ],
            ],

            'department' => [
                'title' => '部门',
            ],

            'salary' => [
                'title' => '期望与提议薪资',

                'fields' => [
                    'expected-salary'       => '期望薪资',
                    'salary-proposed-extra' => '其他福利',
                    'proposed-salary'       => '拟议薪资',
                    'salary-expected-extra' => '其他福利',
                ],
            ],

            'source-and-medium' => [
                'title' => '来源与媒介',

                'fields' => [
                    'source' => '来源',
                    'medium' => '媒介',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'partner-name'       => '合作伙伴名称',
            'applied-on'         => '应用于',
            'job-position'       => '职位',
            'stage'              => '阶段',
            'candidate-name'     => '候选人姓名',
            'evaluation'         => '评估',
            'application-status' => '申请状态',
            'tags'               => '标签',
            'refuse-reason'      => '拒绝原因',
            'email'              => '电子邮箱',
            'recruiter'          => '招聘专员',
            'interviewer'        => '面试官',
            'candidate-phone'    => '电话',
            'medium'             => '媒介',
            'source'             => '来源',
            'salary-expected'    => '期望薪资',
            'availability-date'  => '可用日期',
        ],

        'filters' => [
            'source'                  => '来源',
            'medium'                  => '媒介',
            'candidate'               => '候选人',
            'priority'                => '优先级',
            'salary-proposed-extra'   => '建议额外薪资',
            'salary-expected-extra'   => '期望额外薪资',
            'applicant-notes'         => '申请人备注',
            'create-date'             => '应用于',
            'date-closed'             => '入职日期',
            'date-last-stage-updated' => '最后阶段更新时间',
            'stage'                   => '阶段',
            'job-position'            => '职位',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '申请人已删除',
                    'body'  => '应聘者已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '申请人已恢复',
                    'body'  => '应聘者已成功恢复。',
                ],
            ],
        ],

        'groups' => [
            'stage'          => '阶段',
            'job-position'   => '职位',
            'candidate-name' => '候选人姓名',
            'responsible'    => '负责人',
            'creation-date'  => '创建日期',
            'hired-date'     => '入职日期',
            'last-stage'     => '最后阶段',
            'refuse-reason'  => '拒绝原因',
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '员工已删除',
                    'body'  => '员工已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '员工已删除',
                    'body'  => '员工已成功删除。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '员工已恢复',
                    'body'  => '员工已成功恢复。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general-information' => [
                'title' => '通用信息',

                'entries' => [
                    'evaluation-good'           => '评价：良好',
                    'evaluation-very-good'      => '评价：非常好',
                    'evaluation-very-excellent' => '评价：非常优秀',
                    'hired'                     => '已录用',
                    'candidate-name'            => '候选人姓名',
                    'email'                     => '电子邮件',
                    'phone'                     => '电话',
                    'linkedin-profile'          => 'LinkedIn 个人主页',
                    'recruiter'                 => '招聘专员',
                    'interviewer'               => '面试官',
                    'tags'                      => '标签',
                    'notes'                     => '备注',
                    'job-position'              => '职位',
                ],
            ],

            'education-and-availability' => [
                'title' => '教育与可用时间',

                'entries' => [
                    'degree'            => '学历',
                    'availability-date' => '可用日期',
                ],
            ],

            'department' => [
                'title' => '部门',
            ],

            'salary' => [
                'title' => '期望与提议薪资',

                'entries' => [
                    'expected-salary'       => '期望薪资',
                    'salary-proposed-extra' => '其他福利',
                    'proposed-salary'       => '拟议薪资',
                    'salary-expected-extra' => '其他福利',
                ],
            ],

            'source-and-medium' => [
                'title' => '来源与媒介',

                'entries' => [
                    'source' => '来源',
                    'medium' => '媒介',
                ],
            ],
        ],
    ],
];
