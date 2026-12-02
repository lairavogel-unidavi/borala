<?php
declare(strict_types=1);
require_once __DIR__ . '/configuracao.php';

//final class não pode ser herdada
final class Banco
{
    private static ?PDO $conexao = null;
    public static function conexao(): PDO
    {
        if (self::$conexao === null) {
            self::$conexao = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }
        return self::$conexao;
    }
}
