<?php

return [
    'notification' => [
        'title' => '包裹已更新',
        'body'  => '包裹已成功更新。',
    ],

    'header-actions' => [
        'print' => [
            'label' => '打印',

            'actions' => [
                'without-content' => [
                    'label' => '打印条码',
                ],

                'with-content' => [
                    'label' => '打印带内容的条码',
                ],
            ],
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '包裹已删除',
                    'body'  => '包裹已成功删除。',
                ],

                'error' => [
                    'title' => '包裹无法删除',
                    'body'  => '该包裹正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
