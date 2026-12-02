<?php



class Mensagem
{

    public static function salvar($nome, $email, $fone, $assunto, $mensagem)
    {

        $pdo = Conexao::abrir();

        $sql = $pdo->prepare(
            'INSERT INTO tbl_contato (  nome_contato, 
                                        email_contato,
                                        telefone_contato,
                                        assunto_contato,
                                        mensagem_contato,
                                        status_contato)
            VALUE (?, ?, ?, ?, ?, ?)'
        );

        $sql->execute([$nome, $email, $fone, $assunto, $mensagem, 'Pendente']);

        return (int) $pdo->lastInsertId();
    }

    // Marca que o e-mail desta mensagem foi enviado.
    public static function marcarComoEnviada($id)
    {
        $sql = Conexao::abrir()->prepare(
            'UPDATE tbl_contato SET status_contato = ? WHERE id_contato = ?'
        );
        $sql->execute(['Enviado', $id]);
    }
}
