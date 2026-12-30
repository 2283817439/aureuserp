<?php

return [
    'title' => '管理联系人',

    'form' => [
        'sections' => [
            'contact-form' => [
                'title'       => '联系我们',
                'description' => '网站的「联系我们」表单及访客发送后的处理方式。',

                'fields' => [
                    'enabled'        => '启用联系我们',
                    'enabled-helper' => '在网站菜单中显示「联系我们」页面及其链接。',
                    'action'         => '提交后',
                    'email-helper'   => '消息已通过邮件发送至 :email。',
                    'crm-helper'     => '该消息会在 CRM 中创建一条包含访客详情的记录。',
                ],
            ],

            'contacts' => [
                'title' => '联系人',

                'fields' => [
                    'email' => '电子邮箱',
                    'phone' => '电话',
                ],
            ],

            'social-links' => [
                'title' => '社交链接',

                'fields' => [
                    'twitter'   => 'Twitter',
                    'facebook'  => 'Facebook',
                    'instagram' => 'Instagram',
                    'linkedin'  => 'LinkedIn',
                    'pinterest' => 'Pinterest',
                    'tiktok'    => 'TikTok',
                    'github'    => 'GitHub',
                    'slack'     => 'Slack',
                    'whatsapp'  => 'WhatsApp',
                    'youtube'   => 'YouTube',
                ],
            ],
        ],
    ],
];
