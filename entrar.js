/* Entrada do painel: 5 cliques seguidos na logo do rodapé ([data-admin-logo]) abrem o login sobre a página. */
(() => {
  const painel = new URL('admin.php', document.currentScript.src).href;
  let cliques = 0, relogio, janela;

  function montar() {
    const estilo = document.createElement('style');
    estilo.textContent = `
      .entrar{width:min(380px,calc(100vw - 32px));margin:auto;padding:28px;border:1px solid #dfe2e8;border-radius:10px;background:#fff;color:#1b1f27;font:15px/1.5 "Segoe UI",system-ui,sans-serif}
      .entrar::backdrop{background:rgba(10,12,18,.62)}
      .entrar form{display:grid;gap:16px;margin:0}
      .entrar h2{margin:0;color:inherit;font:650 20px/1.3 inherit;font-family:inherit;letter-spacing:0}
      .entrar label{display:grid;gap:6px;font-weight:600}
      .entrar input{box-sizing:border-box;width:100%;min-height:44px;padding:8px 12px;border:1px solid #c0c6d1;border-radius:6px;background:#fff;color:inherit;font:16px/1.5 inherit;font-family:inherit}
      .entrar p{margin:0;color:#a61b1b}.entrar p:empty{display:none}
      .entrar div{display:flex;gap:10px}
      .entrar button{flex:1;min-height:44px;border:1px solid #1f4fd8;border-radius:6px;background:#1f4fd8;color:#fff;font:600 15px/1 inherit;font-family:inherit;cursor:pointer}
      .entrar button[type=button]{border-color:#c6cbd5;background:#fff;color:#1b1f27}
      .entrar button:disabled{opacity:.6;cursor:default}
      .entrar :focus-visible{outline:2px solid #1f4fd8;outline-offset:2px}`;
    janela = document.createElement('dialog');
    janela.className = 'entrar';
    janela.setAttribute('aria-labelledby', 'entrar-titulo');
    janela.innerHTML = `<form method="post"><h2 id="entrar-titulo">Entrar no painel</h2>
      <label>Senha<input type="password" name="senha" autocomplete="current-password" required></label>
      <p role="alert"></p><div><button type="button">Cancelar</button><button type="submit">Entrar</button></div></form>`;
    document.head.append(estilo);
    document.body.append(janela);
    const [form, aviso, botao] = ['form', 'p', '[type=submit]'].map(s => janela.querySelector(s));
    janela.querySelector('[type=button]').onclick = () => janela.close();
    form.onsubmit = async e => {
      e.preventDefault();
      botao.disabled = true;
      aviso.textContent = '';
      try {
        const { csrf } = await (await fetch(painel + '?entrar=1', { cache: 'no-store' })).json();
        const dados = new FormData(form);
        dados.set('csrf', csrf);
        dados.set('acao', 'entrar');
        const r = await (await fetch(painel, { method: 'POST', body: dados })).json();
        if (r.ok) { location.href = painel; return; }
        aviso.textContent = r.aviso;
        form.senha.select();
      } catch { aviso.textContent = 'Não consegui falar com o site. Tente de novo.'; }
      botao.disabled = false;
    };
  }

  function abrir() {
    if (!janela) montar();
    if (janela.open) return;
    janela.querySelector('form').reset();
    janela.querySelector('p').textContent = '';
    janela.showModal();
  }

  document.addEventListener('click', e => {
    if (!e.target.closest?.('[data-admin-logo]')) return;
    clearTimeout(relogio);
    relogio = setTimeout(() => { cliques = 0; }, 1500);
    if (++cliques >= 5) { cliques = 0; abrir(); }
  });

  // admin.php sem login volta para cá.
  if (location.hash === '#entrar') { history.replaceState(null, '', location.pathname + location.search); abrir(); }
})();
