<?php

return [
    'model-label'        => '已收到邮件',
    'plural-model-label' => '已收邮件',

    'navigation' => [
        'title' => '已收邮件',
    ],

    'table' => [
        'columns' => [
            'received-at' => '已收到',
            'from'        => '从',
            'subject'     => '主题',
            'status'      => '结果',
            'team'        => '销售团队',
            'lead'        => '线索 / 商机',
            'reason'      => '原因',
            'recipients'  => '收件人',
            'server'      => '邮件服务器',
        ],

        'empty' => [
            'heading'     => '尚未收到邮件',
            'description' => '此处列出从收件邮件服务器读取的邮件及其处理情况。',
        ],
    ],
];
