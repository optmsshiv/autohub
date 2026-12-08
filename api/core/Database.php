<?php
class Database
{
    private static $pdo = null;
    public static function get()
    {
        if (self::$pdo) return self::$pdo;
        $c = require __DIR__ . '/../../config/database.php';
        $dsn = $c['driver'] === 'pgsql' ? "pgsql:host={$c['host']};dbname={$c['database']}" : "mysql:host={$c['host']};dbname={$c['database']};charset={$c['charset']}";
        self::$pdo = new PDO($dsn, $c['username'], $c['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        return self::$pdo;
    }
    public static function query($sql, $p = [])
    {
        $s = self::get()->prepare($sql);
        $s->execute($p);
        return $s;
    }
    public static function select($sql, $p = [])
    {
        return self::query($sql, $p)->fetchAll();
    }
    public static function selectOne($sql, $p = [])
    {
        return self::query($sql, $p)->fetch();
    }
}
