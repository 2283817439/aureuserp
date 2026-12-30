<?php

return [

    'uninstall' => [
        'title'   => '卸载确认',
        'message' => '您确定要卸载 :name 插件吗？',
        'warning' => '⚠️ 此操作无法撤销，并将永久删除数据。',
    ],

    'dependents' => [
        'title'         => '依赖的插件',
        'description'   => '这些插件依赖于此插件。必须先卸载任何已安装的依赖插件。',
        'installed'     => '已安装',
        'not_installed' => '未安装',
    ],

    'dependency_warning' => [
        'title'   => '需要操作',
        'message' => '⚠️ 请先卸载以下依赖插件，再卸载 :name。',
    ],

    'data_impact' => [
        'title'       => '数据影响',
        'description' => '以下数据库表包含将被永久删除的数据。',
        'records'     => ':count 条记录',
    ],

];
