<?php

return [
    'title'       => '联系我们',
    'intro'       => '就与我们公司或服务相关的任何事项联系我们。',
    'intro-reply' => '我们会尽力尽快回复您。',
    'submit'      => '提交',
    'lead-note'   => '由网站「联系我们」表单创建。',

    'fields' => [
        'name'     => '名称',
        'phone'    => '电话号码',
        'email'    => '电子邮箱',
        'company'  => '公司',
        'subject'  => '主题',
        'question' => '问题',
    ],

    'validation' => [
        'no-markup' => '请仅输入纯文本。不允许 HTML、脚本以及 javascript: 之类的链接。',
        'phone'     => '请输入有效的电话号码（数字、空格、+、-、括号）。',
    ],

    'notifications' => [
        'failed'   => '您的消息无法发送。请稍后重试。',
        'too-many' => '消息过多。请在 :minutes 分钟后重试。',

        'sent' => [
            'title' => '谢谢！',
            'body'  => '您的消息已发送。我们会很快回复您。',
        ],
    ],

    'mail' => [
        'subject' => '网站联系：:subject',
        'intro'   => '网站「联系我们」表单发送了一条新消息。',
    ],
];
