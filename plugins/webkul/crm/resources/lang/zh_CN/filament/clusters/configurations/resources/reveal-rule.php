<?php

return [
    'model-label'        => '访客转线索规则',
    'plural-model-label' => '访客转线索规则',

    'navigation' => [
        'title' => '访客转线索规则',
        'group' => '线索生成',
    ],

    'form' => [
        'name'                     => '规则名称',
        'name-placeholder'         => '例如 US Visitors',
        'active'                   => '启用',
        'countries'                => '国家/地区',
        'countries-helper'         => '根据访客的 IP 地址确定。为空 = 所有国家/地区。',
        'states'                   => '状态',
        'states-helper'            => '仅对已登录客户已知（来自其地址）。为空 = 所有州/省。',
        'url'                      => 'URL 表达式',
        'url-placeholder'          => '例如 /page',
        'url-helper'               => '计入统计的页面，以页面路径的正则表达式表示。为空 = 整个网站，“/” = 仅首页，“/pricing|/shop” = 包含 /pricing 或 /shop 的页面。',
        'url-invalid'              => '请输入有效表达式。',
        'type'                     => '类型',
        'suffix'                   => '后缀',
        'suffix-helper'            => '添加到线索名称，例如「网站访客 #12（印度）- 定价」。',
        'team'                     => '销售团队',
        'salesperson'              => '销售员',
        'tags'                     => '标签',
        'priority'                 => '优先级',
        'company'                  => '公司',
        'company-helper'           => '为空 = 客户的公司或第一个启用中的公司。',
        'lead-for'                 => '数据跟踪',
        'industries'               => '行业',
        'industries-helper'        => '输入名称以添加新行业。',
        'filter-on-size'           => '按尺寸筛选',
        'size-min'                 => '公司规模（起）',
        'size-max'                 => '公司规模（止）',
        'employees'                => '员工',
        'gdpr'                     => '请确认存储个人数据时是否需要符合 GDPR 要求。',
        'contact-filter'           => '联系人筛选依据',
        'extra-contacts'           => '联系人数量',
        'preferred-role'           => '首选角色',
        'other-roles'              => '其他角色',
        'seniority'                => '资历',

        'sections' => [
            'traffic'          => '网站流量条件',
            'generation'       => '商机生成条件',
            'lead-generation'  => '线索生成条件',
            'contact-filter'   => '联系人筛选',
            'lead-data'        => '线索数据',
            'opportunity-data' => '商机数据',
            'settings'         => '设置',
        ],
    ],

    'table' => [
        'name'          => '规则名称',
        'url'           => 'URL 表达式',
        'whole-website' => '整个网站',
        'countries'     => '国家/地区',
        'all-countries' => '全部国家/地区',
        'type'          => '类型',
        'team'          => '销售团队',
        'salesperson'   => '销售员',
        'leads'         => '线索',
        'opportunities' => '商机',
        'active'        => '启用',
    ],

    'pages' => [
        'leads' => [
            'navigation' => '已生成的线索',
            'title'      => '已生成的线索：:rule',

            'columns' => [
                'name'       => '名称',
                'country'    => '国家',
                'stage'      => '阶段',
                'created-at' => '已创建',
            ],
        ],
    ],
];
