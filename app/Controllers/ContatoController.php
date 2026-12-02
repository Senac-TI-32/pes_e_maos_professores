<?php
// CONTROLLER: ContatoController
// Recebe os dados do formulário e coordena:
// validar -> salvar no banco (Model) -> enviar e-mail (Service) -> responder.

class ContatoController
{

    public function enviar()
    {

        // Este endereço só aceita envio de dados (POST).
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responder(false, 'Método não permitido.', 405);
            return;
        }

        // O JavaScript manda JSON no corpo do pedido
        $dados = json_decode(file_get_contents('php://input'), true);


        // trim() tira espaços do começo e do fim.
        $nome       = trim((string) ($dados['nome'] ?? ''));
        $email      = trim((string) ($dados['email'] ?? ''));
        $fone       = trim((string) ($dados['fone'] ?? ''));
        $assunto    = trim((string) ($dados['assunto'] ?? ''));
        $mensagem   = trim((string) ($dados['mensagem'] ?? ''));


        // Validar no servidor é obrigatório
        if ($nome === '' || $email === '' || $fone === '' || $mensagem === '') {
            $this->responder(false, 'Todos os campos são obrigatórios.', 422);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->responder(false, 'Informe um e-mail válido.', 422);
            return;
        }

        // 1) Salvar a mensagem não se perde se o e-mail falhar.
        try {
            $id = Mensagem::salvar($nome, $email, $fone, $assunto, $mensagem);
        } catch (PDOException $e) {
            error_log('Erro no banco: ' . $e->getMessage());
            $this->responder(false, 'Não foi possível salvar sua mensagem.', 500);
            return;
        }

        // 2) Depois tenta enviar o e-mail.
        if (!Email::enviar($nome, $email, $fone, $assunto, $mensagem)) {
            $this->responder(true, 'Mensagem salva! O e-mail não foi enviado agora.');
            return;
        }

        // 3) Registra no banco que o e-mail saiu.
        try {
            Mensagem::marcarComoEnviada($id);
        } catch (PDOException $e) {
            error_log('Erro no banco: ' . $e->getMessage());
        }

        $this->responder(true, 'Mensagem enviada com sucesso!');
    }

    // Devolve a resposta em JSON, que o JavaScript sabe ler.
    private function responder($status, $mensagem, $codigo = 200)
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => $status, 'mensagem' => $mensagem]);
    }
}
