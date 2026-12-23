<?php
/** Conteúdo inicial, gravado só na primeira vez que o banco é criado. */
function semear(PDO $db): void
{
    $mdl = 'MyDramaList';
    $artigos = [
        ['novidades', 'palco', 1, 'Tantara chega ao fim no Natal com os sete últimos episódios',
         'A Netflix libera na sexta, 25 de dezembro, a parte 3 da série com Song Hye Kyo e Gong Yoo.',
         "A espera por um desfecho termina no feriado. Os episódios 16 a 22 de **Tantara** entram na Netflix na sexta-feira, 25 de dezembro, fechando a história que começou no dia 11.\n\nA série se passa na indústria musical coreana entre as décadas de 1960 e 1980. Song Hye Kyo é Min-ja, que tenta a sorte na música depois de uma infância pobre, e Gong Yoo é Dong-gu, o amigo de infância que entra no ramo com ela.\n\n## Como a série foi dividida\n\n- Parte 1, episódios 1 a 8: 11 de dezembro\n- Parte 2, episódios 9 a 15: 18 de dezembro\n- Parte 3, episódios 16 a 22: 25 de dezembro\n\n## Quem faz\n\nO roteiro é de Noh Hee-kyung e a direção é de Lee Yoon-jung. O elenco tem ainda Kim Seol-hyun, Cha Seung-won e Lee Hanee.",
         "What's on Netflix", 'https://www.whats-on-netflix.com/news/k-dramas/netflix-k-dramas-december-2026-preview-tantara/'],
        ['noticias', 'vila', 0, 'Mission: Cross 2 leva o casal de agentes para uma vila de pescadores',
         'Hwang Jung Min e Yum Jung Ah voltam no dia 25 para procurar um tesouro nacional desaparecido.',
         "O elenco de **Mission: Cross 2** apresentou o filme à imprensa em Seul na terça-feira, 22 de dezembro. A estreia é na Netflix, no dia 25.\n\nNa continuação do filme de 2024, Kang Moo (Hwang Jung Min) e Mi Seon (Yum Jung Ah) causam um acidente grave durante uma operação e são rebaixados para uma vila de pescadores. Lá, presenciam um contrabando de patrimônio histórico e recebem uma ordem especial do presidente: encontrar um tesouro nacional.\n\n## O que muda\n\nO diretor Lee Myung Hoon contou que somou elementos de aventura à comédia de ação. Para Yum Jung Ah, o primeiro filme falava da química do casal, e este fala de trabalho em equipe.\n\nO original ficou duas semanas em primeiro lugar entre os filmes de língua não inglesa da Netflix.",
         $mdl, 'https://news.mydramalist.com/article/29944-hwang-jung-min-yum-jung-ah-mission-cross-2-press-conference'],
        ['resumos', 'palco', 0, 'Tantara, parte 1: o que aconteceu nos episódios 1 a 8',
         'Da infância em Haju à proposta de negócio que encerra o oitavo episódio.',
         "A história abre em 1970, com Min-ja e Dong-gu já adultos, sendo interrogados e torturados. Dali, a série volta para a infância dos dois.\n\n## A infância em Haju\n\nO vilarejo é pobre e fica perto de uma base militar americana. Min-ja ajuda Mal-soon, avó de Dong-gu, a vender no mercado, e adora Yang-ja, que sonha em viver de cantar.\n\nQuando vê Yang-ja se apresentar para os soldados, Min-ja tem a ideia que move a série: ajudar cantores a encontrar trabalho.\n\n## A expulsão\n\nMin-ja é culpada por um incêndio em Haju e precisa deixar a escola.\n\n## A vida adulta\n\nEla vai trabalhar em uma fábrica de roupas, onde se sente deslocada, e procura Dong-gu, que agora é pago para dançar em uma boate.\n\n## O fim da parte 1\n\nNo episódio 8, os dois saem juntos e uma cantora os faz lembrar de Yang-ja. Dong-gu beija Min-ja, e ela responde com uma proposta: abrir um negócio juntos.",
         'Pixel Twelve', 'https://pixeltwelve.com/articles/tantara-part-1-review'],
        ['resumos', 'beisebol', 0, 'Gift, episódio 6: Deokcheon vence, mas o craque vira disputa',
         'O time perde por um ponto, se recupera e ganha um problema fora de campo.',
         "O episódio exibido em 20 de dezembro coloca o técnico Jung Min-yong (Kim Woo Bin) diante de algo que os números não mostram: a cabeça dos jogadores.\n\n## A derrota\n\nContra o Yeongin, o Deokcheon começa bem, até o arremessador Cha Tae-hoon se machucar. Min-yong o tira de campo para proteger seu futuro. Kim Chan-young assume, sente a pressão, e o jogo termina 11 a 10 para o adversário.\n\n## A virada\n\nO técnico apoia Chan-young quando ele se afasta por culpa. Depois vem a primeira vitória do time na liga de fim de semana: 9 a 2 sobre o Daeun.\n\n## O gancho\n\nUma faixa na escola comemora o contrato de Tae-hoon com uma agência, embora ele tivesse jogado fora os cartões dos agentes a conselho de Min-yong. É aí que o pai do garoto se apresenta ao técnico.",
         'TopStarNews', 'https://global.topstarnews.net/en/articleView.html?idxno=16305957'],
        ['noticias', 'trofeu', 0, 'SBS Drama Awards: quatro nomes disputam o grande prêmio',
         'Lim Ji Yeon, So Ji Sub, Kim Ji Won e Jang Na Ra concorrem ao Daesang em 31 de dezembro.',
         "A SBS anunciou os indicados ao **Daesang**, o prêmio principal da noite. A cerimônia é na quinta-feira, 31 de dezembro, às 20h50 na Coreia (8h50 em Brasília).\n\n## Os indicados e o pico de audiência de cada série\n\n:: So Ji Sub, Agent Kim Reactivated | 27,1\n:: Kim Ji Won, Doctor X: Mafia in White | 19,5\n:: Jang Na Ra, Good Partner 2 | 18,4\n:: Lim Ji Yeon, My Royal Nemesis | 11,8\n\nAgent Kim Reactivated foi a minissérie mais vista de 2026 na Coreia. My Royal Nemesis, com o menor número na TV, chegou ao primeiro lugar entre as séries de língua não inglesa da Netflix.\n\nShin Dong Yup, Pyo Ji Hoon e Jeon So Young apresentam a festa.",
         $mdl, 'https://news.mydramalist.com/article/29926-sbs-drama-awards-2026-daesang-nominees'],
        ['novidades', 'retrato', 0, 'Vampira, espiões e feira de rua: as estreias de janeiro',
         'Suzy, Cha Seung Won e Kim Seon Ho puxam a primeira leva de k-dramas de 2027.',
         "Janeiro começa cheio. Estas são as séries com estreia anunciada.\n\n## Portraits of Delusion, 6 de janeiro, Disney+\n\nEm Gyeongseong, 1935, um pintor (Kim Seon Ho) é contratado para retratar uma mulher (Suzy) que não sai de casa há mais de 50 anos. Mistério com vampiros, baseado em um webtoon.\n\n## R.P.M.: Retired Personnel Management, 4 de janeiro, tvN\n\nCha Seung Won é um ex-agente secreto que hoje tem um lava-rápido. Kim Do Hoon é o agente de elite rebaixado para cuidar dos aposentados.\n\n## My Ghostly Running Mate, 16 de janeiro, tvN\n\nUm político veterano morre, vira fantasma e se junta a um servidor público sem ambição nenhuma.\n\n## Gold Digger, 23 de janeiro, JTBC\n\nRomance de mistério com Kim Hee Ae e Noh Sang Hyun.\n\n## Sigoreu Amoreu, janeiro, TV Chosun\n\nComédia romântica em um mercado do interior, com Kim Ji Hoon e Park Ju Hyun. O dia ainda não foi divulgado.",
         $mdl, 'https://news.mydramalist.com/article/28864-january-2027-kdrama-suzy-cha-seung-won-kim-ji-hoon'],
        ['noticias', 'tv', 0, 'Audiência: Love on the Menu lidera e Gift bate recorde',
         'Drama de fim de semana da KBS2 fez 17,1%. The Second Signal marcou 4,9% na segunda.',
         "Os números são da Nielsen Coreia, de sábado (19) a segunda-feira (21).\n\n:: Love on the Menu, KBS2, domingo | 17,1\n:: Good Partner 2, SBS, sábado | 15,6\n:: Gift, tvN, domingo | 7,4\n:: Sword & Silence, KBS2, domingo | 6,0\n:: Sacred Jewel, JTBC, domingo | 5,6\n:: The Second Signal, tvN, segunda | 4,9\n:: Crash 2, ENA, segunda | 4,1\n\n**Gift** e **Sword & Silence** tiveram a melhor marca desde a estreia. **The Second Signal** caiu 1,1 ponto em relação ao recorde de 6,0% do episódio anterior.\n\nAs medições de The Second Signal consideram domicílios com TV paga, então a comparação com os canais abertos é aproximada.",
         $mdl, 'https://news.mydramalist.com/article/29924-sunday-kdrama-ratings-december-20'],
        ['resumos', 'radio', 0, 'The Second Signal, episódio 1: Lee Jae-han volta e ninguém o reconhece',
         'O reencontro esperado por dez anos começa com o passado já alterado.',
         "## Onde Signal parou\n\nNo fim da primeira temporada, exibida em 2016, Lee Jae-han escapa da morte no passado, mas é acusado de um assassinato que não cometeu e some de novo. No presente, Park Hae-young e Cha Soo-hyun descobrem que ele está vivo em um hospital e partem para lá. A série acabava na estrada.\n\n## O que acontece agora\n\nEm 2016, Jae-han sobreviveu a um grave acidente de trânsito e procura os dois. Nenhum deles o reconhece. Soo-hyun virou promotora e está sob suspeita de manipular provas. Hae-young desconfia que Jae-han foi enviado para encobrir um caso.\n\n## O rádio\n\nO comunicador liga Jae-han a Bae Geum-joo, em 1989. Sem saber se as transmissões ajudaram ou pioraram tudo, ele pede para que o seu eu do passado seja impedido de virar policial.\n\nA temporada tem oito episódios, às segundas e terças na tvN.",
         'Korea Daily', 'https://en.koreadaily.com/second-signal-k-drama-cho-jin-woong-kim-hye-soo/'],
        ['kpop', 'show', 0, 'BTS leva seis troféus no Melon Music Awards 2026',
         'Arirang foi o álbum do ano. IVE ficou com a música do ano por Bang Bang.',
         "O **BTS** saiu do Melon Music Awards com seis prêmios, entre eles artista do ano e álbum do ano, por **Arirang**. O grupo não foi à cerimônia por causa da turnê mundial.\n\n## Os prêmios principais\n\n- Artista do ano: BTS\n- Álbum do ano: Arirang, BTS\n- Música do ano: Bang Bang, IVE\n- Gravação do ano: RedRed, CORTIS\n- Artista Global-K do ano: aespa\n\nIVE somou cinco troféus, ILLIT ficou com quatro e CORTIS, com três. Alpha Drive One e Lngshot foram os novatos premiados.\n\nFoi a primeira edição em dois dias, em novembro, no Gocheok Sky Dome, em Seul, com cerca de 36 mil pessoas.",
         'The Korea Herald', 'https://www.koreaherald.com/article/10938797'],
        ['kpop', 'seul', 0, 'Minji, do NewJeans, prepara a estreia como atriz',
         'A ADOR conversa com agências de atores, mas diz que nada foi decidido.',
         "A cantora **Minji**, do NewJeans, pode ter uma agência só para a carreira de atriz. A ADOR confirmou na terça-feira, 22 de dezembro, que está em reuniões com várias empresas e que nada foi decidido.\n\nEla continua sendo artista da ADOR. A empresa de fora cuidaria apenas dos trabalhos de atuação, um arranjo incomum entre artistas dos selos da HYBE.\n\nNo começo do mês, já havia sido informado que Minji avalia propostas para o primeiro papel.",
         $mdl, 'https://news.mydramalist.com/article/29946-newjeans-minji-acting-management-agency'],
        ['novidades', 'fantasma', 0, 'My Ghostly Running Mate: teaser mostra Kim Yoon Seok como fantasma',
         'Ator volta às séries depois de cerca de 20 anos, ao lado de Kim Seon Ho.',
         "A tvN divulgou o teaser de **My Ghostly Running Mate**, que estreia em 16 de janeiro.\n\nKim Yoon Seok é Goo Young Jin, político de seis mandatos que morre em um incidente misterioso, vira fantasma e acorda no passado. Kim Seon Ho é Cha Jae Rim, servidor público que não entende nada de política. Os dois se unem, cada um com seu motivo.\n\nNo vídeo, Young Jin desperta em um gramado, preso por uma parede invisível, e ninguém o nota. As estações passam até ele gritar de frustração. Jae Rim escuta e não parece nada assustado.\n\nA direção é de Park Shin Woo, de Our Unwritten Seoul, e a história vem de um romance web de Kim Hyun Bin.",
         $mdl, 'https://news.mydramalist.com/article/29930-kim-seon-ho-kim-yoon-seok-my-ghostly-running-mate-teaser'],
        ['novidades', 'carro', 0, 'ENA mostra oito séries para 2027, de espiã a estrela de cinema no futuro',
         'Jung Kyung Ho e Jeon Yeo Been abrem o calendário do canal em janeiro.',
         "O canal ENA apresentou sua programação de 2027 com oito títulos.\n\n- **Unshakable Forties' Romance**, janeiro: rivais na casa dos 40 tentam salvar um programa. Com Jung Kyung Ho e Jeon Yeo Been.\n- **Divorce Investigator Hong Mal Geum**, março: mãe de três filhos vira investigadora da vara de família. Com Lee Bo Young e Kang Tae Oh.\n- **The Queen of Taming**, abril: um gestor de fundos e uma veterinária de zoológico. Com Kim Young Kwang e Lee Ju Myoung.\n- **Handle Her With Care**, maio: espiã se passa por dona de casa. Com Hyeri e Na In Woo.\n- **Green Light**, julho: em 1997, ex-arremessador entra na faculdade de direito atrás do primeiro amor. Com Choi Hyun Wook e Jung Chaeyeon.\n- **My Troika**, agosto: estrela de cinema dos anos 1970 salta 50 anos no tempo. Com Yoo Yeon Seok e Cha Joo Young.\n- **The Sham Lawyer**, outubro: golpistas aceitam julgamentos impossíveis. Com Kim Nam Gil e Lee Joo Bin.\n- **A Hearty Confession: 183Hz**, novembro: reencontro em uma plataforma de moda. Com Hwang In Youp e Nam Ji Hyun.",
         'Soompi', 'https://www.soompi.com/article/1896742wpp/watch-ena-reveals-2027-k-drama-lineup-with-first-look-teaser'],
    ];
    $ins = $db->prepare('INSERT INTO artigos(categoria,cena,destaque,titulo,resumo,corpo,fonte_nome,fonte_url,slug,data) VALUES(?,?,?,?,?,?,?,?,?,?)');
    foreach ($artigos as $i => $a) $ins->execute([...$a, criar_slug($a[3]), date('Y-m-d H:i:s', time() - $i * 60)]);

    $ag = $db->prepare('INSERT INTO agenda(data,titulo,onde,detalhe) VALUES(?,?,?,?)');
    foreach ([
        ['2026-12-25', 'Tantara, parte 3', 'Netflix', 'Episódios 16 a 22, o final da série'],
        ['2026-12-25', 'Mission: Cross 2', 'Netflix', 'Filme com Hwang Jung Min e Yum Jung Ah'],
        ['2026-12-31', 'SBS Drama Awards', 'SBS', 'Entrega do Daesang, 8h50 em Brasília'],
        ['2027-01-04', 'R.P.M.: Retired Personnel Management', 'tvN', 'Comédia de ação com Cha Seung Won'],
        ['2027-01-06', 'Portraits of Delusion', 'Disney+', 'Mistério com Suzy e Kim Seon Ho'],
        ['2027-01-16', 'My Ghostly Running Mate', 'tvN', 'Fantasia política com Kim Yoon Seok'],
        ['2027-01-23', 'Gold Digger', 'JTBC', 'Romance de mistério com Kim Hee Ae'],
    ] as $l) $ag->execute($l);
}
