<?php

return [
    'mark-lost' => [
        'label'        => '标记为已丢失',
        'notification' => '已将 :count 条记录标记为丢失。',
    ],

    'send-email' => [
        'label'        => '发送邮件',
        'short-label'  => '电子邮箱',
        'submit'       => '发送',

        'form' => [
            'recipient' => '至',
            'subject'   => '主题',
            'body'      => '消息',
        ],

        'sent'         => '邮件已发送至 :email。',
        'failed'       => '邮件无法发送。',
        'notification' => '已发送 :sent 封邮件，跳过 :skipped 条记录（无电子邮箱地址或无访问权限）。',
    ],

    'send-sms' => [
        'label'        => '发送短信',
        'short-label'  => '短信',
        'submit'       => '发送短信',

        'form' => [
            'recipient' => '收件人',
            'message'   => '消息',
        ],

        'log-subject'  => '发送短信至 :number',
        'sent'         => '短信已发送至 :number。',
        'failed'       => '短信无法发送。',
        'notification' => '已发送 :sent 条短信，跳过 :skipped 条记录（号码无效或无访问权限）。',
    ],
];
