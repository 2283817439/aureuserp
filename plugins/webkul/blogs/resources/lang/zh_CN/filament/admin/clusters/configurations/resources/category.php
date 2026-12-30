<?php

return [
    'navigation' => [
        'title' => '类别',
        'group' => '博客',
    ],

    'form' => [
        'fields' => [
            'name'             => '名称',
            'name-placeholder' => '分类标题 ...',
            'sub-title'        => '副标题',
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'sub-title'  => '副标题',
            'posts'      => '帖子',
            'created-at' => '创建时间',
        ],

        'filters' => [
            'is-published' => '是否已发布',
            'author'       => '作者',
            'creator'      => '创建人',
            'category'     => '类别',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '类别已更新',
                    'body'  => '类别已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '分类已恢复',
                    'body'  => '类别已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '类别已删除',
                    'body'  => '类别已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'success' => [
                        'title' => '分类已彻底删除',
                        'body'  => '类别已成功强制删除。',
                    ],
                    'error' => [
                        'title' => '分类无法删除',
                        'body'  => '类别因正在使用中而无法删除。',
                    ],
                ],
            ],

            'force-delete-error' => [
                'notification' => [
                    'title' => '无法删除类别',
                    'body'  => '此类别与部分帖子关联，无法删除。',
                ],

                'exception' => '您无法强制删除此类别，因为它与一些文章关联。',
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '分类已恢复',
                    'body'  => '类别已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '类别已删除',
                    'body'  => '类别已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '分类已彻底删除',
                    'body'  => '类别已成功强制删除。',
                ],
            ],

            'force-delete-error' => [
                'notification' => [
                    'title' => '无法删除类别',
                    'body'  => '此类别与部分帖子关联，无法删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
    ],
];
