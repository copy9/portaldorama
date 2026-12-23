<?php
/** Ligação com a Doraimando, a plataforma da casa: links, cartazes e chamadas. */
const DORAIMANDO = 'https://doraimando.com';

/** Séries usadas nas chamadas: endereço na Doraimando => [título, episódios]. O cartaz fica em img/series/. */
const SERIES = [
    'a-baba-da-filha-do-mafioso' => ['A Babá da Filha do Mafioso', 48],
    'a-baba-humana-do-rei-alfa-fc42' => ['A Babá Humana do Rei Alfa', 50],
    'a-ceo-da-cinderela' => ['A CEO da Cinderela', 59],
    'a-familia-que-me-condenou-agora-me-quer-de-volta' => ['A Família que me Condenou Agora me Quer de Volta', 56],
    'a-farsa-antes-do-sim-dublado' => ['A Farsa Antes do Sim (dublado)', 63],
    'a-gloria-da-ex-esposa-bilionaria-apos-o-divorcio' => ['A Glória da Ex-Esposa Bilionária Após o Divórcio', 115],
    'a-loba-de-gelo-2' => ['A Loba de Gelo 2', 60],
    'a-mendiga-e-o-bilionario' => ['A Mendiga e o Bilionário', 48],
    'a-omega-humilhada-revida' => ['A Ômega Humilhada Revida', 31],
    'a-surpresa-do-bilionario-dublado' => ['A Surpresa do Bilionário (dublado)', 34],
    'a-verdadeira-herdeira-foi-embora' => ['A Verdadeira Herdeira Foi Embora', 50],
    'acelerando-meu-coracao-dublado' => ['Acelerando Meu Coração (dublado)', 50],
    'casamento-relampago-com-o-bilionario-secreto' => ['Casamento Relâmpago com o Bilionário Secreto', 45],
    'casei-com-o-rei-vampiro-depois-que-me-trairam' => ['Casei com o Rei Vampiro Depois Que Me Traíram', 51],
    'casei-pobre-amei-um-bilionario-dublado' => ['Casei Pobre, Amei um Bilionário (dublado)', 52],
    'coracao-ja-era-dublado' => ['Coração Já Era (dublado)', 45],
    'de-dona-de-casa-a-rainha-dos-bilhoes' => ['De Dona de Casa a Rainha dos Bilhões', 70],
    'de-plebeia-a-princesa-da-mafia-dublado' => ['De Plebeia a Princesa da Máfia (dublado)', 35],
    'do-campones-ao-marido-da-imperatriz' => ['Do Camponês ao Marido da Imperatriz', 74],
    'ele-escolheu-outra-no-altar' => ['Ele Escolheu Outra no Altar', 48],
    'escolhi-seu-rival-dublado' => ['Escolhi Seu Rival (dublado)', 45],
    'jogue-me-duas-vezes' => ['Jogue-me Duas Vezes', 40],
    'madrasta-por-contrato' => ['Madrasta por Contrato', 53],
    'meu-novo-marido-e-o-don-dublado' => ['Meu Novo Marido é o Don (dublado)', 45],
    'minha-irma-me-roubou-tudo-dublado' => ['Minha Irmã me Roubou Tudo (dublado)', 50],
    'morde-me-com-ternura-herdeiro-vampiro' => ['Morde-me com Ternura, Herdeiro Vampiro', 40],
    'nas-maos-do-mafioso' => ['Nas Mãos do Mafioso', 51],
    'o-chefe-da-mafia-implora' => ['O Chefe da Máfia Implora', 58],
    'o-portal-magico-do-amor' => ['O Portal Mágico do Amor', 45],
    'o-soldado-ao-lado-da-ceo-dublado' => ['O Soldado ao Lado da CEO (dublado)', 90],
    'o-taxista-de-ferro-dublado' => ['O Taxista de Ferro (dublado)', 50],
    'papai-eu-desisto' => ['Papai, Eu Desisto!', 60],
    'saia-da-minha-propriedade' => ['Saia da Minha Propriedade!', 42],
    'tarde-demais-sou-a-companheira-do-alfa-db3c' => ['Tarde Demais, Sou a Companheira do Alfa', 51],
    'um-beijo-de-natal-do-meu-rival-dublado' => ['Um Beijo de Natal do Meu Rival (dublado)', 54],
    'viciada-no-meu-medico-ceo' => ['Viciada no Meu Médico CEO', 40],
];
/** Séries das outras línguas. A Doraimando usa os títulos em inglês em todas elas, menos em espanhol. */
const SERIES_LINGUAS = [
    'en' => [
        'my-best-friend-is-a-secret-billionaire-en' => ['My Best Friend Is a Secret Billionaire', 40],
        'the-taxi-mafia-prince-en' => ['The Taxi Mafia Prince', 61],
        'identity-swap-of-the-two-heiress-en' => ['Identity Swap of the Two Heiress', 63],
        'the-mafioso-falls-for-his-nanny-en' => ['The Mafioso Falls for His Nanny', 48],
        'rejected-by-the-alpha-claimed-by-the-lycan-king-en' => ['Rejected by the Alpha, Claimed by the Lycan King', 55],
        'from-rivals-to-lovers-en' => ['From Rivals to Lovers', 65],
    ],
    'es' => [
        'hui-con-el-heredero-del-alfa-es' => ['Huí con el heredero del alfa', 45],
        'la-ninera-de-la-hija-del-mafioso-es' => ['La niñera de la hija del mafioso', 48],
        'mi-gemelo-es-el-padrino-de-la-mafia-doblado-es-e878' => ['Mi gemelo es el padrino de la mafia (doblado)', 49],
        'fingiendo-salir-con-el-rival-de-mi-ex-es' => ['Fingiendo salir con el rival de mi ex', 45],
        'casada-con-un-multimillonario-mentiroso-es' => ['Casada con un multimillonario mentiroso', 170],
        'la-promesa-del-veterano-es' => ['La promesa del veterano', 58],
    ],
];
const SERIES_CAPA = ['casamento-relampago-com-o-bilionario-secreto', 'nas-maos-do-mafioso', 'a-baba-humana-do-rei-alfa-fc42', 'casei-pobre-amei-um-bilionario-dublado', 'a-gloria-da-ex-esposa-bilionaria-apos-o-divorcio', 'casei-com-o-rei-vampiro-depois-que-me-trairam'];

