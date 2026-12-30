<?php

return [
    'model-label'        => '入站邮件服务器',
    'plural-model-label' => '接收邮件服务器',

    'navigation' => [
        'title' => '接收邮件服务器',
        'group' => '电子邮箱',
    ],

    'header-actions' => [
        'create' => [
            'label'        => '新建邮件服务器',
            'notification' => '邮件服务器已创建',
        ],
    ],

    'form' => [
        'name'                        => '名称',
        'name-placeholder'            => '例如 Sales mailbox',
        'host'                        => '服务器（IMAP 主机）',
        'encryption'                  => '加密',
        'port'                        => '端口',
        'folder'                      => '文件夹',
        'username'                    => '用户名',
        'password'                    => '密码',
        'password-helper'             => '留空以保留当前密码。',
        'validate-certificate'        => '验证 SSL 证书',
        'validate-certificate-helper' => '仅对使用自签名证书的服务器关闭此项。',
        'active'                      => '启用',
        'active-helper'               => '每分钟读取新邮件。',
    ],

    'table' => [
        'columns' => [
            'name'         => '名称',
            'host'         => '服务器',
            'folder'       => '文件夹',
            'active'       => '启用',
            'last-fetched' => '上次检查',
            'last-error'   => '上次错误',
        ],

        'actions' => [
            'test' => [
                'label'   => '测试连接',
                'success' => '连接成功：文件夹中有 :count 封邮件。',
                'failure' => '连接失败',
            ],

            'fetch' => [
                'label'        => '立即获取',
                'queued'       => '正在获取邮件',
                'queued-body'  => '新邮件将在后台读取（队列工作进程必须运行）。结果请查看已接收邮件。',
            ],

            'edit' => [
                'notification' => '邮件服务器已更新',
            ],

            'delete' => [
                'notification' => '邮件服务器已删除',
            ],
        ],

        'empty' => [
            'heading'     => '无接收邮件服务器',
            'description' => '添加接收发送至您的销售团队别名的邮件的邮箱。',
        ],
    ],
];
