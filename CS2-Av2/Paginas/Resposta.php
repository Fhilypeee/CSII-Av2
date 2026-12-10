<?php
declare(strict_types=1);

/**
 * Processa a inscrição do Festival Starlyne.
 * Requer PHP 7.4+ e a extensão Fileinfo para validar os arquivos enviados.
 */

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function campoTexto(string $nome, int $limite = 2000): string
{
    $valor = $_POST[$nome] ?? '';

    if (!is_string($valor)) {
        return '';
    }

    $valor = trim($valor);

    if (function_exists('mb_substr')) {
        return mb_substr($valor, 0, $limite, 'UTF-8');
    }

    return substr($valor, 0, $limite);
}

function erroUpload(int $codigo): string
{
    $mensagens = [
        UPLOAD_ERR_INI_SIZE => 'O arquivo ultrapassa o limite permitido pelo servidor.',
        UPLOAD_ERR_FORM_SIZE => 'O arquivo ultrapassa o limite permitido pelo formulário.',
        UPLOAD_ERR_PARTIAL => 'O envio do arquivo foi interrompido. Tente novamente.',
        UPLOAD_ERR_NO_TMP_DIR => 'A pasta temporária do servidor não está disponível.',
        UPLOAD_ERR_CANT_WRITE => 'O servidor não conseguiu gravar o arquivo.',
        UPLOAD_ERR_EXTENSION => 'Uma extensão do servidor interrompeu o envio.',
    ];

    return $mensagens[$codigo] ?? 'Ocorreu um erro desconhecido durante o envio do arquivo.';
}

/**
 * Valida e armazena um arquivo enviado.
 * Retorna o nome gerado no servidor ou null quando o campo está vazio.
 */
function salvarUpload(
    string $campo,
    string $rotulo,
    array $mimesPermitidos,
    int $limiteBytes,
    array &$erros
): ?string {
    if (!isset($_FILES[$campo]) || !is_array($_FILES[$campo])) {
        return null;
    }

    $arquivo = $_FILES[$campo];

    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $erros[] = $rotulo . ': ' . erroUpload((int) $arquivo['error']);
        return null;
    }

    $tamanho = (int) ($arquivo['size'] ?? 0);
    $temporario = (string) ($arquivo['tmp_name'] ?? '');

    if ($tamanho <= 0 || $tamanho > $limiteBytes) {
        $erros[] = $rotulo . ': o tamanho do arquivo não é permitido.';
        return null;
    }

    if ($temporario === '' || !is_uploaded_file($temporario)) {
        $erros[] = $rotulo . ': arquivo de envio inválido.';
        return null;
    }

    if (!class_exists('finfo')) {
        $erros[] = 'Não foi possível validar o tipo dos arquivos neste servidor (extensão Fileinfo ausente).';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($temporario);

    if (!is_string($mime) || !in_array($mime, $mimesPermitidos, true)) {
        $erros[] = $rotulo . ': formato de arquivo não permitido.';
        return null;
    }

    $extensoes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
        'audio/mpeg' => 'mp3',
        'audio/wav' => 'wav',
        'audio/x-wav' => 'wav',
        'audio/ogg' => 'ogg',
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
    ];

    if (!isset($extensoes[$mime])) {
        $erros[] = $rotulo . ': tipo de arquivo não reconhecido.';
        return null;
    }

    $pastaUploads = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';

    if (!is_dir($pastaUploads) && !mkdir($pastaUploads, 0755, true) && !is_dir($pastaUploads)) {
        $erros[] = 'O servidor não conseguiu preparar a pasta para receber os arquivos.';
        return null;
    }

    $nomeSeguro = bin2hex(random_bytes(16)) . '.' . $extensoes[$mime];
    $destino = $pastaUploads . DIRECTORY_SEPARATOR . $nomeSeguro;

    if (!move_uploaded_file($temporario, $destino)) {
        $erros[] = 'O servidor não conseguiu armazenar o arquivo enviado em ' . $rotulo . '.';
        return null;
    }

    return $nomeSeguro;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    $erros = ['Acesse esta página enviando o formulário de inscrição.'];
} else {
    $erros = [];

    $dados = [
        'nome' => campoTexto('nome', 120),
        'idade' => campoTexto('idade', 3),
        'data_nascimento' => campoTexto('data_nascimento', 10),
        'endereco' => campoTexto('endereco', 180),
        'bairro' => campoTexto('bairro', 100),
        'uf' => strtoupper(campoTexto('uf', 2)),
        'telefone' => campoTexto('telefone', 20),
        'whatsapp' => campoTexto('whatsapp', 20),
        'email' => campoTexto('email', 160),
        'nome_artistico' => campoTexto('nome_artistico', 120),
        'biografia' => campoTexto('biografia', 1000),
        'categoria' => campoTexto('categoria', 30),
        'links' => campoTexto('links', 500),
        'titulo' => campoTexto('titulo', 160),
        'descricao' => campoTexto('descricao', 1500),
        'necessidades' => campoTexto('necessidades', 1000),
    ];

    $categorias = [
        'musica' => 'Música',
        'pintura' => 'Pintura',
        'danca' => 'Dança',
        'fotografia' => 'Fotografia',
        'artesanato' => 'Artesanato',
        'escultura' => 'Escultura',
        'poesia' => 'Poesia',
        'desenho' => 'Desenho',
        'outra' => 'Outra',
    ];

    if ($dados['nome'] === '') {
        $erros[] = 'Informe seu nome completo.';
    }

    if (!filter_var($dados['idade'], FILTER_VALIDATE_INT) || (int) $dados['idade'] < 1 || (int) $dados['idade'] > 120) {
        $erros[] = 'Informe uma idade válida.';
    }

    $dataNascimento = DateTime::createFromFormat('Y-m-d', $dados['data_nascimento']);
    $dataValida = $dataNascimento && $dataNascimento->format('Y-m-d') === $dados['data_nascimento'];

    if (!$dataValida || $dataNascimento > new DateTime('today')) {
        $erros[] = 'Informe uma data de nascimento válida.';
    }

    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um endereço de e-mail válido.';
    }

    if (!isset($categorias[$dados['categoria']])) {
        $erros[] = 'Selecione uma categoria artística válida.';
    }

    if ($dados['titulo'] === '') {
        $erros[] = 'Informe o título da obra ou apresentação.';
    }

    if ($dados['descricao'] === '') {
        $erros[] = 'Descreva sua obra ou apresentação.';
    }

    if ($dados['uf'] !== '' && !preg_match('/^[A-Z]{2}$/', $dados['uf'])) {
        $erros[] = 'A sigla do estado deve conter duas letras.';
    }

    if ($dados['links'] !== '' && (!filter_var($dados['links'], FILTER_VALIDATE_URL) || !in_array(strtolower((string) parse_url($dados['links'], PHP_URL_SCHEME)), ['http', 'https'], true))) {
        $erros[] = 'Informe um link válido começando com http:// ou https://.';
    }

    if (($_POST['termo'] ?? '') !== '1') {
        $erros[] = 'É necessário aceitar os termos e permissões para concluir a inscrição.';
    }

    $fotoSalva = null;
    $previaSalva = null;

    if (!$erros) {
        $fotoSalva = salvarUpload(
            'foto_artista',
            'Foto do artista',
            ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            5 * 1024 * 1024,
            $erros
        );

        $previaSalva = salvarUpload(
            'previa',
            'Prévia da obra',
            [
                'image/jpeg', 'image/png', 'image/gif', 'image/webp',
                'application/pdf', 'audio/mpeg', 'audio/wav', 'audio/x-wav',
                'audio/ogg', 'video/mp4', 'video/webm',
            ],
            20 * 1024 * 1024,
            $erros
        );
    }
}

