import { supabase } from './supabaseClient.js';

const form = document.querySelector('#formulario-inscricao');
const submitButton = document.querySelector('#botao-enviar');
const statusMessage = document.querySelector('#mensagem-status');
const photoInput = document.querySelector('#foto_artista');
const previewInput = document.querySelector('#previa');

const BUCKET = 'festival-inscricoes';
const PHOTO_LIMIT = 5 * 1024 * 1024;
const PREVIEW_LIMIT = 20 * 1024 * 1024;

const allowedPhotoTypes = new Set(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
const allowedPreviewTypes = new Set([
  ...allowedPhotoTypes,
  'application/pdf',
  'audio/mpeg',
  'audio/wav',
  'audio/x-wav',
  'audio/ogg',
  'video/mp4',
  'video/webm'
]);

const extensionTypes = {
  jpg: 'image/jpeg',
  jpeg: 'image/jpeg',
  png: 'image/png',
  gif: 'image/gif',
  webp: 'image/webp',
  pdf: 'application/pdf',
  mp3: 'audio/mpeg',
  wav: 'audio/wav',
  ogg: 'audio/ogg',
  mp4: 'video/mp4',
  webm: 'video/webm'
};

function showMessage(message, type = '') {
  statusMessage.textContent = message;
  statusMessage.dataset.type = type;
}

function getFileType(file) {
  if (file.type) return file.type;
  const extension = file.name.split('.').pop()?.toLowerCase();
  return extensionTypes[extension] || '';
}

function validateFile(file, label, maxSize, allowedTypes) {
  if (!file) return null;

  if (file.size > maxSize) {
    throw new Error(`${label}: o arquivo ultrapassa o limite de ${maxSize / (1024 * 1024)} MB.`);
  }

  const type = getFileType(file);
  const normalizedType = type === 'audio/x-wav' ? 'audio/wav' : type;

  if (!allowedTypes.has(type) && !allowedTypes.has(normalizedType)) {
    throw new Error(`${label}: formato de arquivo não permitido.`);
  }

  return normalizedType;
}

function safeFileName(fileName) {
  const lastDot = fileName.lastIndexOf('.');
  const extension = lastDot >= 0 ? fileName.slice(lastDot).toLowerCase().replace(/[^.a-z0-9]/g, '') : '';
  const base = (lastDot >= 0 ? fileName.slice(0, lastDot) : fileName)
    .normalize('NFKD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-zA-Z0-9_-]/g, '-')
    .replace(/-+/g, '-')
    .slice(0, 70);

  return `${base || 'arquivo'}${extension}`;
}

async function uploadFile(file, folder, id, contentType) {
  if (!file) return null;

  const path = `inscricoes/${id}/${folder}-${safeFileName(file.name)}`;
  const { error } = await supabase.storage
    .from(BUCKET)
    .upload(path, file, {
      contentType,
      cacheControl: '3600',
      upsert: false
    });

  if (error) {
    throw new Error(`Não foi possível enviar "${file.name}". ${error.message}`);
  }

  return path;
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  showMessage('');

  if (!form.reportValidity()) return;

  const photo = photoInput.files[0] || null;
  const preview = previewInput.files[0] || null;

  try {
    const photoType = validateFile(photo, 'Foto do artista', PHOTO_LIMIT, allowedPhotoTypes);
    const previewType = validateFile(preview, 'Prévia', PREVIEW_LIMIT, allowedPreviewTypes);

    submitButton.disabled = true;
    submitButton.textContent = 'Enviando inscrição...';

    const formData = new FormData(form);
    const id = crypto.randomUUID();

    const photoPath = await uploadFile(photo, 'foto-artista', id, photoType);
    const previewPath = await uploadFile(preview, 'previa', id, previewType);

    const payload = {
      nome_completo: formData.get('nome').trim(),
      idade: Number(formData.get('idade')),
      data_nascimento: formData.get('data_nascimento'),
      endereco: formData.get('endereco').trim() || null,
      bairro: formData.get('bairro').trim() || null,
      uf: formData.get('uf').trim().toUpperCase() || null,
      telefone: formData.get('telefone').trim() || null,
      whatsapp: formData.get('whatsapp').trim() || null,
      email: formData.get('email').trim(),
      nome_artistico: formData.get('nome_artistico').trim() || null,
      biografia: formData.get('biografia').trim() || null,
      categoria: formData.get('categoria'),
      links: formData.get('links').trim() || null,
      titulo: formData.get('titulo').trim(),
      descricao: formData.get('descricao').trim(),
      necessidades_tecnicas: formData.get('necessidades').trim() || null,
      foto_artista_path: photoPath,
      previa_path: previewPath,
      termos_aceitos: formData.get('termo') === '1'
    };

    const { error } = await supabase.from('inscricoes').insert(payload);

    if (error) {
      throw new Error(`Os arquivos foram enviados, mas não foi possível registrar a inscrição. ${error.message}`);
    }

    form.reset();
    showMessage('Inscrição enviada com sucesso! Obrigado por participar do Festival Starlyne.', 'sucesso');
    statusMessage.focus();
  } catch (error) {
    console.error('Erro no envio da inscrição:', error);
    showMessage(error instanceof Error ? error.message : 'Ocorreu um erro inesperado. Tente novamente.', 'erro');
  } finally {
    submitButton.disabled = false;
    submitButton.innerHTML = 'Enviar inscrição <span aria-hidden="true">→</span>';
  }
});
