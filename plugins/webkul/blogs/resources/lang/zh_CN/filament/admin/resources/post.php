<?php

return [
    'navigation' => [
        'title' => '博客文章',
    ],

    'global-search' => [
        'author' => '作者',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'title' => '通用',

                'fields' => [
                    'title'             => '标题',
                    'sub-title'         => '副标题',
                    'title-placeholder' => '文章标题 …',
                    'slug'              => 'Slug 别名',
                    'content'           => '内容',
                    'banner'            => '横幅',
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
                    'category'     => '类别',
                    'tags'         => '标签',
                    'name'         => '名称',
                    'color'        => '颜色',
                    'is-published' => '是否已发布',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'title'        => '标题',
            'slug'         => 'Slug 别名',
            'author'       => '作者',
            'category'     => '类别',
            'creator'      => '创建人',
            'is-published' => '是否已发布',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'category'   => '类别',
            'author'     => '作者',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'is-published' => '是否已发布',
            'author'       => '作者',
            'creator'      => '创建人',
            'category'     => '类别',
            'tags'         => '标签',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '帖子已更新',
                    'body'  => '帖子已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '文章已恢复',
                    'body'  => '文章已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '文章已删除',
                    'body'  => '文章已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '文章已永久删除',
                    'body'  => '文章已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '文章已恢复',
                    'body'  => '这些文章已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '文章已删除',
                    'body'  => '这些文章已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '文章已永久删除',
                    'body'  => '这些文章已成功强制删除。',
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
                    'category'     => '类别',
                    'tags'         => '标签',
                    'name'         => '名称',
                    'color'        => '颜色',
                    'is-published' => '是否已发布',
                ],
            ],
        ],
    ],
];
