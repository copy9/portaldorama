{
  const $$ = s => document.querySelectorAll(s);
  const raiz = document.documentElement, main = document.getElementById('conteudo');
  const guarda = (k, v) => { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch { return null; } };

  // Rádio: o <audio> vive fora do conteúdo trocado, então não para ao navegar.
  const audio = new Audio();
  audio.preload = 'none';
  let est = +guarda('estacao') || 0, ws, bate, tentativa, ligado = false, texto = 'Aperte o play para começar';
  if (!RADIOS[est]) est = 0;

  const pintar = () => {
    raiz.classList.toggle('tocando', ligado);
    $$('[data-agora]').forEach(e => e.textContent = texto);
    $$('[data-nome]').forEach(e => e.textContent = RADIOS[est].nome);
    $$('[data-tocar]').forEach(e => e.setAttribute('aria-label', ligado ? 'Pausar a rádio' : 'Tocar a rádio'));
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
        if ('mediaSession' in navigator) navigator.mediaSession.metadata = new MediaMetadata({ title: musica, artist: artistas, album: 'Rádio Dorama' });
      }
    };
    ws.onclose = () => { clearInterval(bate); if (ligado) setTimeout(() => ligado && ouvirNomes(), 5000); };
  };

  const parar = (t = 'Rádio pausada') => {
    ligado = false; clearTimeout(tentativa); raiz.classList.remove('carregando');
    audio.pause(); audio.removeAttribute('src'); audio.load(); fechar(); dizer(t);
  };
  const conectar = () => {
    raiz.classList.add('carregando');
    audio.src = RADIOS[est].stream;
    audio.play().catch(e => { if (e.name === 'NotAllowedError') parar('Toque no play para ouvir'); });
  };
  const tocar = () => {
    if (window.PREVIA) return dizer('A rádio toca no site publicado. Esta prévia bloqueia áudio externo.');
    ligado = true; dizer('Sintonizando...'); conectar(); ouvirNomes();
  };
  audio.addEventListener('playing', () => { raiz.classList.remove('carregando'); if (texto === 'Sintonizando...' || texto.startsWith('Sinal')) dizer('No ar'); });
  const caiu = () => { if (!ligado) return; dizer('Sinal fraco, tentando de novo...'); clearTimeout(tentativa); tentativa = setTimeout(() => ligado && conectar(), 4000); };
  audio.addEventListener('error', caiu);
  audio.addEventListener('ended', caiu);
  if ('mediaSession' in navigator) { navigator.mediaSession.setActionHandler('play', tocar); navigator.mediaSession.setActionHandler('pause', () => parar()); }

  const vol = document.getElementById('volume');
  vol.value = guarda('volume') ?? 80;
  audio.volume = vol.value / 100;
  vol.addEventListener('input', () => { audio.volume = vol.value / 100; guarda('volume', vol.value); });

  // Vitrine: marca o ponto do slide visível e avança sozinha até a pessoa interagir.
  let passo;
  const suave = () => matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
  const irSlide = (t, i) => { const s = t.children[i]; t.scrollTo({ left: s.offsetLeft - (t.clientWidth - s.offsetWidth) / 2, behavior: suave() }); };
  const vitrine = () => {
    clearInterval(passo);
    const t = document.getElementById('vitrine');
    if (!t) return;
    const pontos = [...$$('[data-slide]')];
    const atual = () => { const m = t.scrollLeft + t.clientWidth / 2; return [...t.children].reduce((a, s, i, l) => Math.abs(s.offsetLeft + s.offsetWidth / 2 - m) < Math.abs(l[a].offsetLeft + l[a].offsetWidth / 2 - m) ? i : a, 0); };
    const marcar = () => { const i = atual(); pontos.forEach((p, n) => n === i ? p.setAttribute('aria-current', 'true') : p.removeAttribute('aria-current')); };
    t.addEventListener('scroll', marcar, { passive: true });
    marcar();
    if (suave() === 'auto') return;
    passo = setInterval(() => { if (!document.hidden && scrollY < 400) irSlide(t, (atual() + 1) % t.children.length); }, 7000);
    for (const ev of ['pointerdown', 'pointerenter', 'wheel', 'focusin']) t.addEventListener(ev, () => clearInterval(passo), { once: true, passive: true });
  };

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
    pintar(); vitrine();
  };
  let pedido = 0;
  const ir = async (url, nova = true) => {
    const n = ++pedido;
    try {
      const r = await fetch(url);
      const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
      if (n !== pedido) return;
      if (!doc.getElementById('conteudo')) throw 0;
      if (nova) history.pushState(null, '', r.url);
      trocar(doc);
    } catch { if (n === pedido) location.href = url; }
  };

  document.addEventListener('click', ev => {
    if (ev.target.closest('[data-tocar]')) return ligado ? parar() : tocar();
    const b = ev.target.closest('[data-estacao]');
    if (b) { est = +b.dataset.estacao; guarda('estacao', est); return tocar(); }
    const p = ev.target.closest('[data-slide]');
    if (p) { clearInterval(passo); return irSlide(document.getElementById('vitrine'), +p.dataset.slide); }
    const r = ev.target.closest('[data-rola]');
    if (r) { const t = document.getElementById(r.dataset.alvo); return t.scrollBy({ left: r.dataset.rola * t.clientWidth * .7, behavior: suave() }); }
    const a = ev.target.closest('a');
    if (window.PREVIA || !a || ev.defaultPrevented || ev.button || ev.metaKey || ev.ctrlKey || ev.shiftKey || a.target || a.origin !== location.origin) return;
    if (a.getAttribute('href').startsWith('#') || /\.\w+$|\/admin/.test(a.pathname)) return;
    ev.preventDefault(); ir(a.href);
  });
  document.addEventListener('submit', ev => {
    if (window.PREVIA || !ev.target.matches('.busca')) return;
    ev.preventDefault();
    ir(ev.target.action + '?' + new URLSearchParams(new FormData(ev.target)));
  });
  let caminho = location.pathname + location.search;
  addEventListener('popstate', () => {
    if (window.PREVIA) return;
    const c = location.pathname + location.search;
    if (c !== caminho || !location.hash) ir(location.href, false);
    caminho = c;
  });
  window.PORTAL = { trocar, aplicar };
  pintar(); vitrine();
}
