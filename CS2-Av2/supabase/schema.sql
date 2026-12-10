-- Festival Starlyne
-- Execute este arquivo no SQL Editor do Supabase.
-- A tabela aceita somente INSERT público (anon). Não há leitura pública dos dados.

create extension if not exists pgcrypto;

create table if not exists public.inscricoes (
    id uuid primary key default gen_random_uuid(),
    nome_completo varchar(120) not null,
    idade smallint not null check (idade between 1 and 120),
    data_nascimento date not null,
    endereco varchar(180),
    bairro varchar(100),
    uf char(2),
    telefone varchar(20),
    whatsapp varchar(20),
    email varchar(160) not null,
    nome_artistico varchar(120),
    biografia varchar(1000),
    categoria varchar(30) not null check (
        categoria in ('musica', 'pintura', 'danca', 'fotografia', 'artesanato', 'escultura', 'poesia', 'desenho', 'outra')
    ),
    links varchar(500),
    titulo varchar(160) not null,
    descricao varchar(1500) not null,
    necessidades_tecnicas varchar(1000),
    foto_artista_path text,
    previa_path text,
    termos_aceitos boolean not null default false check (termos_aceitos = true),
    termos_aceitos_em timestamptz not null default now(),
    criado_em timestamptz not null default now()
);

alter table public.inscricoes enable row level security;

-- Permite que visitantes enviem inscrições, mas não consultem, alterem ou apaguem registros.
revoke all on table public.inscricoes from anon, authenticated;
grant usage on schema public to anon;
grant insert on table public.inscricoes to anon;

drop policy if exists "Visitantes podem enviar inscricoes" on public.inscricoes;
create policy "Visitantes podem enviar inscricoes"
on public.inscricoes
for insert
to anon
with check (
    termos_aceitos = true
    and idade between 1 and 120
    and categoria in ('musica', 'pintura', 'danca', 'fotografia', 'artesanato', 'escultura', 'poesia', 'desenho', 'outra')
);

-- Bucket privado para fotos e arquivos das inscrições.
insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values (
    'festival-inscricoes',
    'festival-inscricoes',
    false,
    20971520,
    array[
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/pdf',
        'audio/mpeg',
        'audio/wav',
        'audio/x-wav',
        'audio/ogg',
        'video/mp4',
        'video/webm'
    ]
)
on conflict (id) do update
set
    public = excluded.public,
    file_size_limit = excluded.file_size_limit,
    allowed_mime_types = excluded.allowed_mime_types;

-- Visitantes podem apenas enviar arquivos para a pasta inscricoes/.
-- Não podem listar, baixar, substituir ou apagar arquivos.
drop policy if exists "Visitantes podem enviar arquivos de inscricao" on storage.objects;
create policy "Visitantes podem enviar arquivos de inscricao"
on storage.objects
for insert
to anon
with check (
    bucket_id = 'festival-inscricoes'
    and (storage.foldername(name))[1] = 'inscricoes'
);
