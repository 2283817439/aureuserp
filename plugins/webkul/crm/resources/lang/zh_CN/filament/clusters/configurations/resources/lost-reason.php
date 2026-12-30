<?php

return [
    'model-label'        => '流失原因',
    'plural-model-label' => '丢失原因',

    'navigation' => [
        'title' => '丢失原因',
        'group' => '销售管道',
    ],

    'form' => [
        'fields' => [
            'name' => '描述',
        ],
    ],

    'table' => [
        'columns' => [
            'name'       => '描述',
            'created-by' => '创建人',
            'created-at' => '创建时间',
            'updated-at' => '更新时间',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '丢失原因已更新',
                    'body'  => '丢失原因已成功更新。',
                ],
            ],

            'restore' => [
                'notification' => [
                    'title' => '丢失原因已恢复',
                    'body'  => '丢失原因已成功恢复。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '丢失原因已删除',
                    'body'  => '丢失原因已永久删除。',
                ],
            ],
        ],
    ],
];
