<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inscreva-se para apresentar seu trabalho no Festival Starlyne.">
    <meta name="theme-color" content="#71345f">
    <title>Festival Starlyne | Inscrição de artistas</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header class="cabecalho">
        <span class="etiqueta">FESTIVAL STARLYNE</span>
        <h1>Seu talento merece espaço.</h1>
        <p>Faça parte do nosso primeiro festival. Conte um pouco sobre você, sua arte e a apresentação que deseja compartilhar.</p>
    </header>

    <main class="container">
        <form class="formulario" action="Paginas/Resposta.php" method="post" enctype="multipart/form-data">
            <div class="introducao-formulario">
                <h2>Inscrição de artista</h2>
                <p>Preencha os campos abaixo. Os campos marcados com <span class="obrigatorio">*</span> são obrigatórios.</p>
            </div>

            <fieldset>
                <legend><span class="numero-secao">01</span> Identificação e contato</legend>
                <div class="grade-campos">
                    <div class="campo campo-largo">
                        <label for="nome">Nome completo <span class="obrigatorio">*</span></label>
                        <input type="text" name="nome" id="nome" autocomplete="name" maxlength="120" required>
                    </div>

                    <div class="campo">
                        <label for="idade">Idade <span class="obrigatorio">*</span></label>
                        <input type="number" name="idade" id="idade" min="1" max="120" required>
                    </div>

                    <div class="campo">
                        <label for="data_nascimento">Data de nascimento <span class="obrigatorio">*</span></label>
                        <input type="date" name="data_nascimento" id="data_nascimento" required>
                    </div>

                    <div class="campo campo-largo">
                        <label for="endereco">Endereço</label>
                        <input type="text" name="endereco" id="endereco" autocomplete="street-address" maxlength="180">
                    </div>

                    <div class="campo">
                        <label for="bairro">Bairro</label>
                        <input type="text" name="bairro" id="bairro" maxlength="100">
                    </div>

                    <div class="campo campo-pequeno">
                        <label for="uf">UF</label>
                        <input type="text" name="uf" id="uf" maxlength="2" pattern="[A-Za-z]{2}" placeholder="PE" title="Informe a sigla com duas letras.">
                    </div>

                    <div class="campo">
                        <label for="telefone">Telefone</label>
                        <input type="tel" name="telefone" id="telefone" autocomplete="tel" maxlength="20" placeholder="(00) 00000-0000">
                    </div>

                    <div class="campo">
                        <label for="whatsapp">WhatsApp</label>
                        <input type="tel" name="whatsapp" id="whatsapp" maxlength="20" placeholder="(00) 00000-0000">
                    </div>

                    <div class="campo campo-largo">
                        <label for="email">E-mail <span class="obrigatorio">*</span></label>
                        <input type="email" name="email" id="email" autocomplete="email" maxlength="160" required>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend><span class="numero-secao">02</span> Perfil artístico</legend>
                <div class="grade-campos">
                    <div class="campo campo-largo">
                        <label for="nome_artistico">Nome artístico</label>
                        <input type="text" name="nome_artistico" id="nome_artistico" maxlength="120">
                    </div>

                    <div class="campo campo-largo">
                        <label for="biografia">Biografia</label>
                        <textarea name="biografia" id="biografia" rows="4" maxlength="1000" placeholder="Conte um pouco sobre sua trajetória e suas experiências artísticas."></textarea>
                        <small>Máximo de 1.000 caracteres.</small>
                    </div>

                    <div class="campo campo-largo">
                        <label for="categoria">Categoria artística <span class="obrigatorio">*</span></label>
                        <select name="categoria" id="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="musica">Música</option>
                            <option value="pintura">Pintura</option>
                            <option value="danca">Dança</option>
                            <option value="fotografia">Fotografia</option>
                            <option value="artesanato">Artesanato</option>
                            <option value="escultura">Escultura</option>
                            <option value="poesia">Poesia</option>
                            <option value="desenho">Desenho</option>
                            <option value="outra">Outra</option>
                        </select>
                    </div>

                    <div class="campo campo-largo">
                        <label for="foto_artista">Foto do artista</label>
                        <input type="file" name="foto_artista" id="foto_artista" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                        <small>Formatos aceitos: JPG, PNG, GIF ou WEBP. Até 5 MB.</small>
                    </div>

                    <div class="campo campo-largo">
                        <label for="links">Links externos</label>
                        <input type="url" name="links" id="links" maxlength="500" placeholder="https:// (Instagram, YouTube, Spotify ou site pessoal)">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend><span class="numero-secao">03</span> Obra ou apresentação</legend>
                <div class="grade-campos">
                    <div class="campo campo-largo">
                        <label for="titulo">Título da obra ou apresentação <span class="obrigatorio">*</span></label>
                        <input type="text" name="titulo" id="titulo" maxlength="160" required>
                    </div>

                    <div class="campo campo-largo">
                        <label for="descricao">Descrição <span class="obrigatorio">*</span></label>
                        <textarea name="descricao" id="descricao" rows="5" maxlength="1500" placeholder="Apresente sua obra, explique a proposta ou conte como será sua apresentação." required></textarea>
                        <small>Máximo de 1.500 caracteres.</small>
                    </div>

                    <div class="campo campo-largo">
                        <label for="previa">Prévia da obra ou apresentação</label>
                        <input type="file" name="previa" id="previa" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.mp3,.wav,.ogg,.mp4,.webm,image/*,audio/mpeg,audio/wav,audio/ogg,video/mp4,video/webm,application/pdf">
                        <small>Imagem, PDF, áudio ou vídeo. Até 20 MB.</small>
                    </div>

                    <div class="campo campo-largo">
                        <label for="necessidades">Necessidades técnicas</label>
                        <textarea name="necessidades" id="necessidades" rows="3" maxlength="1000" placeholder="Ex.: mesa, tomada, microfone, caixa de som ou projetor."></textarea>
                    </div>
                </div>
            </fieldset>

            <fieldset class="fieldset-termos">
                <legend><span class="numero-secao">04</span> Termos e permissões</legend>
                <label class="aceite" for="termo">
                    <input type="checkbox" name="termo" id="termo" value="1" required>
                    <span>Declaro que li e concordo com o regulamento do festival e autorizo o uso da minha imagem para divulgação do evento. <span class="obrigatorio">*</span></span>
                </label>
            </fieldset>

            <div class="rodape-formulario">
                <p>Revise as informações antes de enviar sua inscrição.</p>
                <button type="submit">Enviar inscrição <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </main>

    <footer class="rodape-site">
        <p>Festival Starlyne · Celebrando a criatividade e a expressão artística.</p>
    </footer>
</body>
</html>
