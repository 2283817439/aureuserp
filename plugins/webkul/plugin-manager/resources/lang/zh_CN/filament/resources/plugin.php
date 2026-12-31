<?php

return [

    'title' => '插件',

    'table' => [
        'version'             => '版本',
        'dependencies'        => '依赖关系',
        'dependencies_suffix' => ' 依赖',
    ],

    'status' => [
        'installed'     => '已安装',
        'not_installed' => '未安装',
    ],

    'filters' => [
        'installation_status' => '安装状态',
        'all_plugins'         => '全部插件',
        'installed'           => '已安装',
        'not_installed'       => '未安装',
        'active_status'       => '有效状态',
        'author'              => '作者',
        'webkul'              => 'Webkul',
        'third_party'         => '第三方',
    ],

    'actions' => [
        'install' => [
            'title'       => '安装',
            'heading'     => '安装插件 :name',
            'description' => '确定要安装“:name”插件吗？这将运行数据库迁移和种子数据。',
            'submit'      => '安装插件',
        ],
        'uninstall' => [
            'title'      => '卸载',
            'heading'    => '卸载插件',
            'submit'     => '卸载插件',
        ],
    ],

    'notifications' => [
        'installed' => [
            'title' => '插件安装成功',
            'body'  => '“:name”插件已安装。',
        ],
        'installed-failed' => [
            'title' => '安装失败',
        ],
        'uninstalled' => [
            'title' => '插件卸载成功',
            'body'  => '“:name”插件已卸载。',
        ],
        'uninstalled-failed' => [
            'title' => '卸载失败',
        ],
        'uninstalled-blocked' => [
            'title' => '无法卸载插件',
            'body'  => '“:name”插件有已安装的依赖插件，必须先卸载：:dependents。',
        ],
    ],

    'infolist' => [
        'section'  => [
            'plugin'       => ' 插件信息',
            'dependencies' => '依赖关系',
        ],
        'name'         => '插件名称',
        'author'       => '作者',
        'version'      => '版本',
        'dependencies' => '所需插件',
        'dependents'   => '依赖此插件的插件',
        'is_installed' => '安装状态',
        'license'      => '许可证',
        'summary'      => '描述',

        'dependencies-repeater' => [
            'title'        => '所需插件',
            'name'         => '插件名称',
            'is_installed' => '已安装',
            'placeholder'  => '不需要依赖项',
        ],

        'dependents-repeater' => [
            'title'        => '依赖此插件的插件',
            'name'         => '插件名称',
            'is_installed' => '已安装',
            'placeholder'  => '无依赖此插件的插件',
        ],

    ],

    'names' => [
        'accounting'     => '会计',
        'accounts'       => '账户',
        'analytics'      => '数据分析',
        'barcode'        => '条码',
        'blogs'          => '博客',
        'chatter'        => '动态讨论',
        'contacts'       => '联系人',
        'crm'            => '客户关系',
        'employees'      => '员工',
        'fields'         => '自定义字段',
        'full-calendar'  => '日历',
        'inventories'    => '库存',
        'invoices'       => '发票',
        'maintenance'    => '维护',
        'manufacturing'  => '生产制造',
        'partners'       => '合作伙伴',
        'payments'       => '付款',
        'plugin-manager' => '插件管理器',
        'point-of-sale'  => '收银台',
        'products'       => '产品',
        'projects'       => '项目',
        'purchases'      => '采购',
        'recruitments'   => '招聘',
        'sales'          => '销售',
        'security'       => '安全',
        'support'        => '支持',
        'table-views'    => '表格视图',
        'time-off'       => '休假',
        'timesheets'     => '工时表',
        'website'        => '网站',
    ],

    'summaries' => [
        'accounting'     => '管理会计科目表、日记账和财务分录',
        'accounts'       => '核心科目管理与财务设置',
        'analytics'      => '用于业务洞察的报告与仪表盘',
        'barcode'        => '用于库存与生产制造的条码操作应用',
        'blogs'          => '管理博客',
        'chatter'        => '记录的活动日志、消息和跟进',
        'contacts'       => '客户与供应商联系人管理',
        'crm'            => '客户关系管理',
        'employees'      => '员工管理',
        'fields'         => '为资源添加自定义字段',
        'full-calendar'  => '日历视图与活动排期',
        'inventories'    => '库存与仓库管理',
        'invoices'       => '发票生成与管理',
        'maintenance'    => '维护管理',
        'manufacturing'  => '生产制造与生产管理',
        'partners'       => '管理业务合作伙伴',
        'payments'       => '管理付款和交易',
        'plugin-manager' => 'Aureus ERP 插件管理器',
        'point-of-sale'  => '收银终端、班次与订单',
        'products'       => '产品目录与变体管理',
        'projects'       => '项目规划与管理',
        'purchases'      => '采购与采购订单管理',
        'recruitments'   => '申请人跟踪与招聘',
        'sales'          => '销售管道与商机管理',
        'security'       => '角色、权限与访问控制',
        'support'        => '客户支持与工单',
        'table-views'    => '已保存且可自定义的表格视图',
        'time-off'       => '休假管理与跟踪',
        'timesheets'     => '员工工时跟踪',
        'website'        => '面向客户的网站',
    ],

];
