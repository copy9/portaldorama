{
  const $$ = s => document.querySelectorAll(s);
  const raiz = document.documentElement, main = document.getElementById('conteudo');
  const guarda = (k, v) => { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch { return null; } };

  // Rádio: o <audio> vive fora do conteúdo trocado, então não para ao navegar.
  const audio = new Audio();
  audio.preload = 'none';
  let est = +guarda('estacao') || 0, ws, bate, tentativa, ligado = false, texto = TXT.play;
  if (!RADIOS[est]) est = 0;

  const pintar = () => {
    raiz.classList.toggle('tocando', ligado);
    $$('[data-agora]').forEach(e => e.textContent = texto);
    $$('[data-nome]').forEach(e => e.textContent = RADIOS[est].nome);
    $$('[data-tocar]').forEach(e => e.setAttribute('aria-label', ligado ? TXT.pausar : TXT.tocar));
    $$('[data-estacao]').forEach(e => e.setAttribute('aria-pressed', +e.dataset.estacao === est));
  };
  const dizer = t => { texto = t; pintar(); };

  const fechar = () => { clearInterval(bate); if (ws) { ws.onclose = null; ws.close(); ws = null; } };
  const ouvirNomes = () => {
    fechar();
    const url = RADIOS[est].agora;
    if (!url) return;
    ws = new WebSocket(url);
    ws.onmessage = ev => {
      let m; try { m = JSON.parse(ev.data); } catch { return; }
      if (m.op === 0) bate = setInterval(() => ws?.readyState === 1 && ws.send('{"op":9}'), m.d.heartbeat);
      if (m.op === 1 && m.t === 'TRACK_UPDATE' && m.d.song) {
        const nome = o => o.nameRomaji || o.name;
        const artistas = (m.d.song.artists || []).map(nome).join(', ');
        const musica = m.d.song.titleRomaji || m.d.song.title;
        dizer(artistas ? `${musica}, ${artistas}` : musica);
        if ('mediaSession' in navigator) navigator.mediaSession.metadata = new MediaMetadata({ title: musica, artist: artistas, album: TXT.radio_nome });
      }
    };
    ws.onclose = () => { clearInterval(bate); if (ligado) setTimeout(() => ligado && ouvirNomes(), 5000); };
  };

  const parar = (t = TXT.pausada) => {
    ligado = false; clearTimeout(tentativa); raiz.classList.remove('carregando');
    audio.pause(); audio.removeAttribute('src'); audio.load(); fechar(); dizer(t);
  };
  const conectar = () => {
    raiz.classList.add('carregando');
    audio.src = RADIOS[est].stream;
    audio.play().catch(e => { if (e.name === 'NotAllowedError') parar(TXT.toque); });
  };
  const tocar = () => {
    if (window.PREVIA) return dizer('A rádio toca no site publicado. Esta prévia bloqueia áudio externo.');
    ligado = true; dizer(TXT.sintonizando); conectar(); ouvirNomes();
  };
  audio.addEventListener('playing', () => { raiz.classList.remove('carregando'); if (texto === TXT.sintonizando || texto === TXT.fraco) dizer(TXT.no_ar); });
  const caiu = () => { if (!ligado) return; dizer(TXT.fraco); clearTimeout(tentativa); tentativa = setTimeout(() => ligado && conectar(), 4000); };
  audio.addEventListener('error', caiu);
  audio.addEventListener('ended', caiu);
  if ('mediaSession' in navigator) { navigator.mediaSession.setActionHandler('play', tocar); navigator.mediaSession.setActionHandler('pause', () => parar()); }

  const vol = document.getElementById('volume');
  vol.value = guarda('volume') ?? 80;
  audio.volume = vol.value / 100;
  vol.addEventListener('input', () => { audio.volume = vol.value / 100; guarda('volume', vol.value); });

  // Botão da rádio no canto: o player só aparece quando alguém abre.
  const caixa = document.getElementById('radio-caixa'), abre = document.querySelector('[data-abrir-radio]');
  const abrirRadio = sim => { caixa.hidden = !sim; abre.setAttribute('aria-expanded', sim); abre.setAttribute('aria-label', sim ? TXT.fechar : TXT.abrir); };
  // Com o rodapé na tela, o botão parado sai da frente.
  new IntersectionObserver(l => raiz.classList.toggle('no-rodape', l[0].isIntersecting)).observe(document.querySelector('.pe'));

  const faixa = document.getElementById('faixa-busca');
  const buscar = abrir => { faixa.hidden = !abrir; if (abrir) faixa.querySelector('input').focus(); };

  // Navegação sem recarregar a página, para a música continuar.
  const trocar = (doc, topo = true) => {
    if (document.startViewTransition && !matchMedia('(prefers-reduced-motion: reduce)').matches) document.startViewTransition(() => aplicar(doc, topo));
    else aplicar(doc, topo);
  };
  const aplicar = (doc, topo) => {
    main.innerHTML = doc.getElementById('conteudo').innerHTML;
    document.title = doc.title;
    const novos = doc.querySelectorAll('nav a');
    $$('nav a').forEach((a, i) => novos[i]?.hasAttribute('aria-current') ? a.setAttribute('aria-current', 'page') : a.removeAttribute('aria-current'));
    if (topo) scrollTo(0, 0);
    main.focus({ preventScroll: true });
    buscar(false); pintar(); mostrarAtual();
  };
  // No celular, traz o item atual do menu para a tela.
  const mostrarAtual = () => { const m = document.querySelector('.menu'), a = m.querySelector('[aria-current]'); m.scrollLeft = a ? a.offsetLeft - m.offsetLeft - (m.clientWidth - a.offsetWidth) / 2 : 0; };
  let pedido = 0;
  const ir = async (url, nova = true) => {
    const n = ++pedido;
    try {
      const r = await fetch(url);
      const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
      if (n !== pedido) return;
      // Outra língua troca também o menu, o rodapé e a rádio: precisa da página inteira.
      if (!doc.getElementById('conteudo') || doc.documentElement.lang !== raiz.lang) throw 0;
      if (nova) history.pushState(null, '', r.url);
      caminho = location.pathname + location.search;
      trocar(doc);
    } catch { if (n === pedido) location.href = url; }
  };

  document.addEventListener('click', ev => {
    if (ev.target.closest('[data-abrir-radio]')) return abrirRadio(caixa.hidden);
    if (!caixa.hidden && !ev.target.closest('.player')) abrirRadio(false);
    if (ev.target.closest('[data-tocar]')) return ligado ? parar() : tocar();
    const b = ev.target.closest('[data-estacao]');
    if (b) { est = +b.dataset.estacao; guarda('estacao', est); return tocar(); }
    if (ev.target.closest('[data-busca]')) { ev.preventDefault(); return buscar(faixa.hidden); }
    const idiomas = document.querySelector('.idiomas');
    if (idiomas.open && !ev.target.closest('.idiomas')) idiomas.open = false;
    const a = ev.target.closest('a');
    if (window.PREVIA || !a || ev.defaultPrevented || ev.button || ev.metaKey || ev.ctrlKey || ev.shiftKey || a.target || a.origin !== location.origin || a.closest('.idiomas')) return;
    if (a.getAttribute('href').startsWith('#') || /\.\w+$|\/admin/.test(a.pathname)) return;
    ev.preventDefault(); ir(a.href);
  });
  document.addEventListener('submit', ev => {
    if (window.PREVIA || !ev.target.matches('.busca')) return;
    ev.preventDefault();
    ir(ev.target.action + '?' + new URLSearchParams(new FormData(ev.target)));
  });
  document.addEventListener('keydown', ev => { if (ev.key === 'Escape' && !caixa.hidden) { abrirRadio(false); abre.focus(); } });
  document.addEventListener('keydown', ev => { const i = document.querySelector('.idiomas'); if (ev.key === 'Escape' && i.open) { i.open = false; i.querySelector('summary').focus(); } });
  document.addEventListener('keydown', ev => { if (ev.key === 'Escape' && !faixa.hidden) { buscar(false); document.querySelector('[data-busca]').focus(); } });
  let caminho = location.pathname + location.search;
  addEventListener('popstate', () => {
    if (window.PREVIA) return;
    const c = location.pathname + location.search;
    if (c !== caminho || !location.hash) ir(location.href, false);
    caminho = c;
  });
  window.PORTAL = { trocar, aplicar };
  pintar(); mostrarAtual();
}
