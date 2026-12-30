<?php

return [
    'breadcrumb' => '管理用户',
    'title'      => '管理用户',
    'group'      => '通用',

    'navigation' => [
        'label' => '管理用户',
    ],

    'form' => [
        'enable-user-invitation' => [
            'label'       => '启用用户邀请',
            'helper-text' => '允许用户邀请其他用户使用本应用。',
        ],

        'enable-reset-password' => [
            'label'       => '启用重置密码',
            'helper-text' => '允许用户重置密码。',
        ],

        'default-role' => [
            'label'       => '默认角色',
            'helper-text' => '分配给新用户的默认角色。',
        ],

        'default-company' => [
            'label'       => '默认公司',
            'helper-text' => '分配给新用户的默认公司。',
        ],
    ],
];
