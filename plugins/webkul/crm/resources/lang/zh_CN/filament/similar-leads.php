<?php

return [
    'navigation' => [
        'label' => '相似线索',
    ],

    'page' => [
        'title' => '相似线索：:name',

        'empty' => [
            'heading'     => '无相似记录',
            'description' => '没有其他线索或商机具有相同的邮箱、电话或客户。',
        ],
    ],

    'badges' => [
        'lost' => '已流失',
    ],

    'merge' => [
        'label'        => '合并',
        'heading'      => '合并相似线索和商机',
        'submit'       => '合并',
        'description'  => '保留记录的空字段将由其他记录填充，其备注、标签、消息、活动和附件将移至该记录。随后其他记录将被删除。只要其中任一条是商机，结果即为商机，并且即使有些已丢失，结果仍为启用状态。',
        'chatter-note' => '已合并到此记录：',

        'chatter-details' => [
            'type'        => '类型',
            'probability' => '概率',
            'priority'    => '优先级',
            'created-on'  => '创建于',
            'salesperson' => '销售员',
            'team'        => '销售团队',
            'company'     => '公司',
            'contact'     => '联系人名称',
            'email'       => '电子邮箱',
            'phone'       => '电话',
        ],

        'fields' => [
            'records'         => '待合并记录',
            'head'            => '要保留的记录',
            'head-helper'     => '其详情将被保留；空字段将由其他记录填充。',
            'salesperson'     => '销售员',
            'team'            => '销售团队',
            'conflict-helper' => '所选记录的值不同；请选择合并后记录保留的值。',
        ],

        'notifications' => [
            'invalid'     => '至少选择两条记录及要保留的那一条。',
            'forbidden'   => '您不允许合并这些记录（您需要编辑保留的记录并永久删除其他记录）。',
            'companies'   => '只有同一公司的记录才能合并。',
            'choose-user' => '选择合并后记录的销售员。',
            'choose-team' => '选择合并后记录的销售团队。',

            'merged' => [
                'title' => '记录已合并',
                'body'  => '已将 :count 条记录合并到「:name」。',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'name'        => '线索',
            'type'        => '类型',
            'contact'     => '联系人名称',
            'email'       => '电子邮箱',
            'phone'       => '电话',
            'stage'       => '阶段',
            'salesperson' => '销售员',
            'team'        => '销售团队',
            'created-at'  => '创建日期',
        ],
    ],

    'graph' => [
        'heading' => '按阶段查看记录',
        'dataset' => '记录',
    ],
];
