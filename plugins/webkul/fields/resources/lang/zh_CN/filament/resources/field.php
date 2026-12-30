<?php

return [
    'navigation' => [
        'title' => '自定义字段',
    ],

    'form' => [
        'sections' => [
            'general' => [
                'fields' => [
                    'name'              => '名称',
                    'code'              => '代码',
                    'code-helper-text'  => '代码必须以字母或下划线开头，且只能包含字母、数字和下划线。',
                ],
            ],

            'options' => [
                'title' => '选项',

                'fields' => [
                    'add-option' => '添加选项',
                ],
            ],

            'form-settings' => [
                'title' => '表单设置',

                'field-sets' => [
                    'validations' => [
                        'title' => '验证',

                        'fields' => [
                            'validation'     => '验证',
                            'field'          => '字段',
                            'value'          => '值',
                            'add-validation' => '添加验证',
                        ],
                    ],

                    'additional-settings' => [
                        'title' => '附加设置',

                        'fields' => [
                            'setting'     => '设置',
                            'value'       => '值',
                            'color'       => '颜色',
                            'add-setting' => '添加设置',

                            'color-options' => [
                                'danger'    => '危险',
                                'info'      => '信息',
                                'primary'   => '主要',
                                'secondary' => '次要',
                                'warning'   => '警告',
                                'success'   => '成功',
                            ],

                            'grid-options' => [
                                'row'    => '行',
                                'column' => '列',
                            ],

                            'input-modes' => [
                                'text'     => '文本',
                                'email'    => '电子邮箱',
                                'numeric'  => '数值',
                                'integer'  => '整数',
                                'password' => '密码',
                                'tel'      => '电话',
                                'url'      => 'URL',
                                'color'    => '颜色',
                                'none'     => '无',
                                'decimal'  => '小数',
                                'search'   => '搜索',
                                'url'      => 'URL',
                            ],
                        ],
                    ],
                ],

                'validations' => [
                    'common' => [
                        'gt'                   => '大于',
                        'gte'                  => '大于或等于',
                        'lt'                   => '小于',
                        'lte'                  => '小于或等于',
                        'max-size'             => '最大尺寸',
                        'min-size'             => '最小尺寸',
                        'multiple-of'          => '倍数',
                        'nullable'             => '可为空',
                        'prohibited'           => '禁止',
                        'prohibited-if'        => '禁止条件',
                        'prohibited-unless'    => '除非满足否则禁止',
                        'prohibits'            => '禁止',
                        'required'             => '必填',
                        'required-if'          => '条件必填',
                        'required-if-accepted' => '接受时必填',
                        'required-unless'      => '除非时必填',
                        'required-with'        => '与之同时必填',
                        'required-with-all'    => '与全部同时必填',
                        'required-without'     => '无之必填',
                        'required-without-all' => '无全部时必填',
                        'rules'                => '自定义规则',
                        'unique'               => '唯一',
                    ],

                    'text' => [
                        'alpha-dash'        => '字母、数字、破折号和下划线',
                        'alpha-num'         => '字母和数字',
                        'ascii'             => 'ASCII',
                        'doesnt-end-with'   => '不以……结尾',
                        'doesnt-start-with' => '不以……开头',
                        'ends-with'         => '以……结尾',
                        'filled'            => '已填补',
                        'ip'                => 'IP',
                        'ipv4'              => 'IPv4',
                        'ipv6'              => 'IPv6',
                        'length'            => '长度',
                        'mac-address'       => 'MAC 地址',
                        'max-length'        => '最大长度',
                        'min-length'        => '最小长度',
                        'regex'             => '正则表达式',
                        'starts-with'       => '以…开头',
                        'ulid'              => 'ULID',
                        'uuid'              => 'UUID',
                    ],

                    'textarea' => [
                        'filled'     => '已填补',
                        'max-length' => '最大长度',
                        'min-length' => '最小长度',
                    ],

                    'select' => [
                        'different'  => '不同',
                        'exists'     => '存在',
                        'in'         => '入',
                        'not-in'     => '不在其中',
                        'same'       => '相同',
                    ],

                    'radio' => [],

                    'checkbox' => [
                        'accepted' => '已接受',
                        'declined' => '已拒绝',
                    ],

                    'toggle' => [
                        'accepted' => '已接受',
                        'declined' => '已拒绝',
                    ],

                    'checkbox-list' => [
                        'in'        => '入',
                        'max-items' => '最大条目数',
                        'min-items' => '最小条目数',
                    ],

                    'datetime' => [
                        'after'           => '之后',
                        'after-or-equal'  => '之后或等于',
                        'before'          => '之前',
                        'before-or-equal' => '之前或等于',
                    ],

                    'editor' => [
                        'filled'     => '已填补',
                        'max-length' => '最大长度',
                        'min-length' => '最小长度',
                    ],

                    'markdown' => [
                        'filled'     => '已填补',
                        'max-length' => '最大长度',
                        'min-length' => '最小长度',
                    ],

                    'color' => [
                        'hex-color' => '十六进制颜色',
                    ],
                ],

                'settings' => [
                    'text' => [
                        'autocapitalize'    => '自动大写首字母',
                        'autocomplete'      => '自动完成',
                        'autofocus'         => '自动聚焦',
                        'default'           => '默认值',
                        'disabled'          => '已禁用',
                        'helper-text'       => '帮助文本',
                        'hint'              => '提示',
                        'hint-color'        => '提示颜色',
                        'hint-icon'         => '提示图标',
                        'id'                => 'ID',
                        'input-mode'        => '输入模式',
                        'mask'              => '掩码',
                        'placeholder'       => '占位文本',
                        'prefix'            => '前缀',
                        'prefix-icon'       => '前缀图标',
                        'prefix-icon-color' => '前缀图标颜色',
                        'read-only'         => '只读',
                        'step'              => '步骤',
                        'suffix'            => '后缀',
                        'suffix-icon'       => '后缀图标',
                        'suffix-icon-color' => '后缀图标颜色',
                    ],

                    'textarea' => [
                        'autofocus'     => '自动聚焦',
                        'autosize'      => '自动调整大小',
                        'cols'          => '列',
                        'default'       => '默认值',
                        'disabled'      => '已禁用',
                        'helper-text'   => '帮助文本',
                        'hint'          => '提示',
                        'hint-color'    => '提示颜色',
                        'hint-icon'     => '提示图标',
                        'id'            => 'ID',
                        'placeholder'   => '占位文本',
                        'read-only'     => '只读',
                        'rows'          => '行数',
                    ],

                    'select' => [
                        'default'                   => '默认值',
                        'disabled'                  => '已禁用',
                        'helper-text'               => '帮助文本',
                        'hint'                      => '提示',
                        'hint-color'                => '提示颜色',
                        'hint-icon'                 => '提示图标',
                        'id'                        => 'ID',
                        'loading-message'           => '加载消息',
                        'no-search-results-message' => '无搜索结果提示',
                        'options-limit'             => '选项上限',
                        'preload'                   => '预加载',
                        'searchable'                => '可搜索',
                        'search-debounce'           => '搜索防抖',
                        'searching-message'         => '搜索中提示',
                        'search-prompt'             => '搜索提示',
                    ],

                    'radio' => [
                        'default'     => '默认值',
                        'disabled'    => '已禁用',
                        'helper-text' => '帮助文本',
                        'hint'        => '提示',
                        'hint-color'  => '提示颜色',
                        'hint-icon'   => '提示图标',
                        'id'          => 'ID',
                    ],

                    'checkbox' => [
                        'default'     => '默认值',
                        'disabled'    => '已禁用',
                        'helper-text' => '帮助文本',
                        'hint'        => '提示',
                        'hint-color'  => '提示颜色',
                        'hint-icon'   => '提示图标',
                        'id'          => 'ID',
                        'inline'      => '行内',
                    ],

                    'toggle' => [
                        'default'     => '默认值',
                        'disabled'    => '已禁用',
                        'helper-text' => '帮助文本',
                        'hint'        => '提示',
                        'hint-color'  => '提示颜色',
                        'hint-icon'   => '提示图标',
                        'id'          => 'ID',
                        'off-color'   => '关闭颜色',
                        'off-icon'    => '关闭图标',
                        'on-color'    => '开启颜色',
                        'on-icon'     => '开启图标',
                    ],

                    'checkbox-list' => [
                        'bulk-toggleable'           => '可批量切换',
                        'columns'                   => '列',
                        'default'                   => '默认值',
                        'disabled'                  => '已禁用',
                        'grid-direction'            => '网格方向',
                        'helper-text'               => '帮助文本',
                        'hint'                      => '提示',
                        'hint-color'                => '提示颜色',
                        'hint-icon'                 => '提示图标',
                        'id'                        => 'ID',
                        'max-items'                 => '最大条目数',
                        'min-items'                 => '最小条目数',
                        'no-search-results-message' => '无搜索结果提示',
                        'searchable'                => '可搜索',
                    ],

                    'datetime' => [
                        'close-on-date-selection' => '选择日期后关闭',
                        'default'                 => '默认值',
                        'disabled'                => '已禁用',
                        'disabled-dates'          => '禁用日期',
                        'display-format'          => '显示格式',
                        'first-day-of-week'       => '一周的第一天',
                        'format'                  => '格式',
                        'helper-text'             => '帮助文本',
                        'hint'                    => '提示',
                        'hint-color'              => '提示颜色',
                        'hint-icon'               => '提示图标',
                        'hours-step'              => '小时步长',
                        'id'                      => 'ID',
                        'locale'                  => '区域设置',
                        'minutes-step'            => '分钟步长',
                        'seconds'                 => '秒',
                        'seconds-step'            => '秒步长',
                        'timezone'                => '时区',
                        'week-starts-on-monday'   => '一周从周一开始',
                        'week-starts-on-sunday'   => '一周从周日开始',
                    ],

                    'editor' => [
                        'default'      => '默认值',
                        'disabled'     => '已禁用',
                        'helper-text'  => '帮助文本',
                        'hint'         => '提示',
                        'hint-color'   => '提示颜色',
                        'hint-icon'    => '提示图标',
                        'id'           => 'ID',
                        'placeholder'  => '占位文本',
                        'read-only'    => '只读',
                    ],

                    'markdown' => [
                        'default'      => '默认值',
                        'disabled'     => '已禁用',
                        'helper-text'  => '帮助文本',
                        'hint'         => '提示',
                        'hint-color'   => '提示颜色',
                        'hint-icon'    => '提示图标',
                        'id'           => 'ID',
                        'placeholder'  => '占位文本',
                        'read-only'    => '只读',
                    ],

                    'color' => [
                        'default'     => '默认值',
                        'disabled'    => '已禁用',
                        'helper-text' => '帮助文本',
                        'hint'        => '提示',
                        'hint-color'  => '提示颜色',
                        'hint-icon'   => '提示图标',
                        'hsl'         => 'HSL',
                        'id'          => 'ID',
                        'rgb'         => 'RGB',
                        'rgba'        => 'RGBA',
                    ],

                    'file' => [
                        'accepted-file-types'                   => '接受的文件类型',
                        'append-files'                          => '附加文件',
                        'deletable'                             => '可删除',
                        'directory'                             => '目录',
                        'downloadable'                          => '可下载',
                        'fetch-file-information'                => '获取文件信息',
                        'file-attachments-directory'            => '文件附件目录',
                        'file-attachments-visibility'           => '文件附件可见性',
                        'image'                                 => '图片',
                        'image-crop-aspect-ratio'               => '图片裁剪宽高比',
                        'image-editor'                          => '图片编辑器',
                        'image-editor-aspect-ratios'            => '图片编辑器宽高比',
                        'image-editor-empty-fill-color'         => '图片编辑器空白填充颜色',
                        'image-editor-mode'                     => '图片编辑器模式',
                        'image-preview-height'                  => '图片预览高度',
                        'image-resize-mode'                     => '图片调整大小模式',
                        'image-resize-target-height'            => '图片调整大小目标高度',
                        'image-resize-target-width'             => '图片调整大小目标宽度',
                        'loading-indicator-position'            => '加载指示器位置',
                        'move-files'                            => '移动文件',
                        'openable'                              => '可打开',
                        'orient-images-from-exif'               => '根据 EXIF 校正图片方向',
                        'panel-aspect-ratio'                    => '面板宽高比',
                        'panel-layout'                          => '面板布局',
                        'previewable'                           => '可预览',
                        'remove-uploaded-file-button-position'  => '移除已上传文件按钮位置',
                        'reorderable'                           => '可重新排序',
                        'store-files'                           => '存储文件',
                        'upload-button-position'                => '上传按钮位置',
                        'uploading-message'                     => '上传中消息',
                        'upload-progress-indicator-position'    => '上传进度指示器位置',
                        'visibility'                            => '可见性',
                    ],
                ],
            ],

            'table-settings' => [
                'title' => '餐桌设置',

                'fields' => [
                    'use-in-table'  => '在表格中使用',
                    'setting'       => '设置',
                    'value'         => '值',
                    'color'         => '颜色',
                    'alignment'     => '对齐',
                    'font-weight'   => '字重',
                    'icon-position' => '图标位置',
                    'size'          => '尺寸',
                    'add-setting'   => '添加设置',

                    'color-options' => [
                        'danger'    => '危险',
                        'info'      => '信息',
                        'primary'   => '主要',
                        'secondary' => '次要',
                        'warning'   => '警告',
                        'success'   => '成功',
                    ],

                    'alignment-options' => [
                        'start'   => '开始',
                        'left'    => '左',
                        'center'  => '居中',
                        'end'     => '结束',
                        'right'   => '右',
                        'justify' => '两端对齐',
                        'between' => '介于',
                    ],

                    'font-weight-options' => [
                        'thin'        => '细',
                        'extra-light' => '特细',
                        'light'       => '细体',
                        'normal'      => '正常',
                        'medium'      => '媒介',
                        'semi-bold'   => '半粗体',
                        'bold'        => '粗体',
                        'extra-bold'  => '特粗',
                        'black'       => '黑色',
                    ],

                    'icon-position-options' => [
                        'before'  => '之前',
                        'after'   => '之后',
                    ],

                    'size-options' => [
                        'extra-small' => '特小',
                        'small'       => '小',
                        'medium'      => '媒介',
                        'large'       => '大',
                    ],
                ],

                'settings' => [
                    'common' => [
                        'align-end'              => '末端对齐',
                        'alignment'              => '对齐',
                        'align-start'            => '起始对齐',
                        'badge'                  => '工牌',
                        'boolean'                => '布尔值',
                        'color'                  => '颜色',
                        'copyable'               => '可复制',
                        'copy-message'           => '复制消息',
                        'copy-message-duration'  => '复制消息时长',
                        'default'                => '默认',
                        'filterable'             => '可筛选',
                        'groupable'              => '可分组',
                        'grow'                   => '增长',
                        'icon'                   => '图标',
                        'icon-color'             => '图标颜色',
                        'icon-position'          => '图标位置',
                        'label'                  => '标签',
                        'limit'                  => '限制',
                        'line-clamp'             => '行数限制',
                        'money'                  => '金额',
                        'placeholder'            => '占位文本',
                        'prefix'                 => '前缀',
                        'searchable'             => '可搜索',
                        'size'                   => '尺寸',
                        'sortable'               => '可排序',
                        'suffix'                 => '后缀',
                        'toggleable'             => '可切换',
                        'tooltip'                => '工具提示',
                        'vertical-alignment'     => '垂直对齐',
                        'vertically-align-start' => '垂直起始对齐',
                        'weight'                 => '重量',
                        'width'                  => '宽度',
                        'words'                  => '字数',
                        'wrap-header'            => '表头换行',
                        'column-span'            => '列跨度',
                        'helper-text'            => '帮助文本',
                        'hint'                   => '提示',
                        'hint-color'             => '提示颜色',
                        'hint-icon'              => '提示图标',
                    ],

                    'datetime' => [
                        'date'              => '日期',
                        'date-time'         => '日期时间',
                        'date-time-tooltip' => '日期时间提示',
                        'since'             => '自',
                    ],
                ],
            ],

            'infolist-settings' => [
                'title' => '信息列表设置',

                'fields' => [
                    'setting'       => '设置',
                    'value'         => '值',
                    'color'         => '颜色',
                    'font-weight'   => '字重',
                    'icon-position' => '图标位置',
                    'size'          => '尺寸',
                    'add-setting'   => '添加设置',

                    'color-options' => [
                        'danger'    => '危险',
                        'info'      => '信息',
                        'primary'   => '主要',
                        'secondary' => '次要',
                        'warning'   => '警告',
                        'success'   => '成功',
                    ],

                    'font-weight-options' => [
                        'thin'        => '细',
                        'extra-light' => '特细',
                        'light'       => '细体',
                        'normal'      => '正常',
                        'medium'      => '媒介',
                        'semi-bold'   => '半粗体',
                        'bold'        => '粗体',
                        'extra-bold'  => '特粗',
                        'black'       => '黑色',
                    ],

                    'icon-position-options' => [
                        'before'  => '之前',
                        'after'   => '之后',
                    ],

                    'size-options' => [
                        'extra-small' => '特小',
                        'small'       => '小',
                        'medium'      => '媒介',
                        'large'       => '大',
                    ],
                ],

                'settings' => [
                    'common' => [
                        'align-end'              => '末端对齐',
                        'alignment'              => '对齐',
                        'align-start'            => '起始对齐',
                        'badge'                  => '工牌',
                        'boolean'                => '布尔值',
                        'color'                  => '颜色',
                        'copyable'               => '可复制',
                        'copy-message'           => '复制消息',
                        'copy-message-duration'  => '复制消息时长',
                        'default'                => '默认',
                        'filterable'             => '可筛选',
                        'groupable'              => '可分组',
                        'grow'                   => '增长',
                        'icon'                   => '图标',
                        'icon-color'             => '图标颜色',
                        'icon-position'          => '图标位置',
                        'label'                  => '标签',
                        'limit'                  => '限制',
                        'line-clamp'             => '行数限制',
                        'money'                  => '金额',
                        'placeholder'            => '占位文本',
                        'prefix'                 => '前缀',
                        'searchable'             => '可搜索',
                        'size'                   => '尺寸',
                        'sortable'               => '可排序',
                        'suffix'                 => '后缀',
                        'toggleable'             => '可切换',
                        'tooltip'                => '工具提示',
                        'vertical-alignment'     => '垂直对齐',
                        'vertically-align-start' => '垂直起始对齐',
                        'weight'                 => '重量',
                        'width'                  => '宽度',
                        'words'                  => '字数',
                        'wrap-header'            => '表头换行',
                        'column-span'            => '列跨度',
                        'helper-text'            => '帮助文本',
                        'hint'                   => '提示',
                        'hint-color'             => '提示颜色',
                        'hint-icon'              => '提示图标',
                    ],

                    'datetime' => [
                        'date'              => '日期',
                        'date-time'         => '日期时间',
                        'date-time-tooltip' => '日期时间提示',
                        'since'             => '自',
                    ],

                    'checkbox-list' => [
                        'separator'                => '分隔符',
                        'list-with-line-breaks'    => '带换行的列表',
                        'bulleted'                 => '项目符号',
                        'limit-list'               => '限制列表',
                        'expandable-limited-list'  => '可展开的有限列表',
                    ],

                    'select' => [
                        'separator'                => '分隔符',
                        'list-with-line-breaks'    => '带换行的列表',
                        'bulleted'                 => '项目符号',
                        'limit-list'               => '限制列表',
                        'expandable-limited-list'  => '可展开的有限列表',
                    ],

                    'checkbox' => [
                        'boolean'     => '布尔值',
                        'false-icon'  => '否时图标',
                        'true-icon'   => '真图标',
                        'true-color'  => '真色',
                        'false-color' => '否时颜色',
                    ],

                    'toggle' => [
                        'boolean'     => '布尔值',
                        'false-icon'  => '否时图标',
                        'true-icon'   => '真图标',
                        'true-color'  => '真色',
                        'false-color' => '否时颜色',
                    ],
                ],
            ],

            'settings' => [
                'title' => '设置',

                'fields' => [
                    'type'           => '类型',
                    'input-type'     => '输入类型',
                    'is-multiselect' => '是否多选',
                    'sort-order'     => '排序顺序',

                    'type-options' => [
                        'text'          => '文本输入',
                        'textarea'      => '多行文本框',
                        'select'        => '选择',
                        'checkbox'      => '复选框',
                        'radio'         => '单选',
                        'toggle'        => '切换',
                        'checkbox-list' => '复选框列表',
                        'datetime'      => '日期时间选择器',
                        'editor'        => '富文本编辑器',
                        'markdown'      => 'Markdown 编辑器',
                        'color'         => '颜色选择器',
                    ],

                    'input-type-options' => [
                        'text'     => '文本',
                        'email'    => '电子邮箱',
                        'numeric'  => '数值',
                        'integer'  => '整数',
                        'password' => '密码',
                        'tel'      => '电话',
                        'url'      => 'URL',
                        'color'    => '颜色',
                    ],
                ],
            ],

            'resource' => [
                'title' => '资源',

                'fields' => [
                    'plugin'   => '插件',
                    'resource' => '资源',
                ],
            ],
        ],
    ],

    'table' => [
        'columns' => [
            'code'       => '代码',
            'name'       => '名称',
            'type'       => '类型',
            'resource'   => '资源',
            'created-at' => '创建时间',
        ],

        'groups' => [
        ],

        'filters' => [
            'type'     => '类型',
            'resource' => '资源',

            'type-options' => [
                'text'          => '文本输入',
                'textarea'      => '多行文本框',
                'select'        => '选择',
                'checkbox'      => '复选框',
                'radio'         => '单选',
                'toggle'        => '切换',
                'checkbox-list' => '复选框列表',
                'datetime'      => '日期时间选择器',
                'editor'        => '富文本编辑器',
                'markdown'      => 'Markdown 编辑器',
                'color'         => '颜色选择器',
            ],
        ],

        'actions' => [
            'restore' => [
                'notification' => [
                    'title' => '字段已恢复',
                    'body'  => '字段已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '字段已删除',
                    'body'  => '字段已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '字段已强制删除',
                    'body'  => '字段已成功强制删除。',
                ],
            ],
        ],

        'bulk-actions' => [
            'restore' => [
                'notification' => [
                    'title' => '字段已恢复',
                    'body'  => '字段已成功恢复。',
                ],
            ],

            'delete' => [
                'notification' => [
                    'title' => '字段已删除',
                    'body'  => '字段已成功删除。',
                ],
            ],

            'force-delete' => [
                'notification' => [
                    'title' => '字段已强制删除',
                    'body'  => '字段已成功强制删除。',
                ],
            ],
        ],
    ],
];
