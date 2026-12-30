<?php

return [
    'add-column' => [
        'stage'         => '添加阶段',
        'activity-type' => '添加活动类型',
        'add'           => '添加',
        'created'       => '「:name」已添加',
        'exists'        => '「:name」已存在',
    ],

    'column-actions' => [
        'add'                => '添加到 :name',
        'settings'           => '设置：:name',
        'edit'               => '编辑',
        'delete'             => '删除',
        'name'               => '名称',
        'edit-heading'       => '编辑「:name」',
        'delete-heading'     => '删除“:name”？',
        'delete-description' => '此操作无法撤销。',
        'saved'              => '「:name」已保存',
        'deleted'            => '「:name」已删除',

        'in-use' => [
            'title' => '“:name”无法删除',
            'body'  => '它仍有 :count 条记录。请先将其移至另一列。|它仍有 :count 条记录。请先将它们移至另一列。',
        ],
    ],

    'empty' => [
        'heading'           => '这里尚无内容',
        'description'       => '将卡片拖到此处或新建一张。',
        'board-heading'     => '无记录可显示',
        'board-description' => '没有内容符合此视图或当前筛选条件。',
    ],

    'choose-group' => [
        'heading'     => '选择分组方式',
        'description' => '看板视图每组显示一列。在「分组依据」中选择字段以查看看板。',
    ],

    'progress' => [
        'label' => '此阶段的活动',
        'total' => '预期收入',
    ],

    'load-more' => '加载更多（剩余 :count 条）',
];
