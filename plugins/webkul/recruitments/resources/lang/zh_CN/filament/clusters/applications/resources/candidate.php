<?php

return [
    'title' => '候选人',

    'navigation' => [
        'title' => '候选人',
    ],

    'global-search' => [
        'email-from' => '发件人邮箱',
        'phone'      => '电话',
        'company'    => '公司',
        'degree'     => '学历',
    ],

    'form' => [
        'sections' => [
            'basic-information' => [
                'title' => '基本信息',

                'fields' => [
                    'full-name' => '全名',
                    'email'     => '电子邮箱地址',
                    'phone'     => '电话号码',
                    'linkedin'  => 'LinkedIn 个人主页',
                    'contact'   => '联系人',
                ],
            ],

            'additional-details' => [
                'title' => '其他详情',

                'fields' => [
                    'company'           => '公司',
                    'degree'            => '学历',
                    'tags'              => '标签',
                    'manager'           => '经理',
                    'availability-date' => '可用日期',

                    'priority-options' => [
                        'low'    => '低',
                        'medium' => '媒介',
                        'high'   => '高',
                    ],
                ],
            ],

            'status-and-evaluation' => [
                'title' => '状态',

                'fields' => [
                    'active'     => '启用',
                    'evaluation' => '评估',
                ],
            ],

            'communication' => [
                'title' => '沟通',

                'fields' => [
                    'cc-email'      => '抄送邮箱',
                    'email-bounced' => '电子邮件退回',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '全名',
            'tags'       => '标签',
            'evaluation' => '评估',
        ],

        'filters' => [
            'company'      => '公司',
            'partner-name' => '联系人',
            'degree'       => '学历',
            'manager-name' => '经理',
        ],

        'groups' => [
            'manager-name' => '经理',
        ],

        'actions' => [
            'delete' => [
                'notification' => [
                    'title' => '候选人已删除',
                    'body'  => '候选人已成功删除。',
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '候选人已创建',
                    'body'  => '候选人已成功创建。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '候选人已删除',
                    'body'  => '候选人已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'basic-information' => [
                'title' => '基本信息',

                'entries' => [
                    'full-name' => '全名',
                    'email'     => '电子邮箱地址',
                    'phone'     => '电话号码',
                    'linkedin'  => 'LinkedIn 个人主页',
                    'contact'   => '联系人',
                ],
            ],

            'additional-details' => [
                'title' => '其他详情',

                'entries' => [
                    'company'           => '公司',
                    'degree'            => '学历',
                    'tags'              => '标签',
                    'manager'           => '经理',
                    'availability-date' => '可用日期',

                    'priority-options' => [
                        'low'    => '低',
                        'medium' => '媒介',
                        'high'   => '高',
                    ],
                ],
            ],

            'status-and-evaluation' => [
                'title' => '状态',

                'entries' => [
                    'active'     => '启用',
                    'evaluation' => '评估',
                ],
            ],

            'communication' => [
                'title' => '沟通',

                'entries' => [
                    'cc-email'      => '抄送邮箱',
                    'email-bounced' => '电子邮件退回',
                ],
            ],
        ],
    ],
];
