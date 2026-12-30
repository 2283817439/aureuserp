<?php

return [
    'navigation' => [
        'title' => '页面',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'title'             => '标题',
                    'title-placeholder' => '页面标题 …',
                    'slug'              => 'Slug 别名',
                    'content'           => '内容',
                ],
            ],

            'seo' => [
                'title' => 'SEO',

                'fields' => [
                    'meta-title'       => '元标题',
                    'meta-keywords'    => '元关键词',
                    'meta-description' => '元描述',
                ],
            ],

            'settings' => [
                'title' => '设置',

                'fields' => [
                    'is-header-visible' => '是否在页眉菜单中可见',
                    'is-footer-visible' => '是否在页脚菜单中可见',
                    'is-tracked'        => '跟踪访客',
                    'is-tracked-helper' => '记录访客在此页面的浏览量。',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'title'             => '标题',
            'slug'              => 'Slug 别名',
            'creator'           => '创建人',
            'is-published'      => '是否已发布',
            'is-header-visible' => '是否在页眉菜单中可见',
            'is-footer-visible' => '是否在页脚菜单中可见',
            'created-at'        => '创建时间',
            'updated-at'        => '更新时间',
        ],

        'groups' => [
            'created-at' => '创建时间',
        ],

        'filters' => [
            'is-published' => '是否已发布',
            'creator'      => '创建人',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '页面已更新',
                    'body'  => '页面已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '页面已恢复',
                    'body'  => '页面已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '页面已删除',
                    'body'  => '页面已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '页面已永久删除',
                    'body'  => '页面已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '页面已恢复',
                    'body'  => '这些页面已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '页面已删除',
                    'body'  => '这些页面已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '页面已永久删除',
                    'body'  => '这些页面已成功强制删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'entries' => [
                    'title'   => '标题',
                    'slug'    => 'Slug 别名',
                    'content' => '内容',
                    'banner'  => '横幅',
                ],
            ],

            'seo' => [
                'title' => 'SEO',

                'entries' => [
                    'meta-title'       => '元标题',
                    'meta-keywords'    => '元关键词',
                    'meta-description' => '元描述',
                ],
            ],

            'record-information' => [
                'title' => '记录信息',

                'entries' => [
                    'author'          => '作者',
                    'created-by'      => '创建人',
                    'published-at'    => '发布时间',
                    'last-updated-by' => '上次更新人',
                    'last-updated'    => '最后更新时间',
                    'created-at'      => '创建时间',
                ],
            ],

            'settings' => [
                'title' => '设置',

                'entries' => [
                    'is-header-visible' => '是否在页眉菜单中可见',
                    'is-footer-visible' => '是否在页脚菜单中可见',
                    'is-tracked'        => '跟踪访客',
                ],
            ],
        ],
    ],
];
