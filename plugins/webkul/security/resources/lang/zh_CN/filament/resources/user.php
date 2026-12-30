<?php

return [
    'title' => '用户',

    'navigation' => [
        'title' => '用户',
    ],

    'global-search' => [
        'email' => '电子邮箱',
    ],

    'form' => [
        'validation' => [
            'cannot-remove-last-admin'     => '无法移除最后一位管理员用户的管理员角色。',
            'first-user-must-be-admin'     => '系统中的第一位用户必须分配管理员角色。',
            'cannot-change-own-roles'      => '您无法更改自己的角色。',
            'only-admin-can-assign-admin'  => '只有管理员可以分配管理员角色。',
            'role-exceeds-own-permissions' => '您无法分配 :role 角色，因为它授予您没有的权限。',
        ],

        'sections' => [
            'general-information' => [
                'title'  => '通用信息',
                'fields' => [
                    'name'                  => '名称',
                    'email'                 => '电子邮箱',
                    'password'              => '密码',
                    'password-confirmation' => '确认密码',
                ],
            ],

            'permissions' => [
                'title'  => '权限',
                'fields' => [
                    'roles'                                    => '角色',
                    'roles-self-change-disabled'               => '您无法更改自己的角色。请让其他管理员更新它们。',
                    'permissions'                              => '权限',
                    'resource-permission'                      => '资源权限',
                    'resource-permission-self-change-disabled' => '您无法更改自己的资源权限。请让其他管理员更新它。',
                    'teams'                                    => '团队',
                ],
            ],

            'avatar' => [
                'title' => '头像',
            ],

            'lang-and-status' => [
                'title'  => '语言与状态',
                'fields' => [
                    'language' => '首选语言',
                    'status'   => '状态',
                ],
            ],

            'multi-company' => [
                'title'                       => '多公司',
                'allowed-companies'           => '允许的公司',
                'default-company'             => '默认公司',
                'default-company-not-allowed' => '默认公司必须是允许的公司之一。',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'avatar'              => '头像',
            'name'                => '名称',
            'email'               => '电子邮箱',
            'teams'               => '团队',
            'role'                => '角色',
            'resource-permission' => '资源权限',
            'default-company'     => '默认公司',
            'allowed-company'     => '允许的公司',
            'created-by'          => '创建人',
            'created-at'          => '创建时间',
            'updated-at'          => '更新时间',
        ],

        'filters' => [
            'resource-permission' => '资源权限',
            'teams'               => '团队',
            'roles'               => '角色',
            'default-company'     => '默认公司',
            'allowed-companies'   => '允许的公司',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '用户已编辑',
                    'body'  => '用户已成功编辑。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '用户已删除',
                    'body'  => '用户已成功删除。',
                    'error' => [
                        'title' => '用户无法删除',
                        'body'  => '这是默认用户，或者您不能删除自己。',
                    ],
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '用户已恢复',
                    'body'  => '用户已成功恢复。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '用户已恢复',
                    'body'  => '这些用户已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '用户已删除',
                    'body'  => '这些用户已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '用户已强制删除',
                    'body'  => '这些用户已成功强制删除。',
                    'error' => [
                        'title' => '用户无法删除',
                        'body'  => '该用户正在使用中，无法删除。',
                    ],
                ],
            ],
        ],

        'empty-state-actions' => [
            'create' => [
                'notification' => [
                    'title' => '用户已创建',
                    'body'  => '这些用户已成功创建。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general-information' => [
                'title'   => '通用信息',
                'entries' => [
                    'name'                  => '名称',
                    'email'                 => '电子邮箱',
                    'password'              => '密码',
                    'password-confirmation' => '确认密码',
                ],
            ],

            'permissions' => [
                'title'   => '权限',
                'entries' => [
                    'roles'               => '角色',
                    'permissions'         => '权限',
                    'resource-permission' => '资源权限',
                    'teams'               => '团队',
                ],
            ],

            'avatar' => [
                'title' => '头像',
            ],

            'lang-and-status' => [
                'title'   => '语言与状态',
                'entries' => [
                    'language' => '首选语言',
                    'status'   => '状态',
                ],
            ],

            'multi-company' => [
                'title'                       => '多公司',
                'allowed-companies'           => '允许的公司',
                'default-company'             => '默认公司',
                'default-company-not-allowed' => '默认公司必须是允许的公司之一。',
            ],
        ],
    ],
];
