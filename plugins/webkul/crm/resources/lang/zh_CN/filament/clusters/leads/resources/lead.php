<?php

return [
    'model-label'        => '线索',
    'plural-model-label' => '线索',

    'navigation' => [
        'title' => '线索',
    ],

    'global-search' => [
        'contact' => '联系人',
        'company' => '公司',
    ],

    'form' => [
        'sections' => [
            'general' => '线索',
            'sales'   => '销售',
        ],

        'tabs' => [
            'notes'      => '备注',
        ],

        'fieldsets' => [
            'marketing' => '营销',
            'analysis'  => '分析',
        ],

        'fields' => [
            'name-placeholder'    => '例如：产品定价',
            'probability'         => '概率',
            'company-name'        => '公司名称',
            'address'             => '地址',
            'street1'             => '街道...',
            'street2'             => '街道地址第 2 行...',
            'city'                => '城市',
            'zip'                 => '邮编',
            'state'               => '状态',
            'country'             => '国家',
            'website'             => '网站',
            'website-placeholder' => '例如 https://www.example.com',
            'salesperson'         => '销售员',
            'team'                => '销售团队',
            'contact-name'        => '联系人名称',
            'email'               => '电子邮箱',
            'job-position'        => '职位',
            'phone'               => '电话',
            'priority'            => '优先级',
            'tags'                => '标签',
            'company'             => '公司',
            'campaign'            => '营销活动',
            'medium'              => '媒介',
            'source'              => '来源',
            'referred-by'         => '推荐人',
            'assignment-date'     => '分配日期',
            'closed-date'         => '已关闭日期',
        ],
    ],

    'infolist' => [
        'sections' => [
            'lost' => '已流失',
        ],

        'entries' => [
            'lost-reason'  => '流失原因',
            'closing-note' => '结账备注',
        ],
    ],

    'table' => [
        'columns' => [
            'name'         => '线索',
            'contact-name' => '联系人名称',
            'company-name' => '公司名称',
            'email'        => '电子邮箱',
            'phone'        => '电话',
            'city'         => '城市',
            'country'      => '国家',
            'salesperson'  => '销售员',
            'team'         => '销售团队',
            'priority'     => '优先级',
            'tags'         => '标签',
            'source'       => '来源',
            'medium'       => '媒介',
            'lost-reason'  => '流失原因',
            'created-at'   => '创建日期',
        ],
    ],

    'actions' => [
        'create' => [
            'label' => '新建线索',
        ],

        'open' => [
            'label' => '打开',
        ],

        'schedule-activity' => [
            'label' => '安排活动',
        ],

        'convert' => [
            'label' => '转化为商机',

            'modal' => [
                'heading' => '转换为商机',
                'submit'  => '创建商机',
            ],

            'form' => [
                'action'     => '转化动作',
                'duplicates' => '待合并的相似线索与商机',

                'customer'          => '客户',
                'existing-customer' => '现有客户',
                'salesperson'       => '销售员',
                'team'              => '销售团队',
            ],

            'notification' => [
                'title' => '已转化为商机',
                'body'  => '「:name」现已成为销售管道中的商机。',

                'invalid' => [
                    'title' => '选择无效',
                    'body'  => '所选客户、销售人员或销售团队不属于此线索所属公司。',
                ],
            ],
        ],

        'mass-convert' => [
            'label' => '转化为商机',

            'modal' => [
                'heading' => '转化为商机',
                'submit'  => '转化',
            ],

            'form' => [
                'deduplicate'             => '应用去重',
                'deduplicate-helper'      => '将每条线索与其相似线索和商机合并（相同电子邮箱、电话或客户）。',
                'salespeople'             => '销售人员',
                'salespeople-helper'      => '无销售人员的线索将在他们之间轮流共享。',
                'force-assignment'        => '强制分配',
                'force-assignment-helper' => '同时重新分配已有销售员的线索。',

                'customer-options' => [
                    'create' => '关联现有客户或创建新客户',
                    'link'   => '关联到现有客户',
                ],
            ],

            'notification' => [
                'title' => '已转化的线索',
                'body'  => '已转化 :count 条线索，合并 :merged 条相似记录，跳过 :skipped 条。',
            ],
        ],
        'lost' => [
            'notification' => [
                'title' => '线索已丢失',
                'body'  => '线索已标记为丢失并移至「丢失」视图。',
            ],
        ],

        'restore' => [
            'notification' => [
                'title' => '线索已恢复',
                'body'  => '线索已恢复。',
            ],
        ],

        'force-delete' => [
            'notification' => [
                'title' => '线索已删除',
                'body'  => '线索已永久删除。',
            ],
        ],
    ],
];
