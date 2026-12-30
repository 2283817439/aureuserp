<?php

return [
    'none' => '无',

    'chart' => [
        'heading' => '按 :group 的 :measure',
    ],

    'filters' => [
        'measure'        => '计量',
        'split-by'       => '拆分方式',
        'no-split'       => '不拆分',
        'salespeople'    => '销售人员',
        'teams'          => '销售团队',
    ],

    'dimensions' => [
        'salesperson'         => '销售员',
        'team'                => '销售团队',
        'stage'               => '阶段',
        'type'                => '类型',
        'city'                => '城市',
        'country'             => '国家',
        'lost-reason'         => '流失原因',
        'company'             => '公司',
        'campaign'            => '营销活动',
        'medium'              => '媒介',
        'source'              => '来源',
        'expected-closing'    => '预期成交',
        'created-at'          => '创建日期',
        'converted-at'        => '转化日期',
        'closed-at'           => '已关闭日期',
        'activity-type'       => '活动类型',
        'assigned-to'         => '指派给',
        'done-by'             => '完成人',
        'done-at'             => '完成日期',
        'activity-created-at' => '活动创建日期',
    ],

    'measures' => [
        'count'            => '盘点',
        'expected-revenue' => '预期收入',
        'prorated-revenue' => '按比例确认收入',
        'probability'      => '概率（平均）',
        'days-to-assign'   => '待分配天数',
        'days-to-close'    => '待关闭天数',
    ],

    'presets' => [
        'ongoing'           => '进行中',
        'won'               => '已赢单',
        'lost'              => '已流失',
    ],

    'table' => [
        'lost' => '已流失',

        'columns' => [
            'name'             => '名称',
            'type'             => '类型',
            'customer'         => '客户',
            'stage'            => '阶段',
            'expected-revenue' => '预期收入',
            'probability'      => '概率',
            'salesperson'      => '销售员',
            'team'             => '销售团队',
            'expected-closing' => '预期成交',
            'created-at'       => '创建日期',
            'closed-at'        => '关闭日期',
            'lost-reason'      => '流失原因',
            'country'          => '国家',
            'city'             => '城市',
            'done-at'          => '完成日期',
            'activity-type'    => '活动类型',
            'summary'          => '摘要',
            'lead'             => '线索 / 商机',
            'assigned-to'      => '指派给',
            'done-by'          => '完成人',
            'due-date'         => '到期日',
        ],
    ],

    'rules' => [
        'active' => [
            'label'         => '启用',
            'is-active'     => '是否启用',
            'is-not-active' => '未启用',
            'not-active'    => '未启用',
        ],

        'won' => [
            'label'      => '已赢单',
            'is-won'     => '是否已赢单',
            'is-not-won' => '未赢单',
            'not-won'    => '未赢单',
        ],

        'lost' => [
            'label'       => '已流失',
            'is-lost'     => '是否已丢失',
            'is-not-lost' => '未丢失',
            'not-lost'    => '未丢单',
        ],
    ],

    'tabs' => [
        'leads'         => '线索',
        'opportunities' => '商机',
        'mine'          => '我的',
        'won'           => '已赢单',
        'lost'          => '已流失',
        'my-activities' => '我的活动',
        'this-month'    => '本月',
    ],
];
