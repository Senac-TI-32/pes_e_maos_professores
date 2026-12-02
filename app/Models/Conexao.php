<?php

// MODEL: Conecão
// Abre a conexão com o banco de dados

class Conexao
{
    public static function abrir()
    {

        $config = require __DIR__ . '/../../config/config.php';
        $db = $config['db'];

        $endBanco = "mysql:host={$db['host']};port={$db['porta']};dbname={$db['banco']};charset=utf8mb4";

        return new PDO($endBanco, $db['usuario'], $db['senha'], [
            // Se algo der errado, PDO lance exceção de erro
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

    }
}
