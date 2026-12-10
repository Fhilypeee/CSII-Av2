# Festival Starlyne — formulário de inscrição

Aplicação estática com Vite, JavaScript e Supabase.

## Desenvolvimento local

1. Instale Node.js (versão LTS).
2. Dentro desta pasta, instale as dependências:
   `npm install`
3. Copie `.env.example` para `.env.local`.
4. Preencha as variáveis do Supabase no arquivo local:
   - `VITE_SUPABASE_URL`
   - `VITE_SUPABASE_PUBLISHABLE_KEY`
5. Inicie o servidor:
   `npm run dev`

## Build

`npm run build`

Os arquivos prontos para publicação serão gerados em `dist/`.

## Publicação na Vercel

- Root Directory: `CS2-Av2`
- Framework Preset: Vite
- Build Command: `npm run build`
- Output Directory: `dist`

Cadastre na Vercel as mesmas variáveis `VITE_SUPABASE_URL` e `VITE_SUPABASE_PUBLISHABLE_KEY` em Project Settings → Environment Variables. Use somente a chave Publishable no frontend. Nunca coloque a chave Secret ou service_role no navegador ou no repositório.

## Supabase

O formulário envia os dados para `public.inscricoes` e os arquivos para o bucket privado `festival-inscricoes`. Os caminhos dos arquivos são salvos na tabela; os arquivos não ficam públicos.
