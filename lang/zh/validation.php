<?php

return [
    'required' => '请填写:attribute。',
    'required_if' => '当:other为:value时，请填写:attribute。',
    'string' => ':attribute必须为文字。',
    'array' => ':attribute必须为列表。',
    'email' => '请输入有效的电子邮箱。',
    'integer' => ':attribute必须为整数。',
    'regex' => ':attribute格式不正确。',
    'in' => '请选择有效的:attribute。',
    'image' => ':attribute必须为图片。',
    'mimes' => ':attribute的文件类型必须为 :values。',
    'date' => '请输入有效日期。',
    'after_or_equal' => ':attribute不能早于 :date。',
    'confirmed' => ':attribute确认不一致。',
    'unique' => ':attribute已被使用。',
    'max' => ['string' => ':attribute不能超过 :max 个字符。', 'numeric' => ':attribute不能超过 :max。', 'file' => ':attribute不能超过 :max KB。', 'array' => ':attribute不能超过 :max 项。'],
    'min' => ['string' => ':attribute至少需要 :min 个字符。', 'numeric' => ':attribute不能少于 :min。', 'file' => ':attribute不能小于 :min KB。', 'array' => ':attribute至少需要 :min 项。'],
    'attributes' => ['name' => '姓名', 'email' => '电子邮箱', 'phone' => '电话号码', 'participants' => '参加人数', 'package' => '体验课程', 'date' => '日期', 'fabric_option' => '布料形式', 'subject' => '主题', 'message' => '消息'],
];
