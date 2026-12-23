document.addEventListener('submit', e => {
  const t = e.target.dataset.confirma;
  if (t && !confirm(t)) e.preventDefault();
});

// Listas de campos: adicionar e remover linhas.
document.addEventListener('click', e => {
  const b = e.target;
  if (b.matches('[data-mais]')) {
    const l = b.previousElementSibling;
    const n = l.lastElementChild.cloneNode(true);
    n.querySelectorAll('input').forEach(i => { i.value = ''; });
    l.append(n);
    n.querySelector('input').focus();
  } else if (b.matches('[data-tirar]')) {
    const i = b.closest('.item');
    if (i.parentElement.children.length > 1) i.remove();
    else i.querySelectorAll('input').forEach(x => { x.value = ''; });
  }
});

// Contador de letras do título e do resumo.
document.querySelectorAll('[data-conta]').forEach(c => {
  const s = document.createElement('small');
  const ver = () => {
    s.textContent = `${[...c.value].length} de ${c.dataset.conta} letras recomendadas`;
    s.classList.toggle('passou', [...c.value].length > c.dataset.conta);
  };
  c.after(s);
  c.addEventListener('input', ver);
  ver();
});

// Registro ao vivo enquanto o Hermes trabalha.
if (document.querySelector('#registro[data-vivo]')) {
  const olha = setInterval(async () => {
    try {
      const d = new DOMParser().parseFromString(await (await fetch(location.href)).text(), 'text/html');
      const novo = d.querySelector('#registro');
      if (!novo) return;
      document.querySelector('#registro').replaceWith(novo);
      document.querySelector('.estado').replaceWith(d.querySelector('.estado'));
      if (!('vivo' in novo.dataset)) clearInterval(olha);
    } catch { /* Sem resposta agora: tenta de novo em seguida. */ }
  }, 8000);
}
