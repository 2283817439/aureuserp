<?php

return [
    'setup' => [
        'title'   => '附件',
        'tooltip' => '上传附件',

        'modal-submit-action-label' => '上传',

        'form' => [
            'fields' => [
                'files'                  => '文件',
                'attachment-helper-text' => '最大文件大小：10MB。允许的类型：图片、PDF、Word、Excel、文本',

                'actions' => [
                    'delete' => [
                        'title' => '文件已删除',
                        'body'  => '文件已成功删除。',
                    ],
                ],
            ],
        ],

        'actions' => [
            'notification' => [
                'success' => [
                    'title' => '附件已上传',
                    'body'  => '附件上传成功。',
                ],

                'warning'  => [
                    'title' => '没有新文件',
                    'body'  => '所有文件均已上传。',
                ],

                'error' => [
                    'title' => '附件上传错误',
                    'body'  => '上传附件失败 ',
                ],
            ],
        ],
    ],
];