function dora_url(string $caminho = ''): string { return DORAIMANDO . '/' . ltrim($caminho, '/'); }

/** Cartazes de séries, cada um com link para a página dela na Doraimando. */
function cartazes(array $slugs): string
{
    $h = '';
    foreach ($slugs as $s) {
        if (!$d = SERIES[$s] ?? SERIES_LINGUAS['en'][$s] ?? SERIES_LINGUAS['es'][$s] ?? null) continue;
        $h .= "<li><a href='" . e(dora_url('serie.php?s=' . $s)) . "' target='_blank' rel='noopener'><img src='" . e(url("img/series/$s.webp")) . "' width='450' height='600' alt='' loading='lazy'><h3>" . e($d[0]) . "</h3><span>" . e(t('episodios', $d[1])) . '</span></a></li>';
    }
    return $h ? "<ul class='cartazes'>$h</ul>" : '';
}

/** Faixa que leva para a Doraimando. $link: [caminho, texto do botão]. */
function chamada_dora(string $titulo, array $slugs, ?array $link = null, string $marca = 'h2'): string
{
    $link ??= [LINGUAS[lingua()]['catalogo'], t('dora_botao')];
    return "<section class='dora'><div class='dora-txt'><$marca>" . e($titulo) . "</$marca><p>" . e(t('dora_texto')) . '</p>'
        . "<a class='botao' href='" . e(dora_url($link[0])) . "' target='_blank' rel='noopener'>" . e($link[1]) . '</a></div>' . cartazes($slugs) . '</section>';
}

/** A chamada da Doraimando na língua da página. */
function chamada_lingua(): string { return chamada_dora(t('dora_titulo'), array_keys(SERIES_LINGUAS[lingua() === 'es' ? 'es' : 'en'])); }
