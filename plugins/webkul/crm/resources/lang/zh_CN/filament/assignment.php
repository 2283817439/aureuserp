<?php

return [
    'rules' => [
        'title'         => '分配规则',
        'conditions'    => '条件',
        'field'         => '字段',
        'operator'      => '操作员',
        'value'         => '值',
        'add-condition' => '新建规则',

        'heading-all' => '匹配以下所有规则：',
        'heading-any' => '匹配以下任一规则：',
        'records'     => '{0} 无匹配记录|{1} :count 条记录|[2,*] :count 条记录',
        'breakdown'   => ':leads 条线索 · :opportunities 个商机',

        'records-modal' => [
            'heading'     => '匹配记录',
            'description' => '符合这些规则且尚未分配的未结线索和商机。已在团队中的记录（或对成员而言，已有销售人员的记录）将被排除。',
            'empty'       => '没有符合这些规则的未结线索或商机。',
            'showing'     => '显示最近的 :shown 条，共 :total 条记录。',
            'close'       => '关闭',

            'columns' => [
                'name'             => '名称',
                'type'             => '类型',
                'contact'          => '联系人',
                'email'            => '电子邮箱',
                'salesperson'      => '销售员',
                'expected-revenue' => '预期收入',
                'stage'            => '阶段',
            ],
        ],

        'fields' => [
            'type'                  => '类型',
            'name'                  => '名称',
            'contact_name'          => '联系人姓名',
            'company_name'          => '公司名称',
            'job_title'             => '职位',
            'email'                 => '电子邮箱',
            'phone'                 => '电话',
            'website'               => '网站',
            'street1'               => '街道',
            'city'                  => '城市',
            'zip'                   => '邮编',
            'state_id'              => '状态',
            'country_id'            => '国家',
            'stage_id'              => '阶段',
            'tag_ids'               => '标签',
            'priority'              => '优先级',
            'probability'           => '概率 (%)',
            'expected_revenue'      => '预期收入',
            'expected_closing_date' => '预期结案',
            'created_at'            => '创建于',
            'utm_campaign_id'       => '营销活动',
            'utm_medium_id'         => '媒介',
            'utm_source_id'         => '来源',
            'referred_by'           => '推荐人',
        ],
    ],

    'team' => [
        'company-helper'         => '公司在顶部栏切换。要为其他公司创建团队，请先切换到该公司。',
        'company-not-active'     => '此公司未激活。请先在顶部栏切换到该公司。',
        'section'                => '分配规则',
        'section-description'    => '基于规则的分配给此团队哪些线索。',
        'capacity'               => '本月已分配 :assigned 条线索，上限为 :max 条',
        'use-leads'              => '线索',
        'use-opportunities'      => '商机',
        'skip-assignment'        => '跳过自动分配',
        'skip-assignment-helper' => '线索不会自动分配给此团队。',

        'assign-leads' => [
            'label'          => '分配线索',
            'heading'        => '分配线索',
            'description'    => '选择要分发的线索。每条线索分配给空余名额最多的团队成员。',
            'submit'         => '分配',
            'records'        => '待分配线索',
            'empty'          => '请至少选择一条线索。',
            'skipped'        => ':count 份无法发放（无空余名额，或成员规则不匹配）。',
            'capacity'       => '空余名额：:members',
            'no-members'     => '目前没有团队成员可以接收线索。',
            'nothing'        => '目前没有可分配的线索。',
            'notification'   => '已将 :count 条线索分配给销售员。',
        ],
    ],

    'members' => [
        'new-salesperson' => [
            'heading' => '新建销售人员',
        ],

        'title'       => '成员',
        'empty'       => '尚无成员',

        'fields' => [
            'salesperson'       => '销售员',
            'capacity'          => '最大线索数（30 天）',
            'capacity-helper'   => '30 天内分配给此销售人员的最大线索数。',
            'paused'            => '暂停分配',
            'paused-helper'     => '此销售人员不会自动接收新线索。',
            'active'            => '启用',
        ],

        'columns' => [
            'salesperson' => '销售员',
            'capacity'    => '最大线索数（30 天）',
            'last-month'  => '已分配（30 天）',
            'rules'       => '规则',
            'paused'      => '已暂停',
            'active'      => '启用',
        ],

        'actions' => [
            'add'    => '添加成员',
            'remove' => '移除',
        ],

        'notifications' => [
            'added'        => '成员已添加',
            'removed-from' => '已从以下团队移除：:teams（多团队销售人员已关闭）。',

            'single-team' => [
                'title' => '销售人员只能属于一个团队',
            ],
        ],

        'move' => [
            'heading'       => '{1} 名销售人员已在其他团队|[2,*] :count 名销售人员已在其他团队',
            'member'        => ':name 已分配给 :teams。',
            'question-one'  => '是否将 :name 从 :teams 中移除并加入本团队？',
            'question-many' => '是否将他们从那些团队中移除并加入本团队？',
            'submit'        => '是，移动',
        ],
    ],
];
