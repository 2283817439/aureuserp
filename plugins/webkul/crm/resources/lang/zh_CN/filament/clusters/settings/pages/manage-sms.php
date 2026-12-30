<?php

return [
    'title' => '短信网关',

    'navigation' => [
        'group' => '短信',
    ],

    'actions' => [
        'test' => [
            'label'   => '发送测试短信',
            'number'  => '手机号码',
            'message' => '您的短信网关正常工作。',
            'sent'    => '测试短信已发送至 :number。',
            'failed'  => '测试短信无法发送。',
        ],
    ],

    'form' => [
        'active'           => '使用这些网关详情',
        'active-helper'    => '从 ERP 发送的短信（例如 CRM 的「发送短信」）通过此 MSG91 账户发送。关闭时，使用应用配置中的 MSG91 详情。',
        'auth-key'         => '授权密钥',
        'auth-key-helper'  => '留空以保留当前密钥。',
        'sender-id'        => '发件人 ID',
        'sender-id-helper' => '最多 11 个字符，以您的服务商批准为准。',
        'route'            => '路线',

        'routes' => [
            'transactional' => '交易型',
            'promotional'   => '促销',
        ],
    ],
];
