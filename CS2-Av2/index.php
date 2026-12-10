<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festival Starlyne</title>
    <link rel="stylesheet" href="css/estilo.css">
    <h2>Olá artista! Quer se registrar para expor no nosso primeiro Festival Starlyne? Cadrastre-se abaixo!</h2>
</head>
<body>
    <form methot="get" action="Paginas/Resposta.php">
        <h3>Indentificação e Contato</h3>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome"><br>
        <label for="idade">Idade:</label>
        <input type="number" name="idade" id="idade">
        <label for="data de nascimento">Data de Nascimento:</label>
        <input type="date" name="data de nascimento" id="data de nascimento"><br>
        <label for="endereco">Endereço:</label>
        <input type="text" name="endereco" id="endereco">
        <label for="bairro">Bairro:</label>
        <input type="text" name="bairro" id="bairro">
        <label for="uf">UF:</label>
        <input type="text" name="uf" id="uf"><br>
        <label for="telefone">Telefone:</label>
        <input type="tel" name="telefone" id="telefone">
        <label for="whatsapp">WhatsApp:</label>
        <input type="tel" name="whatsapp" id="whatsapp"><br>
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email"><br>

        <h3>Perfil Artístico</h3>
        <label for="nome artistico">Nome Artístico:</label>
        <input type="text" name="nome artistico" id="nome artistico"><br>
        <label for="biografia">Biografia</label>
        <input type="text" name="biografia" id="biografia"><br>
        <label for="categoria">Categoria:</label>
         <select name="categoria" id="categoria">
            <option value="musica">Música</option>
            <option value="pintura">Pintura</option>
            <option value="dança">Dança</option>
            <option value="fotografia">Fotografia</option>
            <option value="artesanato">Artesanato</option>
            <option value="escultura">Escultura</option>
            <option value="poesia">Poesia</option>
            <option value="desenho">Desenho</option>
         </select><br>
        <label for="foto do artista">Foto do artista:</label>
        <input type="file" accept="image/*" name="foto do artista" id="foto do artista"><br>
        <label for="links">Links Externos (Spotify, Instagram, YouTube, Site Pessoal):</label>
        <input type="text" name="links" id="links"><br>

        <h3>Perfil da Obra ou Apresentação</h3>
        <label for="titulo">Título da Obra ou Apresentação</label>
        <input type="text" name="titulo" id="titulo"><br>
        <label for="descricao">Descrição</label>
        <input type="text" name="descricao" id="descricao"><br>
        <label for="previa">Prévia da Obra ou Apresentação:</label>
        <input type="file" name="previa" id="previa"><br>
        <label for="necessidades">Necessidades Técnicas (mesa, tomada, microfone...):</label>
        <input type="text" name="necessidades" id="necessidades">
        <br><br><br>
        <label for="termo">Termos e Permissões:</label><br>
        <input type="checkbox" name="termo" id="termo">Li e concordo com o regulamento do festival e autorizo o uso de imagem para divulgação.
        <br><br><br>
        <input type="submit" value="Concluir Cadrastro">
    </form>
</body>
</html>