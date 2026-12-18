import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import './activity-editor.css';

function initialize() {
  const source = document.getElementById('content');
  const container = document.getElementById('activity-editor');
  if (!source || !container || container.dataset.ready) return;
  container.dataset.ready = 'true';
  container.hidden = false;
  // Hidden bridge to the shared media library dialog: the "Image" button opens it,
  // and the chosen picture is inserted where the cursor was.
  const bridge = document.createElement('div');
  bridge.hidden = true;
  bridge.setAttribute('data-media-picker', '');
  bridge.setAttribute('data-media-insert', '');
  const opener = document.createElement('button');
  opener.type = 'button';
  opener.setAttribute('data-media-open', '');
  bridge.append(opener);
  container.after(bridge);
  let insertAt = null;
  const editor = new Quill(container, {
    theme: 'snow',
    placeholder: container.dataset.placeholder || 'Racontez votre activité…',
    formats: ['header', 'bold', 'italic', 'underline', 'strike', 'color', 'blockquote', 'list', 'indent', 'align', 'link', 'image'],
    modules: {
      toolbar: {
        container: [
          [{ header: [2, 3, 4, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ color: ['#212529', '#17385f', '#56834e', '#b42318', '#c2410c', '#52666d'] }],
          [{ align: [] }],
          [{ list: 'ordered' }, { list: 'bullet' }, { indent: '-1' }, { indent: '+1' }],
          ['blockquote', 'link', 'image'],
          ['clean'],
        ],
        handlers: {
          image() {
            insertAt = editor.getSelection(true)?.index ?? editor.getLength();
            if (!document.getElementById('media-library-dialog')) return;
            opener.click();
          },
        },
      },
    },
  });
  bridge.addEventListener('media-chosen', event => {
    const item = event.detail;
    if (!item?.url) return;
    const index = insertAt ?? editor.getLength();
    editor.insertEmbed(index, 'image', item.url, 'user');
    editor.formatText(index, 1, { alt: item.alt || item.name || '' }, 'user');
    editor.setSelection(index + 1, 0, 'silent');
  });
  bridge.addEventListener('media-closed', () => editor.focus());
  editor.clipboard.dangerouslyPasteHTML(source.value);
  editor.root.style.minHeight = '320px';
  editor.root.setAttribute('aria-label', container.dataset.label || 'Description détaillée de l’activité');
  source.hidden = true;
  const sync = () => { source.value = editor.getText().trim() || editor.root.querySelector('img') ? editor.getSemanticHTML() : ''; };
  editor.on('text-change', sync);
  document.getElementById('activity-form').addEventListener('submit', sync);
  const toolbar = container.previousElementSibling;
  const labels = {
    bold: 'Gras', italic: 'Italique', underline: 'Souligné', strike: 'Barré', blockquote: 'Citation', link: 'Lien',
    image: 'Insérer une image de la médiathèque', clean: 'Effacer la mise en forme', list: 'Liste', indent: 'Retrait', color: 'Couleur du texte', align: 'Alignement', header: 'Niveau de titre',
  };
  for (const [key, label] of Object.entries(labels)) toolbar.querySelectorAll('.ql-' + key).forEach(control => { control.title = label; control.setAttribute('aria-label', label); });
  const precise = { 'list[value=ordered]': 'Liste numérotée', 'list[value=bullet]': 'Liste à puces', 'indent[value="-1"]': 'Diminuer le retrait', 'indent[value="+1"]': 'Augmenter le retrait' };
  for (const [selector, label] of Object.entries(precise)) toolbar.querySelectorAll('button.ql-' + selector).forEach(button => { button.title = label; button.setAttribute('aria-label', label); });
  let urls = [];
  const photos = document.getElementById('photos');
  if (!photos) return;
  const renderPhotos = () => {
    urls.forEach(URL.revokeObjectURL); urls = [];
    const previews = document.getElementById('photo-previews');
    previews.replaceChildren();
    const files = Array.from(photos.files);
    const invalid = files.find(file => !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024);
    const error = files.length > 12 ? 'Sélectionnez au maximum 12 nouvelles photos.' : invalid ? 'Chaque photo doit être un JPEG, PNG ou WebP de 5 Mo maximum.' : '';
    photos.setCustomValidity(error);
    if (error) {
      const message = document.createElement('p');
      message.className = 'text-danger w-100'; message.textContent = error;
      previews.append(message);
    }
    files.forEach((file, index) => {
      const card = document.createElement('div');
      card.style.width = '150px';
      const remove = document.createElement('button');
      remove.type = 'button'; remove.className = 'btn btn-outline-danger btn-sm mt-2';
      remove.textContent = 'Retirer'; remove.setAttribute('aria-label', 'Retirer ' + file.name);
      remove.addEventListener('click', () => {
        const transfer = new DataTransfer();
        Array.from(photos.files).forEach((selected, position) => { if (position !== index) transfer.items.add(selected); });
        photos.files = transfer.files;
        renderPhotos();
        photos.focus();
      });
      const name = document.createElement('p');
      name.textContent = file.name; name.className = 'small text-break mb-0';
      card.append(name, remove); previews.append(card);
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return;
      const image = document.createElement('img');
      image.src = URL.createObjectURL(file); urls.push(image.src);
      image.alt = file.name; image.width = 150; image.height = 100;
      image.style.objectFit = 'cover'; card.prepend(image);
    });
  };
  photos.addEventListener('change', renderPhotos);
}
initialize();
document.addEventListener('livewire:navigated', initialize);
