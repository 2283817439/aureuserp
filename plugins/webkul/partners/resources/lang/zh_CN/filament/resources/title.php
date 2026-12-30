<?php

return [
    'form' => [
        'name'       => '名称',
        'short-name' => '简称',
    ],

    'table' => [
        'columns' => [
            'name'       => '名称',
            'short-name' => '简称',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'filters' => [
            'creator' => '创建人',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '称谓已更新',
                    'body'  => '称谓已成功更新。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '称谓已删除',
                    'body'  => '称谓已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '称谓已删除',
                    'body'  => '这些称谓已成功删除。',
                ],
            ],
        ],
    ],
];
