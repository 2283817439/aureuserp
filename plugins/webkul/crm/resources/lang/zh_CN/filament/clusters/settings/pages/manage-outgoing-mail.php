<?php

return [
    'title' => '发件邮件服务器',

    'actions' => [
        'test' => [
            'label'   => '发送测试邮件',
            'subject' => '测试邮件',
            'body'    => '<p>您的外发邮件服务器工作正常。</p>',
            'sent'    => '测试邮件已发送至 :email。',
            'failed'  => '测试邮件无法发送。',
        ],
    ],

    'form' => [
        'active'              => '使用自定义外发邮件服务器',
        'active-helper'       => '从 ERP 发送的邮件（例如 CRM「发送邮件」）经此服务器发送。关闭时，使用应用配置中的服务器。',
        'host'                => 'SMTP 服务器',
        'encryption'          => '加密',
        'port'                => '端口',
        'username'            => '用户名',
        'password'            => '密码',
        'password-helper'     => '留空以保留当前密码。',
        'from-address'        => '发件地址',
        'from-address-helper' => '邮件的发件地址。留空 = 使用应用默认地址。',
        'from-name'           => '发件人名称',

        'encryptions' => [
            'tls'  => 'STARTTLS（端口 587）',
            'ssl'  => 'SSL/TLS（端口 465）',
            'none' => '无（端口 25）',
        ],
    ],
];
