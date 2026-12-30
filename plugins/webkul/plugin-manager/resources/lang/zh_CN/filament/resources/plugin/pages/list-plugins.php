<?php

return [
    'navigation' => [
        'title' => '插件',
    ],

    'tabs' => [
        'apps'          => '应用',
        'extra'         => '额外',
        'installed'     => '已安装',
        'not-installed' => '未安装',
    ],

    'header-actions' => [
        'sync' => [
            'label'                     => '同步可用插件',
            'modal-heading'             => '同步插件',
            'modal-description'         => '这将扫描并注册找到的任何新插件。',
            'modal-submit-action-label' => '同步插件',

            'notification' => [
                'success' => [
                    'title' => '插件同步成功',
                    'body'  => '找到并同步了 :count 个新插件。',
                ],

                'error' => [
                    'title' => '插件同步失败',
                    'body'  => '同步插件时发生错误（:error）。请重试。',
                ],
            ],
        ],
    ],
];
