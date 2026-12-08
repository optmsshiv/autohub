<?php
class Validator
{
    public static function required($in, $fields)
    {
        foreach ($fields as $f) {
            if (!isset($in[$f]) || trim((string)$in[$f]) === '') throw new Exception(ucfirst(str_replace('_', ' ', $f)) . ' is required');
        }
    }
    public static function email($v)
    {
        if (!filter_var($v, FILTER_VALIDATE_EMAIL)) throw new Exception('Valid email is required');
    }
    public static function slug($v)
    {
        if (!preg_match('/^[a-z0-9-]+$/', $v)) throw new Exception('Slug must be lowercase letters, numbers and hyphen only');
    }
    public static function role($v)
    {
        $ok = ['SUPER_ADMIN', 'TENANT_ADMIN', 'MANAGER', 'CASHIER', 'ACCOUNTANT', 'INVENTORY', 'SALES'];
        if (!in_array($v, $ok)) throw new Exception('Invalid role');
    }
}
