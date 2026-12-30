<?php

return [
    'model-label'        => '商机',
    'plural-model-label' => '商机',

    'navigation' => [
        'title' => '我的销售管道',
    ],

    'global-search' => [
        'customer' => '客户',
        'stage'    => '阶段',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '商机',

                'fields' => [
                    'name'             => '商机',
                    'name-placeholder' => '例如：产品定价',
                    'expected-revenue' => '预期收入',
                    'probability'      => '概率',
                    'customer'         => '客户',
                    'email'            => '电子邮箱',
                    'phone'            => '电话',
                ],
            ],

            'notes' => [
                'title' => '内部备注',
            ],

            'sales' => [
                'title' => '销售',

                'fields' => [
                    'salesperson'      => '销售员',
                    'team'             => '销售团队',
                    'company'          => '公司',
                    'expected-closing' => '预期成交',
                    'priority'         => '优先级',
                    'tags'             => '标签',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'won' => [
                'title' => '已赢单',
            ],

            'lost' => [
                'title' => '已流失',

                'entries' => [
                    'lost-reason' => '流失原因',
                    'feedback'    => '结账备注',
                ],
            ],

            'general' => [
                'title' => '商机',

                'entries' => [
                    'expected-revenue' => '预期收入',
                    'probability'      => '概率',
                    'customer'         => '客户',
                    'email'            => '电子邮箱',
                    'phone'            => '电话',
                ],
            ],

            'notes' => [
                'title' => '内部备注',
            ],

            'sales' => [
                'title' => '销售',

                'entries' => [
                    'salesperson'      => '销售员',
                    'team'             => '销售团队',
                    'company'          => '公司',
                    'expected-closing' => '预期成交',
                    'priority'         => '优先级',
                    'tags'             => '标签',
                    'closed-at'        => '关闭时间',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'             => '商机',
            'customer'         => '客户',
            'stage'            => '阶段',
            'expected-revenue' => '预期收入',
            'probability'      => '概率',
            'priority'         => '优先级',
            'salesperson'      => '销售员',
            'team'             => '销售团队',
            'expected-closing' => '预期成交',
            'tags'             => '标签',
            'email'            => '电子邮箱',
            'phone'            => '电话',
            'medium'           => '媒介',
            'lost-reason'      => '流失原因',
            'created-at'       => '创建时间',
        ],

        'summaries' => [
            'total' => '合计',
        ],

        'groups' => [
            'stage'            => '阶段',
            'team'             => '销售团队',
            'salesperson'      => '销售员',
            'priority'         => '优先级',
            'expected-closing' => '预期成交',
        ],

        'actions' => [
            'schedule-activity' => [
                'label' => '安排活动',
            ],

            'restore' => [
                'label' => '恢复',

                'notification' => [
                    'title' => '商机已恢复',
                    'body'  => '商机已恢复至管道。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '商机已删除',
                    'body'  => '商机已永久删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '商机已恢复',
                    'body'  => '商机已恢复至管道。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '商机已删除',
                    'body'  => '商机已永久删除。',
                ],
            ],
        ],
    ],

    'actions' => [
        'new-quotation' => [
            'label'             => '新建报价单',
            'modal-heading'     => '新建报价单',
            'modal-description' => '此商机尚无客户。请选择报价单的客户。',
            'submit'            => '继续',
            'subheading'        => '来自商机：:name',
        ],

        'won' => [
            'label' => '已赢单',

            'modal' => [
                'heading'     => '标记为已赢单',
                'description' => '商机将移至赢单阶段，概率为 100%。',
            ],

            'notification' => [
                'success' => [
                    'title' => '商机已赢单',
                    'body'  => '商机已标记为赢单。',
                ],

                'no-won-stage' => [
                    'title' => '无赢单阶段',
                    'body'  => '请先在 CRM → 配置 → 阶段下将某个阶段标记为「是否为赢单阶段？」。',
                ],
            ],
        ],

        'lost' => [
            'label' => '已流失',

            'modal' => [
                'heading' => '标记为已丢失',
                'submit'  => '标记为已丢失',
            ],

            'form' => [
                'lost-reason' => '流失原因',
                'feedback'    => '结账备注',
            ],

            'notification' => [
                'title' => '商机已丢单',
                'body'  => '商机已标记为丢失并移至「丢失」视图。',
            ],
        ],
    ],

    'quotations' => [
        'title' => '报价单',

        'columns' => [
            'number'      => '编号',
            'date'        => '日期',
            'customer'    => '客户',
            'salesperson' => '销售员',
            'total'       => '合计',
            'status'      => '状态',
        ],

        'empty' => [
            'heading'     => '尚无报价单',
            'description' => '使用“新建报价单”从此商机创建报价单。',
        ],
    ],
];
