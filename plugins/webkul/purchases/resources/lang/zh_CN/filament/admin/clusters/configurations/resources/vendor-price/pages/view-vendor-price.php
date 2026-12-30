<?php

return [
    'navigation' => [
        'title' => '查看供应商价格表',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '供应商价格已删除',
                    'body'  => '供应商价格已成功删除。',
                ],

                'error' => [
                    'title' => '供应商价格无法删除',
                    'body'  => '该供应商价格正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
