<?php

// VIEW: Contato (Form e Mapa)


?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($dados['titulo'] ?? 'Ki detalhe - pés e mãos') ?> - Contato</title>
    <meta name="description" content="<?= htmlspecialchars($dados['descricao']) ?>">
    <meta name="keywords" content="estestica, pedicure">
    <meta property="og:title" content="<?= htmlspecialchars($dados['titulo'] ?? 'Ki detalhe - pés e mãos') ?> - Contato">
    <meta property="og:description" content="<?= htmlspecialchars($dados['descricao']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.kidetalhe.com.br">
    <meta property="og:image" content="https://www.kidetalhe.com.br/src/img/image.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($dados['titulo'] ?? 'Ki detalhe - pés e mãos') ?> - Contato">
    <meta name="twitter:description" content="<?= htmlspecialchars($dados['descricao']) ?>">
    <meta name="twitter:image" content="https://www.example.com/src/img/image.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bonheur+Royale&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="src/css/style.css">
    <script src="./src/js/lucide.min.js"></script>
    <script src="./src/js/sweetalert2.js"></script>
    <!-- <script src="./src/js/scriptAula1JS.js"></script> -->

</head>

<body>
    <header id="navbar">
        <?php include __DIR__ . '/../../src/partials/navbar.php'; ?>
    </header>

    <main>
        <section id="contato">
            <div class="container-contato">
                <form id="form-contato">
                    <div class="grupo-form">
                        <label for="nome">Nome*:</label>
                        <input type="text" name="nome" id="nome" required placeholder="Informe seu nome: ">
                    </div>
                    <div class="grupo-form">
                        <label for="fone">Telefone:</label>
                        <input type="tel" name="fone" id="fone" maxlength="15" placeholder="(11) 999 999 999">
                    </div>
                    <div class="grupo-form">
                        <label for="assunto">Assunto:</label>
                        <input type="text" name="assunto" id="assunto">
                    </div>
                    <div class="grupo-form">
                        <label for="email">E-mail:</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="grupo-form">
                        <label for="mensagem">Mensagem:</label>
                        <textarea name="mensagem" id="mensagem" cols="45" rows="15" required></textarea>
                    </div>
                    <div class="grupo-btn">
                        <button type="reset" class="btn-reset">Cancelar</button>
                        <button type="submit" class="btn-enviar">Enviar</button>
                    </div>
                </form>

                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2587.324343793534!2d-46.433934089742635!3d-23.495458538672054!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce63dda7be6fb9%3A0xa74e7d5a53104311!2sSenac%20S%C3%A3o%20Miguel%20Paulista!5e0!3m2!1spt-BR!2sbr!4v1788524003588!5m2!1spt-BR!2sbr" width="400" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    
                <div id="resultado">
                </div>
            </div>
        </section>

        <section id="footer">
            <?php include __DIR__ . '/../../src/partials/footer.html'; ?>
        </section>

    </main>
    <button class="btn-topo" aria-label="Voltar ao topo"><i data-lucide="chevron-up"></i></button>


    <script src="./src/js/main.js" type="module"></script>
    <script src="./src/js/secoes/modal_mensagem.js"></script>
    <script src="./src/js/secoes/contato.js" type="module"></script>
</body>

</html>