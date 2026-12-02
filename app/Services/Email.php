<?php
// SERVICE: Email
// Um "serviço" faz um trabalho específico para o Controller.
// Aqui: enviar o e-mail usando a biblioteca PHPMailer.

use PHPMailer\PHPMailer\PHPMailer;

class Email
{
    // Devolve true se o e-mail saiu e false se não saiu.
    public static function enviar($nome, $email, $fone, $assunto, $mensagem)
    {
        $config = require __DIR__ . '/../../config/config.php';
        $smtp = $config['email'];
        $autoload = __DIR__ . '/../../vendor/autoload.php';

        // Sem credenciais ou sem "composer install" não há como enviar.
        if ($smtp['usuario'] === '' || $smtp['senha'] === '' || !file_exists($autoload)) {
            return false;
        }

        // Carrega as bibliotecas instaladas pelo Composer.
        require_once $autoload;

        // "true" faz o PHPMailer lançar exceção quando houver erro.
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $smtp['host'];
            $mail->Port       = $smtp['porta'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtp['usuario'];
            $mail->Password   = $smtp['senha'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Timeout    = 10;       // espera no máximo 10 segundos
            $mail->CharSet    = 'UTF-8';  // para os acentos saírem certos

            // Quem envia é a conta autenticada. O e-mail do visitante vai em
            // "responder para": ao clicar em Responder, a resposta vai a ele.
            $mail->setFrom($smtp['usuario'], 'Site Ki detalhe');
            $mail->addAddress($smtp['destino']);
            $mail->addReplyTo($email, $nome);

            // Texto puro: o que o visitante digitou não vira HTML.
            $mail->isHTML(false);
            $mail->Subject = "Contato pelo site: $nome";
            $mail->Body    = "Nome: $nome\nE-mail: $email\nTelefone: $fone\n\n$mensagem";

            $mail->send();
            return true;
        } catch (Exception $e) {
            // O detalhe do erro vai para o terminal do servidor, não ao visitante.
            error_log('Erro no e-mail: ' . $mail->ErrorInfo);
            return false;
        }
    }
}
