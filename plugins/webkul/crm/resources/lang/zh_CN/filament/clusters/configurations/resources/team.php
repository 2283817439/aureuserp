<?php

return [
    'model-label'        => '销售团队',
    'plural-model-label' => '销售团队',

    'navigation' => [
        'title' => '销售团队',
    ],

    'pages' => [
        'assignment' => [
            'navigation' => '分配规则',
            'title'      => ':team — 分配规则',
        ],

        'alias' => [
            'navigation' => '邮箱别名',
            'title'      => ':team — 电子邮件别名',
        ],

        'members' => [
            'title'              => ':team — 成员',
            'inactive'           => '未启用',
            'skipped'            => '跳过自动分配',
            'rules'              => '{1} :count 条规则|[0,*] :count 条规则',
            'lead-limit'         => '线索上限（30 天）：:assigned / :max',
            'lead-limit-tooltip' => '过去 30 天已分配 :assigned/:max 条线索',
        ],
    ],
];
