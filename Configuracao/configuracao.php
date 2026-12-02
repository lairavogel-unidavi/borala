<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'bora_la';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'Bora lá';

date_default_timezone_set('America/Sao_Paulo');

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

//never indica que a função não retorna nada, nem mesmo null
function redirecionar(string $caminho): never
{
    header('Location: ' . $caminho);
    exit;
}

//void indica que a função não retorna nada, mas pode retornar null
function mensagem(string $tipo, string $texto): void
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function obterMensagem(): ?array
{
    $resultado = $_SESSION['mensagem'] ?? null;
    unset($_SESSION['mensagem']);
    return $resultado;
}
