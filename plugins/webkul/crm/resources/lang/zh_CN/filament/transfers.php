<?php

return [
    'actions' => [
        'export' => [
            'label' => '导出',
        ],

        'import' => [
            'label' => '导入',
        ],
    ],

    'columns' => [
        'id'                 => 'ID',
        'name'               => '名称',
        'contact-name'       => '联系人名称',
        'company-name'       => '公司名称',
        'job-title'          => '职位',
        'email'              => '电子邮箱',
        'phone'              => '电话',
        'mobile'             => '手机',
        'website'            => '网站',
        'street1'            => '街道',
        'street2'            => '地址第 2 行',
        'city'               => '城市',
        'zip'                => '邮编',
        'country'            => '国家',
        'stage'              => '阶段',
        'salesperson'        => '销售员',
        'team'               => '销售团队',
        'priority'           => '优先级',
        'probability'        => '概率',
        'tags'               => '标签',
        'source'             => '来源',
        'medium'             => '媒介',
        'campaign'           => '营销活动',
        'notes'              => '备注',
        'lost-reason'        => '流失原因',
        'created-at'         => '创建日期',
        'customer'           => '客户',
        'expected-revenue'   => '预期收入',
        'prorated-revenue'   => '按比例确认收入',
        'expected-closing'   => '预期成交',
        'number'             => '编号',
        'order-date'         => '订单日期',
        'expiration'         => '到期',
        'delivery-date'      => '出库日期',
        'customer-reference' => '客户编号',
        'source-document'    => '源单据',
        'untaxed-amount'     => '未含税金额',
        'taxes'              => '税',
        'total'              => '合计',
        'currency'           => '货币',
        'status'             => '状态',
        'invoice-status'     => '发票状态',
    ],

    'notifications' => [
        'export' => [
            'completed' => '您的导出已就绪：已导出 :count 行。',
            'failed'    => '有 :count 行导出失败。',
        ],

        'import' => [
            'completed' => '您的导入已完成：已导入 :count 行。',
            'failed'    => '有 :count 行失败；请从此通知下载这些行以查看原因。',
        ],
    ],

    'errors' => [
        'record-not-found' => '在您的公司中未找到 ID 为 :id 的记录。',
        'cannot-update'    => '您不允许更新记录 :id。',
        'cannot-create'    => '您不允许创建记录。',
        'not-found'        => ':field「:value」未找到。',
    ],
];
