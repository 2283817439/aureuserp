<?php

return [
    'form' => [
        'sections' => [
            'fields' => [
                'title'            => '标题',
                'name'             => '名称',
                'type'             => '类型',
                'create-type'      => '创建类型',
                'duration'         => '时长',
                'start-date'       => '开始日期',
                'end-date'         => '结束日期',
                'display-type'     => '显示类型',
                'description'      => '描述',
                'attachments'      => '附件',
                'file'             => '文件',
                'file-helper-text' => '接受的格式：PDF、DOC、DOCX、TXT、PNG、JPEG 和 WEBP。每个文件最大 10 MB。',
                'attachment-name'  => '标签',
                'add-attachment'   => '添加附件',
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'title'        => '标题',
            'start-date'   => '开始日期',
            'end-date'     => '结束日期',
            'display-type' => '显示类型',
            'description'  => '描述',
            'created-by'   => '创建人',
            'attachments'  => '附件',
            'created-at'   => '创建时间',
            'updated-at'   => '更新时间',
        ],

        'groups' => [
            'group-by-type'         => '分组类型',
            'group-by-display-type' => '分组显示类型',
        ],

        'header-actions' => [
            'add-resume' => '添加简历',
        ],

        'filters' => [
            'type'            => '类型',
            'start-date-from' => '开始日期自',
            'start-date-to'   => '开始日期至',
            'created-from'    => '创建来源',
            'created-to'      => '创建至',
        ],

        'actions' => [
            'edit' => [
                'notification' => [
                    'title' => '简历已更新',
                    'body'  => '简历已成功更新。',
                ],
            ],

            'create' => [
                'notification' => [
                    'title' => '简历已创建',
                    'body'  => '简历已成功创建。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '简历已删除',
                    'body'  => '简历已成功删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'delete' => [
                'notification' => [
                    'title' => '简历已删除',
                    'body'  => '这些简历已成功删除。',
                ],
            ],
        ],
    ],

    'infolist' => [
        'entries' => [
            'title'           => '标题',
            'display-type'    => '显示类型',
            'type'            => '类型',
            'description'     => '描述',
            'duration'        => '时长',
            'start-date'      => '开始日期',
            'end-date'        => '结束日期',
            'attachments'     => '附件',
            'file'            => '文件',
            'attachment-name' => '标签',
        ],
    ],
];
