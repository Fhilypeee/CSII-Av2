<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inscreva-se para participar do Festival Starlyne.">
    <title>Festival Starlyne | Inscrição de artistas</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header>
        <h2>Olá, artista! Quer expor seu trabalho no primeiro Festival Starlyne?</h2>
        <p style="text-align:center; color:#6e6478; margin: 0 auto 24px; max-width: 760px;">
            Preencha o formulário abaixo para apresentar seu perfil artístico e sua obra.
        </p>
    </header>

    <main>
        <form action="Paginas/Resposta.php" method="post" enctype="multipart/form-data">
            <h3>Identificação e contato</h3>

            <label for="nome">Nome completo:</label>
            <input type="text" name="nome" id="nome" autocomplete="name" required>

            <label for="idade">Idade:</label>
            <input type="number" name="idade" id="idade" min="1" max="120" required>

            <label for="data_nascimento">Data de nascimento:</label>
            <input type="date" name="data_nascimento" id="data_nascimento" required>

            <label for="endereco">Endereço:</label>
            <input type="text" name="endereco" id="endereco" autocomplete="street-address">

            <label for="bairro">Bairro:</label>
            <input type="text" name="bairro" id="bairro">

            <label for="uf">Estado (UF):</label>
            <input type="text" name="uf" id="uf" maxlength="2" placeholder="Ex.: PE">

            <label for="telefone">Telefone:</label>
            <input type="tel" name="telefone" id="telefone" autocomplete="tel">

            <label for="whatsapp">WhatsApp:</label>
            <input type="tel" name="whatsapp" id="whatsapp">

            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email" autocomplete="email" required>

            <h3>Perfil artístico</h3>

            <label for="nome_artistico">Nome artístico:</label>
            <input type="text" name="nome_artistico" id="nome_artistico">

            <label for="biografia">Biografia:</label>
            <textarea name="biografia" id="biografia" rows="4" maxlength="1000" placeholder="Conte um pouco sobre sua trajetória artística."></textarea>

            <label for="categoria">Categoria artística:</label>
            <select name="categoria" id="categoria" required>
                <option value="" selected disabled>Selecione uma categoria</option>
                <option value="musica">Música</option>
                <option value="pintura">Pintura</option>
                <option value="danca">Dança</option>
                <option value="fotografia">Fotografia</option>
                <option value="artesanato">Artesanato</option>
                <option value="escultura">Escultura</option>
                <option value="poesia">Poesia</option>
                <option value="desenho">Desenho</option>
            </select>

            <label for="foto_artista">Foto do artista:</label>
            <input type="file" name="foto_artista" id="foto_artista" accept="image/*">

            <label for="links">Links externos (Instagram, YouTube, Spotify ou site):</label>
            <input type="url" name="links" id="links" placeholder="https://">

            <h3>Perfil da obra ou apresentação</h3>

            <label for="titulo">Título da obra ou apresentação:</label>
            <input type="text" name="titulo" id="titulo" required>

            <label for="descricao">Descrição:</label>
            <textarea name="descricao" id="descricao" rows="5" maxlength="1500" placeholder="Descreva sua obra ou apresentação." required></textarea>

            <label for="previa">Prévia da obra ou apresentação:</label>
            <input type="file" name="previa" id="previa" accept="image/*,audio/*,video/*,.pdf">

            <label for="necessidades">Necessidades técnicas (mesa, tomada, microfone etc.):</label>
            <textarea name="necessidades" id="necessidades" rows="3"></textarea>

            <h3>Termos e permissões</h3>
            <label for="termo">
                <input type="checkbox" name="termo" id="termo" value="1" required>
                Li e concordo com o regulamento do festival e autorizo o uso de imagem para divulgação.
            </label>

            <input type="submit" value="Concluir cadastro">
        </form>
    </main>
</body>
</html>