$categoriaExibida = isset($categorias[$dados['categoria'] ?? ''])
    ? $categorias[$dados['categoria']]
    : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#71345f">
    <title>Resultado da inscrição | Festival Starlyne</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/resposta.css">
</head>
<body class="pagina-resposta">
    <main class="cartao-resposta">
        <?php if (!empty($erros)): ?>
            <div class="icone-resposta icone-erro" aria-hidden="true">!</div>
            <p class="etiqueta-resposta">FESTIVAL STARLYNE</p>
            <h1>Não foi possível concluir.</h1>
            <p class="texto-resposta">Revise os itens abaixo e tente enviar o formulário novamente.</p>

            <ul class="lista-erros">
                <?php foreach ($erros as $erro): ?>
                    <li><?= escapar($erro) ?></li>
                <?php endforeach; ?>
            </ul>

            <a class="botao-voltar" href="../index.php">Voltar ao formulário</a>
        <?php else: ?>
            <div class="icone-resposta icone-sucesso" aria-hidden="true">✓</div>
            <p class="etiqueta-resposta">FESTIVAL STARLYNE</p>
            <h1>Inscrição recebida!</h1>
            <p class="texto-resposta">
                Olá, <strong><?= escapar($dados['nome']) ?></strong>! Seus dados foram recebidos e passaram pela validação inicial.
            </p>

            <section class="resumo-inscricao" aria-labelledby="titulo-resumo">
                <h2 id="titulo-resumo">Resumo da inscrição</h2>
                <p><span>Artista</span><strong><?= escapar($dados['nome_artistico'] !== '' ? $dados['nome_artistico'] : $dados['nome']) ?></strong></p>
                <p><span>Obra/apresentação</span><strong><?= escapar($dados['titulo']) ?></strong></p>
                <p><span>Categoria</span><strong><?= escapar($categoriaExibida) ?></strong></p>
                <p><span>E-mail</span><strong><?= escapar($dados['email']) ?></strong></p>
                <?php if ($fotoSalva !== null): ?>
                    <p><span>Foto do artista</span><strong>Arquivo recebido</strong></p>
                <?php endif; ?>
                <?php if ($previaSalva !== null): ?>
                    <p><span>Prévia</span><strong>Arquivo recebido</strong></p>
                <?php endif; ?>
            </section>

            <p class="aviso-prototipo">
                <strong>Importante:</strong> esta versão demonstra o recebimento e a validação dos dados. As informações do formulário ainda não são registradas em banco de dados nem enviadas por e-mail.
            </p>

            <a class="botao-voltar" href="../index.php">Voltar ao início</a>
        <?php endif; ?>
    </main>
</body>
</html>
