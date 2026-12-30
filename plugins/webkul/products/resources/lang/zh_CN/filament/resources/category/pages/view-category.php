<?php

return [
    'header-actions' => [
        'delete' => [
            'notification' => [
                'success' => [
                    'title' => '类别已删除',
                    'body'  => '类别已成功删除。',
                ],

                'error' => [
                    'title' => '类别无法删除',
                    'body'  => '该类别正在使用中，无法删除。',
                ],
            ],
        ],
    ],
];
