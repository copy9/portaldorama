<?php
/**
 * Guias: páginas fixas para as buscas mais comuns sobre doramas, novelinhas e K-pop.
 * endereço => menu (nome curto, no rodapé), titulo (aparece na página), busca (título no Google), desc, grupo, corpo (mesmo texto simples das matérias;
 * link interno: [texto](/guias/...)), dora ([título da faixa, [séries], [caminho, botão]]), mais (guias relacionados)
 * e termos (palavras que ligam uma matéria a este guia).
 */
const GUIAS_DATA = '2026-12-23';
const GRUPOS_GUIAS = ['listas' => 'O que assistir', 'novelinhas' => 'Novelinhas verticais', 'dicionario' => 'Dicionário do fã', 'paises' => 'Por país'];

return [
'doramas-curtos' => [
    'grupo' => 'listas', 'menu' => 'Doramas curtos', 'titulo' => 'Doramas curtos: 16 séries de até 12 episódios', 'busca' => 'Doramas curtos para maratonar: 16 séries de até 12 episódios',
    'desc' => 'Lista de doramas curtos, de 6 a 12 episódios, separados por quanto tempo você tem: uma noite, um fim de semana ou uma semana.',
    'corpo' => <<<'T'
O dorama clássico de TV tem 16 episódios de mais de uma hora. Quem quer uma história fechada em menos tempo tem boas opções, principalmente entre as séries feitas para streaming. Aqui estão 16, da mais curta para a mais longa.

## Até 8 episódios: dá para ver em um fim de semana

- **Karma** (2025, 6 episódios): um homem endividado arma um plano e arrasta outras cinco pessoas junto. Suspense.
- **Mask Girl** (2023, 7 episódios): funcionária de escritório de dia, dançarina mascarada na internet à noite.
- **My Name** (2021, 8 episódios): para achar o assassino do pai, ela entra na polícia como infiltrada de uma gangue.
- **A Killer Paradox** (2024, 8 episódios): um estudante mata sem querer um assassino em série e vira alvo de um detetive.
- **The 8 Show** (2024, 8 episódios): oito pessoas presas em um prédio ganham dinheiro por minuto que ficam lá.
- **The Trunk** (2024, 8 episódios): Gong Yoo e Seo Hyun-jin em um casamento de contrato com data para acabar.
- **The Trauma Code: Heroes on Call** (2025, 8 episódios): um cirurgião de guerra monta um centro de trauma em Seul.
- **A Arte de Sarah** (2026, 8 episódios): a ascensão de uma executiva do luxo e o crime que a encerra.
- **Classe dos Heróis Fracos** (2022, 8 episódios na primeira temporada): o melhor aluno da sala contra os valentões.

## De 10 a 12 episódios: uma semana, dois por dia

- **A Caminho do Céu** (2021, 10 episódios): tio e sobrinho organizam os pertences de quem morreu. Prepare o lenço.
- **Love to Hate You** (2023, 10 episódios): uma advogada que não confia em homens e um ator que foge de mulheres.
- **Mr. Plankton** (2024, 10 episódios): um homem com pouco tempo de vida leva a ex em uma viagem.
- **Namorado por Assinatura** (2026, 10 episódios): Jisoo, do BLACKPINK, testa um serviço de namoro virtual.
- **Pretendente Surpresa** (2022, 12 episódios): ela vai a um encontro às cegas no lugar da amiga e dá de cara com o chefe.
- **All of Us Are Dead** (2022, 12 episódios): alunos presos na escola durante um surto de zumbis.

## Existe dorama mais curto que isso?

Existe, mas é outro formato. Os micro-doramas, ou novelinhas verticais, têm dezenas de capítulos de 1 a 3 minutos. A história inteira costuma caber em uma ou duas horas, e dá para ver em pé, no ônibus ou na fila.

## Qual escolher primeiro?

Para rir, **Pretendente Surpresa**. Para ficar sem piscar, **Karma**. Para chorar, **A Caminho do Céu**, que também está na nossa lista de [doramas para chorar](/guias/doramas-para-chorar).
T,
    'dora' => ['Histórias completas em uma ou duas horas', ['casamento-relampago-com-o-bilionario-secreto', 'a-surpresa-do-bilionario-dublado', 'saia-da-minha-propriedade', 'viciada-no-meu-medico-ceo'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['doramas-comedia-romantica', 'doramas-para-chorar', 'doramas-de-vinganca'], 'termos' => ['maratona', 'maratonar'],
],
'doramas-para-chorar' => [
    'grupo' => 'listas', 'menu' => 'Doramas para chorar', 'titulo' => 'Doramas para chorar: 10 séries tristes que valem o lenço', 'busca' => 'Doramas para chorar: 10 séries tristes e emocionantes',
    'desc' => 'Dez doramas tristes e emocionantes, com número de episódios e o motivo do choro: família, luto, doença, saudade ou amor impossível.',
    'corpo' => <<<'T'
Nem todo dorama triste é triste do mesmo jeito. Alguns doem pela família, outros pela despedida, outros pelo casal que não tem como dar certo. Separamos a lista pelo tipo de choro, sem contar os finais.

## Família e vida inteira

- **Se a Vida Te Der Tangerinas** (2025, 16 episódios): Ae-sun e Gwan-sik, da infância na ilha de Jeju até a velhice. IU e Park Bo-gum dividem os papéis com atores mais velhos.
- **Our Blues** (2022, 20 episódios): várias histórias de moradores de Jeju que se cruzam.
- **The Good Bad Mother** (2023, 14 episódios): uma mãe rígida precisa cuidar do filho adulto depois de um acidente.
- **Navillera** (2021, 12 episódios): um aposentado de 70 anos decide aprender balé, o sonho que deixou para trás.

## Luto e despedida

- **A Caminho do Céu** (2021, 10 episódios): cada episódio conta a vida de alguém pelas coisas que deixou.
- **Uma Segunda Chance** (Hi Bye, Mama!, 2020, 16 episódios): uma mãe que morreu tem 49 dias para voltar a viver perto da filha.
- **Um Litro de Lágrimas** (2005, 11 episódios): clássico japonês baseado no diário de uma adolescente com uma doença degenerativa.

## Solidão e recomeço

- **My Mister** (2018, 16 episódios): um engenheiro cansado e uma jovem endividada se ajudam a continuar.
- **Uma Dose Diária de Sol** (2023, 12 episódios): o dia a dia de uma enfermeira na ala psiquiátrica.

## Amor sem saída

- **Amantes da Lua** (Moon Lovers, 2016, 20 episódios): uma mulher de hoje acorda no reino de Goryeo, no meio da disputa entre príncipes.

## Qual é o mais triste?

Na nossa opinião, **Amantes da Lua** e **Um Litro de Lágrimas** são os que mais machucam. Se quer chorar e terminar em paz, comece por **A Caminho do Céu** ou **Navillera**.

## E depois?

Troque de clima com uma [comédia romântica](/guias/doramas-comedia-romantica). Alguns desses títulos tratam de luto, doença e saúde mental. Se o tema estiver pesado para você agora, deixe para outra hora.
T,
    'dora' => ['Drama de família em episódios curtos', ['papai-eu-desisto', 'a-verdadeira-herdeira-foi-embora', 'a-familia-que-me-condenou-agora-me-quer-de-volta', 'coracao-ja-era-dublado'], ['genero/drama-familiar', 'Ver dramas de família']],
    'mais' => ['doramas-medicos', 'doramas-curtos', 'doramas-japoneses'], 'termos' => ['tangerinas', 'tangerines', 'luto'],
],
'doramas-de-vinganca' => [
    'grupo' => 'listas', 'menu' => 'Doramas de vingança', 'titulo' => 'Doramas de vingança: 11 séries para ver o troco chegar', 'busca' => 'Doramas de vingança: 11 séries, de A Lição a Vincenzo',
    'desc' => 'Os doramas de vingança que mais prendem: bullying, traição, corrupção e herança, com número de episódios e por onde começar.',
    'corpo' => <<<'T'
O dorama de vingança tem uma receita conhecida: a injustiça vem cedo, o plano leva anos e o troco sai aos poucos. O que muda é de quem se vinga e até onde se vai.

## Contra quem fez bullying

- **A Lição** (The Glory, 2022, 16 episódios em duas partes): Song Hye-kyo passa a vida preparando a queda dos colegas que a torturaram na escola. As cenas de violência são fortes.
- **My Name** (2021, 8 episódios): vingança pela morte do pai, com muita luta corpo a corpo.

## Contra o marido, a amiga ou a família

- **A Esposa do Meu Marido** (Marry My Husband, 2024, 16 episódios): traída e morta, ela volta dez anos no tempo e refaz as escolhas.
- **The World of the Married** (2020, 16 episódios): uma médica descobre a traição do marido e que todos em volta sabiam.
- **Perfect Marriage Revenge** (2023, 12 episódios): segunda chance, casamento de contrato e uma família adotiva para derrubar.
- **The Penthouse** (2020, 21 episódios na primeira temporada): moradores de um prédio de luxo e uma reviravolta por episódio.

## Contra os poderosos

- **Vincenzo** (2021, 20 episódios): um advogado da máfia italiana enfrenta uma corporação em Seul, com muito humor.
- **Itaewon Class** (2020, 16 episódios): um ex-presidiário abre um bar para superar a empresa que destruiu sua família.
- **Taxi Driver** (2021, 16 episódios na primeira temporada): uma empresa de táxi vinga vítimas que a lei não atendeu.
- **Reborn Rich** (2022, 16 episódios): morto pela família para quem trabalhava, ele renasce como o neto mais novo dela.

## Vingança em versão chinesa

- **The Double** (2024, 40 episódios): dada como morta, ela assume o nome de outra mulher e volta à capital para cobrar a conta.

## Por qual começar?

**A Lição** se você aguenta tensão, **Vincenzo** se quer rir no caminho e **A Esposa do Meu Marido** se gosta de ver traidor se enrolar. Quem gosta do último também vai gostar dos [doramas de viagem no tempo](/guias/doramas-de-viagem-no-tempo).

## Por que tem tanta novelinha de vingança?

Porque o formato combina. Em capítulos de 1 a 3 minutos, a humilhação vem logo na abertura e a virada aparece várias vezes por hora.
T,
    'dora' => ['Vingança em capítulos de poucos minutos', ['coracao-ja-era-dublado', 'escolhi-seu-rival-dublado', 'meu-novo-marido-e-o-don-dublado', 'a-omega-humilhada-revida'], ['genero/vinganca', 'Ver séries de vingança']],
    'mais' => ['doramas-de-viagem-no-tempo', 'novelinhas-ex-marido-arrependido', 'novelinhas-de-mafia'], 'termos' => ['vingança', 'the glory', 'a lição', 'vincenzo', 'taxi driver'],
],
'doramas-de-casamento-por-contrato' => [
    'grupo' => 'listas', 'menu' => 'Casamento por contrato', 'titulo' => 'Doramas de casamento por contrato: 9 séries para começar', 'busca' => 'Doramas de casamento por contrato: 9 séries para ver',
    'desc' => 'Doramas em que o casal assina um contrato antes de se apaixonar: 9 séries coreanas, com ano, episódios e o motivo do acordo.',
    'corpo' => <<<'T'
Duas pessoas que mal se conhecem assinam um acordo, dividem a casa e juram que não vão se envolver. Todo mundo sabe onde isso termina, e é por isso que funciona.

## O contrato por dinheiro ou moradia

- **Porque Esta É Minha Primeira Vida** (2017, 16 episódios): ela precisa de um quarto, ele de ajuda com a hipoteca. É o mais pé no chão da lista.
- **Full House** (2004, 16 episódios): uma escritora perde a casa para um astro e casa com ele para ficar. Um clássico do tema.
- **Amor em Contrato** (Love in Contract, 2022, 16 episódios): a esposa de aluguel que trabalha para dois clientes ao mesmo tempo.
- **The Trunk** (2024, 8 episódios): casamento de um ano por uma agência, em tom de suspense.

## O contrato para enganar a família

- **Pretendente Surpresa** (2022, 12 episódios): começa como namoro de mentira, para o avô dele parar com os encontros arranjados.
- **Marriage, Not Dating** (2014, 16 episódios): ele leva para casa a noiva que os pais nunca aceitariam.
- **Perfect Marriage Revenge** (2023, 12 episódios): o casamento faz parte de um plano de vingança.

## O contrato com um toque de fantasia

- **Meu Demônio Favorito** (My Demon, 2023, 16 episódios): uma herdeira se casa com um demônio que perdeu os poderes.
- **A História do Contrato de Casamento de Park** (2023, 12 episódios): uma noiva do século 19 aparece na Seul de hoje e encontra um homem igual ao marido que perdeu.

## Casamento por contrato, relâmpago ou arranjado?

No **contrato**, os dois combinam regras e prazo. No **casamento relâmpago**, eles se casam no impulso, quase sem se conhecer. No **arranjado**, quem decide é a família. As novelinhas verticais adoram os três, e com frequência o noivo "pobre" é um [bilionário disfarçado](/guias/novelinhas-de-bilionario).
T,
    'dora' => ['Do contrato ao amor, em episódios curtos', ['madrasta-por-contrato', 'a-farsa-antes-do-sim-dublado', 'casamento-relampago-com-o-bilionario-secreto', 'casei-pobre-amei-um-bilionario-dublado'], ['genero/cas-acordo', 'Ver casamentos por acordo']],
    'mais' => ['novelinhas-de-bilionario', 'doramas-com-ceo', 'doramas-comedia-romantica'], 'termos' => ['casamento por contrato', 'casamento arranjado', 'casamento de mentira'],
],
'doramas-com-ceo' => [
    'grupo' => 'listas', 'menu' => 'Doramas com CEO', 'titulo' => 'Doramas com CEO: 8 séries de romance no escritório', 'busca' => 'Doramas com CEO: 8 séries de romance com o chefe',
    'desc' => 'Doramas com CEO apaixonado, secretária e herdeiro de chaebol: 8 séries para ver e a explicação do termo que aparece em todas elas.',
    'corpo' => <<<'T'
O chefe arrogante que se derrete por uma única pessoa é um dos personagens mais queridos dos doramas. Estes são os títulos que ajudaram a criar o tipo, e alguns que brincam com ele.

## O chefe e a funcionária

- **What's Wrong with Secretary Kim** (2018, 16 episódios): depois de nove anos, a secretária pede demissão e o vice-presidente entra em pânico.
- **Pretendente Surpresa** (2022, 12 episódios): o par do encontro às cegas é o dono da empresa onde ela trabalha.
- **Sorriso Real** (King the Land, 2023, 16 episódios): o herdeiro de um hotel não suporta sorriso falso, e ela sorri por profissão.
- **The Secret Life of My Secretary** (2019, 32 episódios de meia hora): ele deixa de reconhecer rostos, menos o da secretária.

## O chefe fora do escritório

- **Strong Girl Bong-soon** (2017, 16 episódios): o dono de uma empresa de jogos contrata uma guarda-costas com força sobre-humana.
- **Shopaholic Louis** (2016, 16 episódios): um herdeiro mimado perde a memória e vai morar com uma moça do interior.

## Quando a poderosa é ela

- **Rainha das Lágrimas** (Queen of Tears, 2024, 16 episódios): ela é a herdeira das lojas Queens, ele é o marido do interior, e o casamento está por um fio.
- **Pousando no Amor** (Crash Landing on You, 2019, 16 episódios): uma empresária cai de parapente na Coreia do Norte.

## O que é chaebol?

É o nome dos grandes grupos empresariais coreanos controlados por uma família, como Samsung e Hyundai. Nos doramas, a palavra virou apelido para o herdeiro rico. Quando alguém diz "ele é um chaebol", quer dizer que a família dele é dona de quase tudo na história.

## E o CEO das novelinhas?

É o mesmo personagem em alta velocidade: mais frio no começo, mais ciumento no meio e, em muitos casos, com a identidade escondida. Veja como funciona no guia das [novelinhas de bilionário](/guias/novelinhas-de-bilionario).
T,
    'dora' => ['CEOs em episódios de poucos minutos', ['viciada-no-meu-medico-ceo', 'a-ceo-da-cinderela', 'o-soldado-ao-lado-da-ceo-dublado', 'a-surpresa-do-bilionario-dublado'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['novelinhas-de-bilionario', 'doramas-de-casamento-por-contrato', 'doramas-parecidos-com-pousando-no-amor'], 'termos' => ['ceo', 'chaebol', 'herdeiro', 'herdeira', 'secretária'],
],
'doramas-comedia-romantica' => [
    'grupo' => 'listas', 'menu' => 'Comédia romântica', 'titulo' => 'Doramas de comédia romântica: 10 para rir e suspirar', 'busca' => 'Doramas de comédia romântica: 10 séries leves para ver',
    'desc' => 'Dez doramas de comédia romântica leves e divertidos, separados por cenário: cidade pequena, trabalho, faculdade e rivais que se amam.',
    'corpo' => <<<'T'
É o gênero ideal para quem está começando ou precisa descansar de um drama pesado. Escolha pelo cenário que mais combina com você.

## Cidade pequena, vizinhos curiosos

- **Hometown Cha-Cha-Cha** (2021, 16 episódios): uma dentista da capital abre consultório em uma vila de pescadores, onde um faz-tudo resolve a vida de todo mundo.
- **Welcome to Samdal-ri** (2023, 16 episódios): uma fotógrafa famosa volta para Jeju depois de um escândalo e reencontra o amigo de infância.
- **The Potato Lab** (2025, 12 episódios): sim, o romance é em um laboratório de batatas.

## Amizade antiga que muda de nome

- **O Amor Mora ao Lado** (Love Next Door, 2024, 16 episódios): ela larga tudo, volta para a casa dos pais e o vizinho de infância virou arquiteto.
- **Weightlifting Fairy Kim Bok-joo** (2016, 16 episódios): atletas da faculdade, provocação e muita comida.

## Trabalho e confusão

- **Pretendente Surpresa** (2022, 12 episódios): o caminho mais rápido para entender por que tanta gente ama o gênero.
- **Sorriso Real** (2023, 16 episódios): Lee Jun-ho, do 2PM, e Yoona, do Girls' Generation, em um hotel de luxo.
- **Coffee Prince** (2007, 17 episódios): ela se passa por homem para trabalhar em um café só de rapazes.

## De inimigos a namorados

- **Love to Hate You** (2023, 10 episódios): dois adultos com fama de impossíveis e química de sobra.
- **Strong Girl Bong-soon** (2017, 16 episódios): ela levanta um carro com uma mão, ele acha isso lindo.

## Qual ver primeiro?

Se tem pouco tempo, **Love to Hate You**. Se quer uma série abraço, **Hometown Cha-Cha-Cha**. Mais opções rápidas estão na lista de [doramas curtos](/guias/doramas-curtos).
T,
    'dora' => ['Do ódio ao amor, em poucos minutos por vez', ['a-farsa-antes-do-sim-dublado', 'um-beijo-de-natal-do-meu-rival-dublado', 'casei-pobre-amei-um-bilionario-dublado', 'a-ceo-da-cinderela'], ['genero/do-odio-ao-amor', 'Ver do ódio ao amor']],
    'mais' => ['doramas-curtos', 'doramas-com-ceo', 'doramas-escolares'], 'termos' => ['comédia romântica', 'love on the menu', 'romcom'],
],
'doramas-parecidos-com-pousando-no-amor' => [
    'grupo' => 'listas', 'menu' => 'Tipo Pousando no Amor', 'titulo' => 'O que assistir depois de Pousando no Amor e Rainha das Lágrimas', 'busca' => 'Doramas parecidos com Pousando no Amor: 8 para ver depois',
    'desc' => 'Terminou Pousando no Amor ou Rainha das Lágrimas? Veja 8 doramas parecidos, escolhidos pelo que você mais gostou em cada um.',
    'corpo' => <<<'T'
Os dois têm mais em comum do que parece: a mesma roteirista, Park Ji-eun, casal adulto, muito dinheiro em jogo e humor no meio do sofrimento. Em vez de uma lista solta, escolha pelo que ficou fazendo falta.

## Se você quer a mesma roteirista

- **My Love from the Star** (2013, 21 episódios): uma atriz famosa e um alienígena que vive na Coreia há 400 anos.
- **The Legend of the Blue Sea** (2016, 20 episódios): um golpista encontra uma sereia que já conheceu em outra vida.

## Se o que pegou foi o amor impossível

- **Mr. Sunshine: Um Raio de Sol** (2018, 24 episódios): um oficial americano nascido na Coreia e uma nobre da resistência, às vésperas da ocupação japonesa.
- **Descendants of the Sun** (2016, 16 episódios): um capitão das forças especiais e uma médica que não aceita segredos.
- **Goblin** (2016, 16 episódios): um guerreiro imortal procura a noiva que pode encerrar sua vida.

## Se foi o casal que aprende a se cuidar

- **Hometown Cha-Cha-Cha** (2021, 16 episódios): sem grandes tragédias e com uma vila inteira torcendo.
- **It's Okay to Not Be Okay** (2020, 16 episódios): uma escritora de contos sombrios e um cuidador que esqueceu de si.

## Se você gosta de saga de família

- **Se a Vida Te Der Tangerinas** (2025, 16 episódios): uma vida inteira de casamento, contada em estações. Está também entre os [doramas para chorar](/guias/doramas-para-chorar).

## Pousando no Amor terá segunda temporada?

Não há segunda temporada anunciada até a data deste guia. A história fecha nos 16 episódios. Os protagonistas, Hyun Bin e Son Ye-jin, se casaram na vida real em 2022.
T,
    'dora' => ['Romance intenso para a próxima pausa', ['ele-escolheu-outra-no-altar', 'madrasta-por-contrato', 'o-portal-magico-do-amor', 'viciada-no-meu-medico-ceo'], ['genero/romance', 'Ver romances']],
    'mais' => ['doramas-para-chorar', 'doramas-com-ceo', 'doramas-de-epoca'], 'termos' => ['pousando no amor', 'crash landing', 'rainha das lágrimas', 'queen of tears', 'hyun bin', 'son ye'],
],
'doramas-de-epoca' => [
    'grupo' => 'listas', 'menu' => 'Doramas de época', 'titulo' => 'Doramas de época: 11 séries de reis, rainhas e intrigas', 'busca' => 'Doramas de época coreanos: 11 séries de reis e rainhas',
    'desc' => 'Doramas de época (sageuk) para começar: romance no palácio, política, comédia e fantasia, com episódios e o que é a era Joseon.',
    'corpo' => <<<'T'
Em coreano, dorama de época se chama **sageuk**. Não precisa saber história para acompanhar, mas ajuda conhecer uma palavra: Joseon, a dinastia que governou a Coreia de 1392 a 1897 e serve de cenário para quase todos.

## Romance no palácio

- **Vestido com Mangas Vermelhas** (The Red Sleeve, 2021, 17 episódios): uma dama da corte que prefere a liberdade ao amor do rei.
- **O Rei de Porcelana** (The King's Affection, 2021, 20 episódios): uma princesa assume o lugar do irmão gêmeo e governa como homem.
- **Amor ao Luar** (2016, 18 episódios): o príncipe e a moça que entra no palácio disfarçada de eunuco.
- **A Lua que Abraça o Sol** (2012, 20 episódios): a noiva do príncipe é dada como morta e volta sem memória.
- **Meu Príncipe por 100 Dias** (2018, 16 episódios): o príncipe herdeiro perde a memória e se casa em uma aldeia.

## Política e sobrevivência

- **Papel de Rainha** (Under the Queen's Umbrella, 2022, 16 episódios): uma rainha faz de tudo para proteger os filhos na disputa pelo trono.
- **Mr. Sunshine: Um Raio de Sol** (2018, 24 episódios): o fim de Joseon, com fotografia de cinema.
- **Imperatriz Ki** (2013, 51 episódios): de prisioneira a imperatriz da dinastia Yuan.
- **A Joia no Palácio** (2003, 54 episódios): a cozinheira que virou médica do rei, um dos primeiros sucessos mundiais.

## Comédia e fantasia

- **Rainha Cheorin** (Mr. Queen, 2020, 20 episódios): um chef de hoje acorda no corpo da rainha. É o mais engraçado da lista.
- **Alquimia das Almas** (2022, 20 episódios mais 10 da segunda parte): magos, troca de corpos e um reino que não existe nos livros de história.

## Por qual começar?

**Rainha Cheorin** se você acha que não gosta de época, e **Vestido com Mangas Vermelhas** se quer se apaixonar.

## E os de época chineses?

São outro universo, com muitos episódios, figurino elaborado e fantasia com imortais. Nas novelinhas verticais, o tema mais comum é a pessoa de hoje que acorda em um palácio, como contamos em [doramas de viagem no tempo](/guias/doramas-de-viagem-no-tempo).
T,
    'dora' => ['Palácios, impérios e reinos em versão curta', ['do-campones-ao-marido-da-imperatriz', 'o-portal-magico-do-amor', 'a-loba-de-gelo-2', 'casei-com-o-rei-vampiro-depois-que-me-trairam'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['doramas-de-viagem-no-tempo', 'oppa-unnie-hyung-noona', 'doramas-parecidos-com-pousando-no-amor'], 'termos' => ['joseon', 'sageuk', 'de época', 'histórico', 'dinastia', 'palácio'],
],
'doramas-medicos' => [
    'grupo' => 'listas', 'menu' => 'Doramas médicos', 'titulo' => 'Doramas médicos: 9 séries de hospital para acompanhar', 'busca' => 'Doramas médicos: 9 séries de hospital para assistir',
    'desc' => 'Doramas médicos para todos os gostos: amizade em Hospital Playlist, adrenalina em The Trauma Code e romance em Doctor Slump.',
    'corpo' => <<<'T'
Hospital de dorama tem cirurgia impossível, chefe corrupto e, quase sempre, um romance no plantão. A diferença entre eles está na dose de cada coisa.

## Para se sentir em casa

- **Hospital Playlist** (2020, duas temporadas de 12 episódios): cinco médicos amigos desde a faculdade e a banda que eles mantêm nas folgas.
- **Uma Dose Diária de Sol** (2023, 12 episódios): a rotina de uma enfermeira na psiquiatria, com cuidado ao falar de saúde mental.
- **Good Doctor** (2013, 20 episódios): um residente autista na cirurgia infantil. É a série que inspirou a americana The Good Doctor.

## Para ficar sem fôlego

- **The Trauma Code: Heroes on Call** (2025, 8 episódios): resgates, helicóptero e um cirurgião que não aceita perder ninguém.
- **Dr. Romantic** (2016, três temporadas): um cirurgião genial se esconde em um hospital do interior e forma novos médicos.

## Para torcer pelo casal

- **Doctor Slump** (2024, 16 episódios): dois antigos rivais de escola, hoje médicos esgotados, dividem o mesmo teto.
- **Descendants of the Sun** (2016, 16 episódios): a médica e o capitão em missão fora do país.

## Para rir um pouco

- **Doctor Cha** (2023, 16 episódios): depois de 20 anos como dona de casa, ela volta para a residência, no hospital do marido.
- **Ghost Doctor** (2022, 16 episódios): o espírito de um cirurgião arrogante passa a usar o corpo de um residente.

## Qual é o melhor dorama médico?

Depende do que você procura. **Hospital Playlist** é o mais acolhedor, **The Trauma Code** é o mais rápido e **Dr. Romantic** é o que mais rende, com três temporadas para emendar.
T,
    'dora' => ['Médicos geniais em episódios curtos', ['viciada-no-meu-medico-ceo', 'a-mendiga-e-o-bilionario', 'papai-eu-desisto', 'saia-da-minha-propriedade'], ['genero/drama-medico', 'Ver dramas médicos']],
    'mais' => ['doramas-para-chorar', 'doramas-curtos', 'doramas-comedia-romantica'], 'termos' => ['hospital', 'médico', 'médica', 'cirurgião', 'cirurgiã'],
],
'doramas-escolares' => [
    'grupo' => 'listas', 'menu' => 'Doramas escolares', 'titulo' => 'Doramas escolares: 11 séries de colégio, do romance ao terror', 'busca' => 'Doramas escolares: 11 séries de romance, bullying e zumbis',
    'desc' => 'Doramas escolares para todos os climas: primeiro amor em Beleza Verdadeira, briga em Classe dos Heróis Fracos e zumbis na sala.',
    'corpo' => <<<'T'
Uniforme, prova, primeiro amor e, às vezes, zumbi. A escola é o cenário mais versátil dos doramas, então vale escolher pelo clima.

## Primeiro amor

- **Beleza Verdadeira** (True Beauty, 2020, 16 episódios): ela vira a garota mais bonita da escola com maquiagem, e só um colega sabe como é o rosto dela sem nada.
- **Extraordinária Você** (2019, 32 episódios de meia hora): uma aluna descobre que é figurante de uma história em quadrinhos.
- **Quando Voo em Sua Direção** (2023, 24 episódios): romance chinês doce, sem vilão e sem grande sofrimento.
- **Nosso Eterno Verão** (Our Beloved Summer, 2021, 16 episódios): o documentário que gravaram no colégio viraliza anos depois do fim do namoro.

## Crescer dói

- **Vinte e Cinco, Vinte e Um** (2022, 16 episódios): esgrima, amizade e a crise econômica de 1998.
- **Twinkling Watermelon** (2023, 16 episódios): um garoto volta a 1995 e monta uma banda com o próprio pai.

## Bullying e briga

- **Classe dos Heróis Fracos** (2022, duas temporadas de 8 episódios): cabeça contra força bruta.
- **Study Group** (2025, 10 episódios): ele só quer estudar, mas precisa bater em meio colégio antes.
- **Extracurricular** (2020, 10 episódios): o aluno exemplar que comanda um esquema criminoso. Para maiores de 18.

## Os clássicos e o terror

- **Boys Over Flowers** (2009, 25 episódios): a bolsista e os quatro garotos mais ricos do colégio. Muita gente no Brasil começou por ele.
- **All of Us Are Dead** (2022, 12 episódios): o surto começa no laboratório de ciências. A segunda temporada está entre os [doramas de 2027](/guias/doramas-2027).

## Qual é bom para adolescentes?

**Beleza Verdadeira**, **Extraordinária Você** e **Quando Voo em Sua Direção** são os mais leves. Confira sempre a classificação indicativa na plataforma, porque **Extracurricular** e **All of Us Are Dead** são pesados.
T,
    'dora' => ['Romance de colégio e faculdade em episódios curtos', ['um-beijo-de-natal-do-meu-rival-dublado', 'jogue-me-duas-vezes', 'morde-me-com-ternura-herdeiro-vampiro', 'a-omega-humilhada-revida'], ['genero/rom-escolar', 'Ver romances escolares']],
    'mais' => ['doramas-2027', 'doramas-com-idols-de-kpop', 'doramas-tailandeses'], 'termos' => ['escola', 'colégio', 'estudante', 'bullying', 'weak hero', 'all of us are dead'],
],
'doramas-de-viagem-no-tempo' => [
    'grupo' => 'listas', 'menu' => 'Viagem no tempo', 'titulo' => 'Doramas de viagem no tempo: 10 séries com segunda chance', 'busca' => 'Doramas de viagem no tempo: 10 séries como Lovely Runner',
    'desc' => 'De Lovely Runner a Signal: 10 doramas de viagem no tempo, separados entre romance, investigação e segunda chance na vida.',
    'corpo' => <<<'T'
Nos doramas, voltar no tempo quase nunca é ficção científica. É o jeito de perguntar: e se desse para fazer diferente?

## Voltar para salvar alguém

- **Lovely Runner** (2024, 16 episódios): uma fã volta à adolescência do ídolo para evitar a morte dele.
- **O Tempo Traz Você para Mim** (A Time Called You, 2023, 12 episódios): de luto, ela acorda em 1998, no corpo de outra garota.
- **Twinkling Watermelon** (2023, 16 episódios): o filho conhece os pais quando eles tinham a idade dele.

## Voltar para refazer a própria vida

- **A Esposa do Meu Marido** (2024, 16 episódios): dez anos de vantagem sobre quem a traiu.
- **18 Again** (2020, 16 episódios): à beira do divórcio, um pai volta a ter o corpo dos 18 anos.
- **Couple on the Backtrack** (2017, 12 episódios): um casal que se separou acorda na faculdade, antes de se conhecer.

## Resolver um crime pelo passado

- **Signal** (2016, 16 episódios): um rádio liga um policial de hoje a um detetive de décadas atrás. A continuação, The Second Signal, está na nossa cobertura.
- **Tunnel** (2017, 16 episódios): um detetive dos anos 1980 atravessa um túnel e sai 30 anos depois.

## Acordar em outra época

- **Rainha Cheorin** (Mr. Queen, 2020, 20 episódios): um chef no corpo de uma rainha.
- **Amantes da Lua** (2016, 20 episódios): uma mulher de hoje entre os príncipes de Goryeo.

## Viagem no tempo ou renascimento?

Na **viagem no tempo**, a pessoa vai de uma época para outra. No **renascimento**, ela morre e acorda no próprio passado, com todas as lembranças. O segundo tipo domina as novelinhas verticais, quase sempre junto com [vingança](/guias/doramas-de-vinganca).
T,
    'dora' => ['Segunda chance em episódios curtos', ['escolhi-seu-rival-dublado', 'a-verdadeira-herdeira-foi-embora', 'o-portal-magico-do-amor', 'do-campones-ao-marido-da-imperatriz'], ['genero/renascimento', 'Ver histórias de renascimento']],
    'mais' => ['doramas-de-vinganca', 'doramas-de-epoca', 'doramas-escolares'], 'termos' => ['viagem no tempo', 'signal', 'lovely runner', 'volta no tempo'],
],
'doramas-com-idols-de-kpop' => [
    'grupo' => 'listas', 'menu' => 'Doramas com idols', 'titulo' => 'Doramas com idols de K-pop: quem canta e também atua', 'busca' => 'Doramas com idols de K-pop: Jisoo, IU, Suzy e mais',
    'desc' => 'Veja em quais doramas atuam Jisoo, IU, Suzy, Cha Eun-woo, D.O., Rowoon, Jun-ho, Yoona e outros nomes do K-pop.',
    'corpo' => <<<'T'
Muitos protagonistas de dorama começaram em grupos de K-pop. Se você chegou pela música, este é o caminho mais curto para escolher a primeira série.

## Elas

- **Jisoo (BLACKPINK)**: Namorado por Assinatura (2026).
- **IU (solista)**: Hotel del Luna (2019), My Mister (2018) e Se a Vida Te Der Tangerinas (2025).
- **Suzy (miss A)**: Start-Up (2020), Doona! (2023) e Genie, Make a Wish (2025).
- **Yoona (Girls' Generation)**: Sorriso Real (2023).
- **Kim Se-jeong (Gugudan)**: Pretendente Surpresa (2022).
- **Hyeri (Girl's Day)**: Reply 1988 (2015).
- **Nana (After School)**: Mask Girl (2023).

## Eles

- **Cha Eun-woo (ASTRO)**: Beleza Verdadeira (2020) e Rookie Historian Goo Hae-ryung (2019).
- **D.O. (EXO)**: Meu Príncipe por 100 Dias (2018).
- **Lee Jun-ho (2PM)**: Vestido com Mangas Vermelhas (2021), Sorriso Real (2023) e Cashero (2025).
- **Rowoon (ex-SF9)**: O Rei de Porcelana (2021) e Nosso Destino (2023).
- **Jinyoung (GOT7)**: Our Unwritten Seoul (2025).
- **Siwan (ZE:A)**: Run On (2020) e Round 6 (a partir da segunda temporada).

## Por que tanto idol vira ator?

As agências treinam seus artistas em canto, dança e, muitas vezes, atuação. Para a série, um nome conhecido traz público de outros países logo na estreia. Para o artista, é uma carreira que continua quando o grupo desacelera.

## Por onde começar?

Quem gosta de BLACKPINK vai direto para **Namorado por Assinatura**. Para ver a melhor atuação de uma cantora, tente IU em **My Mister**. E, se as gírias do fandom ainda confundem, temos um [dicionário do K-pop](/guias/dicionario-do-kpop). Dá para ler tudo ouvindo a [Rádio Dorama](/radio).
T,
    'dora' => ['Romance jovem para ver entre um clipe e outro', ['jogue-me-duas-vezes', 'um-beijo-de-natal-do-meu-rival-dublado', 'acelerando-meu-coracao-dublado', 'casei-com-o-rei-vampiro-depois-que-me-trairam'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['dicionario-do-kpop', 'grupos-de-kpop-mais-ouvidos', 'doramas-comedia-romantica'], 'termos' => ['idol', 'estreia como atriz', 'estreia como ator', 'jisoo', 'cha eun', 'newjeans'],
],
'doramas-de-acao' => [
    'grupo' => 'listas', 'menu' => 'Doramas de ação', 'titulo' => 'Doramas de ação: 12 séries de luta, tiro e perseguição', 'busca' => 'Doramas de ação: 12 séries de luta para maratonar',
    'desc' => 'Doramas de ação e luta para maratonar: boxe em Cães de Caça, agentes secretos, máfia e superpoderes, com ano e número de episódios.',
    'corpo' => <<<'T'
Dorama não é só romance. Nos de ação, a coreografia das lutas é o prato principal, e muitos têm menos de 12 episódios. Escolha pelo tipo de briga.

## Luta corpo a corpo

- **Cães de Caça** (Bloodhounds, 2023 e 2026, 8 e 7 episódios): dois boxeadores jovens contra agiotas.
- **My Name** (2021, 8 episódios): ela entra na polícia, a mando de um chefão, para achar quem matou o pai.
- **Sem Piedade** (Mercy for None, 2025, 7 episódios): um ex-gângster volta ao submundo depois da morte do irmão.
- **Classe dos Heróis Fracos** (2022, duas temporadas de 8 episódios): briga de colégio, com o aluno mais inteligente da sala.

## Tiro e perseguição

- **Gatilho** (Trigger, 2025, 10 episódios): armas ilegais se espalham por um país onde quase ninguém pode ter uma.
- **Uma Loja para Assassinos** (A Shop for Killers, 2024, 8 episódios na primeira temporada): ela herda do tio uma loja nada comum.
- **Vagabond** (2019, 16 episódios): um dublê investiga a queda do avião em que estava o sobrinho.
- **Iris** (2009, 20 episódios): agentes secretos, um dos clássicos do gênero.

## Ação com romance

- **Healer** (2014, 20 episódios): um mensageiro noturno que ninguém vê e a repórter que quer descobrir quem ele é.
- **Vincenzo** (2021, 20 episódios): um advogado da máfia italiana volta para Seul. Também é um dos melhores [doramas de vingança](/guias/doramas-de-vinganca).

## Ação com superpoderes

- **Em Movimento** (Moving, 2023, 20 episódios): pais e filhos escondem o que conseguem fazer.
- **The WONDERfools** (2026, 8 episódios): três desajustados ganham poderes com defeito em 1999.

## Por qual começar?

**My Name** se você quer algo curto e intenso. **Healer** se prefere um casal no meio da confusão. **Cães de Caça** se gosta de boxe e amizade.
T,
    'dora' => ['Perigo e chefões em episódios curtos', ['o-taxista-de-ferro-dublado', 'o-soldado-ao-lado-da-ceo-dublado', 'nas-maos-do-mafioso', 'saia-da-minha-propriedade'], ['genero/mafia', 'Ver séries de máfia']],
    'mais' => ['doramas-de-vinganca', 'doramas-de-terror', 'novelinhas-de-mafia'], 'termos' => ['de ação', 'mission: cross', 'agente secreto', 'agentes', 'cães de caça', 'espiã', 'espiões'],
],
'doramas-parecidos-com-beleza-verdadeira' => [
    'grupo' => 'listas', 'menu' => 'Tipo Beleza Verdadeira', 'titulo' => 'Doramas parecidos com Beleza Verdadeira: 8 para ver depois', 'busca' => 'Doramas parecidos com Beleza Verdadeira: 8 séries',
    'desc' => 'Terminou Beleza Verdadeira? Veja 8 doramas parecidos, com transformação, triângulo amoroso, romance de colégio e muita autoestima.',
    'corpo' => <<<'T'
**Beleza Verdadeira** (True Beauty, 2020, 16 episódios) mistura maquiagem, segredo, bullying e um triângulo que divide a internet até hoje. Escolha o próximo pelo que você mais gostou.

## Se o que pegou foi a transformação

- **Minha Identidade É Beleza Gangnam** (2018, 16 episódios): ela faz plástica para fugir do bullying e reencontra um colega do colégio na faculdade. Também tem Cha Eun-woo.
- **She Was Pretty** (2015, 16 episódios): a menina popular e o garoto tímido trocam de lugar quando crescem.
- **Beleza Interior** (The Beauty Inside, 2018, 16 episódios): uma atriz troca de rosto uma semana por mês.

## Se foi o romance de colégio

- **Extraordinária Você** (2019, 32 episódios de meia hora): a aluna descobre que é figurante de um quadrinho.
- **Spirit Fingers** (2025, 12 episódios): uma garota insegura entra em um clube de desenho em que cada um tem uma cor.
- **Love Alarm** (2019, 8 episódios mais 6 da segunda temporada): um aplicativo avisa quando alguém por perto gosta de você.

## Se você quer mais do elenco

- **My Dearest Nemesis** (2025, 12 episódios): Mun Ka-young reencontra no trabalho o garoto que conheceu em um jogo on-line.
- **The WONDERfools** (2026, 8 episódios): Cha Eun-woo em comédia de superpoderes.

## Quem fica com quem em Beleza Verdadeira?

**Atenção, spoiler.** Ju-kyung termina com Su-ho, personagem de Cha Eun-woo. Seo-jun, vivido por Hwang In-yeop, fica como amigo e segue a carreira de cantor.

## Terá segunda temporada?

Não há segunda temporada anunciada até a data deste guia. Se a saudade for de uniforme e recreio, veja a lista de [doramas escolares](/guias/doramas-escolares).
T,
    'dora' => ['Romance jovem em episódios curtos', ['um-beijo-de-natal-do-meu-rival-dublado', 'jogue-me-duas-vezes', 'acelerando-meu-coracao-dublado', 'a-farsa-antes-do-sim-dublado'], ['genero/rom-escolar', 'Ver romances escolares']],
    'mais' => ['doramas-escolares', 'doramas-comedia-romantica', 'atores-coreanos'], 'termos' => ['beleza verdadeira', 'true beauty', 'mun ka', 'moon ga', 'hwang in'],
],
'doramas-parecidos-com-a-imperatriz-se-casou-novamente' => [
    'grupo' => 'listas', 'menu' => 'Tipo A Imperatriz', 'titulo' => 'A Imperatriz Se Casou Novamente: episódios, 2ª temporada e 7 doramas parecidos', 'busca' => 'A Imperatriz Se Casou Novamente: episódios e doramas parecidos',
    'desc' => 'Quantos episódios tem A Imperatriz Se Casou Novamente, quem está no elenco, se haverá segunda temporada e 7 doramas parecidos.',
    'corpo' => <<<'T'
O imperador pede o divórcio para ficar com outra. A imperatriz aceita, com uma condição: autorização para se casar com o herdeiro do reino vizinho. É dessa cena que nasce **A Imperatriz Se Casou Novamente**.

## Quantos episódios tem?

São **10 episódios**, no Disney+, com áudio em coreano e opção dublada. Os quatro primeiros saíram em 3 de novembro de 2026 e a previsão era terminar em 25 de novembro. A história vem de um romance on-line que também virou quadrinho.

## Quem é quem

- **Navier**: a imperatriz, vivida por Shin Min-a.
- **Sovieshu**: o imperador, vivido por Ju Ji-hoon.
- **Heinrey**: o príncipe do Reino Ocidental, vivido por Lee Jong-suk.
- **Rashta**: a mulher que se aproxima do imperador, vivida por Lee Se-young.

## Vai ter segunda temporada?

Ainda não há confirmação do Disney+ até a data deste guia. O romance original é longo, então material não falta.

## O que ver depois: rainhas que não abaixam a cabeça

- **Papel de Rainha** (2022, 16 episódios): uma rainha enfrenta o palácio inteiro pelos filhos.
- **Imperatriz Ki** (2013, 51 episódios): de prisioneira a imperatriz, com dois homens poderosos no caminho.
- **Rainha Cheorin** (Mr. Queen, 2020, 20 episódios): a versão engraçada, com um chef preso no corpo da rainha.

## O que ver depois: amor e coroa

- **Perfect Crown** (2026, 12 episódios): IU e Byeon Woo-seok em uma Coreia que ainda tem família real.
- **Vestido com Mangas Vermelhas** (2021, 17 episódios): Lee Se-young, a Rashta, em um dos romances mais tristes do gênero.
- **Alquimia das Almas** (2022, 20 episódios mais 10): fantasia em um reino inventado.

## O que ver depois: a volta por cima da esposa

- **A Esposa do Meu Marido** (Marry My Husband, 2024, 16 episódios): traída, ela volta dez anos no tempo.

Quem gosta desse momento em que ele percebe o que perdeu vai se achar nas [novelinhas de ex-marido arrependido](/guias/novelinhas-ex-marido-arrependido). Para mais reis e rainhas, veja os [doramas de época](/guias/doramas-de-epoca).
T,
    'dora' => ['Ela foi embora, e ele se arrependeu', ['a-gloria-da-ex-esposa-bilionaria-apos-o-divorcio', 'ele-escolheu-outra-no-altar', 'do-campones-ao-marido-da-imperatriz', 'de-dona-de-casa-a-rainha-dos-bilhoes'], ['genero/pos-divorcio', 'Ver histórias pós-divórcio']],
    'mais' => ['doramas-de-epoca', 'novelinhas-ex-marido-arrependido', 'doramas-de-vinganca'], 'termos' => ['imperatriz se casou', 'remarried empress', 'shin min'],
],
'doramas-de-terror' => [
    'grupo' => 'listas', 'menu' => 'Terror e suspense', 'titulo' => 'Doramas de terror e suspense: 11 séries para ver de luz acesa', 'busca' => 'Doramas de terror e suspense: 11 séries para assistir',
    'desc' => 'Doramas de terror e suspense: zumbis em Kingdom, monstros em Sweet Home, espíritos em Revenant e assassinos, com grau de medo.',
    'corpo' => <<<'T'
O terror coreano gosta mais de clima do que de susto fácil. A lista vai do sobrenatural ao suspense policial, com um aviso sobre o que cada um tem de pesado.

## Zumbis e monstros

- **Kingdom** (2019, duas temporadas de 6 episódios): zumbis na era Joseon.
- **All of Us Are Dead** (2022, 12 episódios): o surto começa em um colégio.
- **Sweet Home** (2020, três temporadas de 10, 8 e 8 episódios): moradores de um prédio viram monstros. A primeira é a mais elogiada.
- **Parasyte: The Grey** (2024, 6 episódios): parasitas tomam o cérebro das pessoas.

## Espíritos e possessão

- **Revenant** (2023, 12 episódios): uma jovem é seguida por um demônio que realiza desejos.
- **The Guest** (2018, 16 episódios): um vidente, um padre e uma policial atrás de um espírito. É o mais assustador da lista.
- **Profecia do Inferno** (Hellbound, 2021, duas temporadas de 6 episódios): criaturas anunciam o dia da morte de cada pecador.

## Medo de gente

- **Strangers from Hell** (2019, 10 episódios): a pensão barata tem os piores vizinhos possíveis.
- **Beyond Evil** (2021, 16 episódios): dois policiais desconfiam um do outro.
- **Flor do Mal** (Flower of Evil, 2020, 16 episódios): a detetive começa a suspeitar do marido perfeito.

## Terror para quem tem medo

- **The Master's Sun** (2013, 17 episódios): ela vê fantasmas, e eles somem quando ela toca no chefe. Tem mais romance do que susto.

## Qual é o menos pesado?

**The Master's Sun**, sem dúvida. Depois dele, **Kingdom**, que tem sangue, mas funciona como aventura. Deixe **The Guest** para quando houver companhia. Quem prefere pancadaria a fantasma pode ir para os [doramas de ação](/guias/doramas-de-acao).
T,
    'dora' => ['Criaturas da noite, com romance no lugar do susto', ['casei-com-o-rei-vampiro-depois-que-me-trairam', 'morde-me-com-ternura-herdeiro-vampiro', 'a-loba-de-gelo-2', 'tarde-demais-sou-a-companheira-do-alfa-db3c'], ['genero/vampiro', 'Ver séries de vampiro']],
    'mais' => ['doramas-de-acao', 'novelinhas-de-lobisomem', 'doramas-escolares'], 'termos' => ['terror', 'suspense', 'zumbi', 'zumbis', 'sobrenatural', 'assombra'],
],
'doramas-mulher-disfarcada-de-homem' => [
    'grupo' => 'listas', 'menu' => 'Ela se disfarça de homem', 'titulo' => 'Doramas em que ela se disfarça de homem: 7 séries', 'busca' => 'Dorama em que ela se disfarça de homem: 7 séries',
    'desc' => 'Procurando aquele dorama em que a mulher finge ser homem? Veja 7 séries, com o motivo do disfarce para você reconhecer a história.',
    'corpo' => <<<'T'
Você viu um trecho, não pegou o nome e só lembra que ela fingia ser homem. O motivo do disfarce costuma ser a melhor pista, então a lista começa por ele.

## Nos dias de hoje

- **Para conseguir emprego em uma cafeteria**: **Coffee Prince** (2007, 17 episódios), com Yoon Eun-hye e Gong Yoo.
- **Para substituir o irmão gêmeo em uma banda**: **You're Beautiful** (2009, 16 episódios), com Park Shin-hye.
- **Para estudar no colégio do ídolo dela**: **To the Beautiful You** (2012, 16 episódios), com Sulli e Minho, do SHINee.
- **Porque foi criada como menino pela família**: **Bromance** (2015, 18 episódios), que é taiwanês.

## Em época antiga

- **Para assumir o lugar do irmão morto no trono**: **O Rei de Porcelana** (2021, 20 episódios), com Park Eun-bin e Rowoon.
- **Porque foi parar no palácio como eunuco**: **Amor ao Luar** (2016, 18 episódios), com Kim Yoo-jung e Park Bo-gum.
- **Para estudar em uma escola proibida a mulheres**: **Sungkyunkwan Scandal** (2010, 20 episódios), com Park Min-young.

## E quando é o contrário?

Em **The Tale of Nokdu** (2019, 32 episódios de meia hora), é ele quem se veste de mulher para entrar em uma aldeia só de viúvas. Em **Rainha Cheorin** (2020, 20 episódios), um chef acorda no corpo da rainha, então não é disfarce, é troca de corpo.

## Por qual começar?

**Coffee Prince** se quer o clássico, **O Rei de Porcelana** se quer se emocionar e **Amor ao Luar** se quer um casal fofo. Os do palácio também estão na lista de [doramas de época](/guias/doramas-de-epoca).
T,
    'dora' => ['Identidade secreta em episódios curtos', ['casamento-relampago-com-o-bilionario-secreto', 'casei-pobre-amei-um-bilionario-dublado', 'o-soldado-ao-lado-da-ceo-dublado', 'a-farsa-antes-do-sim-dublado'], ['genero/ident-oculta', 'Ver identidade oculta']],
    'mais' => ['doramas-de-epoca', 'doramas-comedia-romantica', 'doramas-de-viagem-no-tempo'], 'termos' => ['disfarça', 'disfarçada', 'coffee prince', 'rei de porcelana', 'park eun-bin', 'park eun bin'],
],
'doramas-2027' => [
    'grupo' => 'listas', 'menu' => 'Doramas de 2027', 'titulo' => 'Doramas de 2027: estreias e segundas temporadas já previstas', 'busca' => 'Doramas de 2027: datas de estreia e séries que voltam',
    'desc' => 'O que já se sabe dos doramas de 2027: datas de janeiro a maio, All of Us Are Dead 2, elenco e o que ainda não foi confirmado.',
    'corpo' => <<<'T'
O calendário de 2027 ainda está sendo montado, e os canais mudam datas com frequência. Aqui separamos o que tem dia marcado do que ainda é só previsão.

## Janeiro

- **R.P.M.: Retired Personnel Management** (tvN, 4 de janeiro): comédia de ação com Cha Seung-won.
- **Portraits of Delusion** (Disney+, 6 de janeiro): mistério com Suzy e Kim Seon-ho.
- **My Ghostly Running Mate** (tvN, 16 de janeiro): fantasia política com Kim Yoon-seok e Kim Seon-ho.
- **Gold Digger** (JTBC, 23 de janeiro): romance de mistério com Kim Hee-ae.

## De fevereiro a maio

- **Dash** (SBS, fevereiro): com Shin Hye-sun, Kim Jun-han e Park Bo-kyung.
- **Kin and Sin** (março): com Yoon Kye-sang e Han Suk-kyu.
- **Nightmare** (14 de abril): com Kim Nam-gil e Lee Yoo-mi.
- **Love Bait** (SBS e Netflix, maio): com Chae Soo-bin e Woo Do-hwan.

## Quando estreia All of Us Are Dead 2?

A Netflix ainda não anunciou o dia. As gravações terminaram em fevereiro de 2026, e a imprensa espera a estreia para o começo de 2027. Park Ji-hu, Yoon Chan-young, Cho Yi-hyun e Lomon voltam.

## Sem data, mas em produção para a Netflix

- **Grand Galaxy Hotel**, com Lee Do-hyun e Shin Si-ah
- **Men of the Harem**, com Suzy
- **The Twilight Between Us**, com Gang Dong-won e Kim Go-eun
- **The Generals**, com Son Suk-ku, Ha Jung-woo e Ji Chang-wook

## Como não perder nenhuma estreia

A nossa [agenda](/agenda) mostra as próximas datas com contagem de dias. As datas são as da Coreia, e a chegada ao Brasil depende da plataforma.

Fontes: [What's on Netflix](https://www.whats-on-netflix.com/news/all-of-us-are-dead-season-2-on-netflix-everything-we-know-so-far-2/) e [Screen Rant](https://screenrant.com/every-k-drama-series-netflix-2027/).
T,
    'dora' => ['Para ver enquanto a estreia não chega', ['saia-da-minha-propriedade', 'o-taxista-de-ferro-dublado', 'nas-maos-do-mafioso', 'a-baba-da-filha-do-mafioso'], ['genero/novo', 'Ver as novidades']],
    'mais' => ['doramas-escolares', 'doramas-curtos', 'doramas-com-idols-de-kpop'], 'termos' => ['2027', 'teaser', 'trailer', 'estreias'],
],
'novelinhas-de-bilionario' => [
    'grupo' => 'novelinhas', 'menu' => 'Novelinhas de bilionário', 'titulo' => 'Novelinhas de bilionário: por que ele sempre finge ser pobre', 'busca' => 'Novelinha do bilionário disfarçado: o que é e onde assistir',
    'desc' => 'Entenda as novelinhas de bilionário disfarçado: os tipos de história, as cenas que sempre aparecem e séries para assistir no celular.',
    'corpo' => <<<'T'
Você viu um trecho no celular: a moça se casa com um motorista, a família ri dela e, no fim, o motorista é dono da cidade. Isso é uma novelinha de bilionário, um dos temas mais comuns das séries verticais.

## Como a história funciona

Ela precisa casar depressa, para fugir de um pretendente ou para ajudar alguém. Ele aceita, mas esconde quem é. A graça está em saber o segredo antes dela e esperar a cara dos parentes quando descobrirem.

## Os quatro tipos mais comuns

- **Casamento relâmpago**: os dois se casam no primeiro dia e se conhecem depois.
- **Noiva substituta**: ela entra no lugar da irmã e encontra um noivo que não é o monstro que diziam.
- **Herdeiro escondido**: ele trabalha em um emprego simples para fugir da família ou testar as pessoas.
- **Ela é a bilionária**: a esposa desprezada era dona da empresa. É parente das histórias de [ex-marido arrependido](/guias/novelinhas-ex-marido-arrependido).

## As cenas que nunca faltam

O cartão preto recusado que depois funciona, a fila de carros na porta, o gerente que se curva para o "pobre" e a sogra que pede desculpas. Repete, e é por isso que é gostoso.

## Como achar a novelinha que apareceu no meu celular?

- Anote o nome dos personagens, porque o mesmo vídeo circula com títulos diferentes.
- Procure a frase da legenda entre aspas no buscador.
- Veja se o título tem versão dublada e legendada, que costumam ser páginas separadas.

Desconfie de grupos e perfis que cobram por "link completo". Prefira o site ou o aplicativo que tem a série no catálogo.

## Quanto tempo leva para ver uma inteira?

As séries desta página têm de 34 a 52 episódios curtos. No ritmo de 1 a 3 minutos cada, dá para terminar em uma noite.
T,
    'dora' => ['Bilionários disfarçados para ver agora', ['casamento-relampago-com-o-bilionario-secreto', 'casei-pobre-amei-um-bilionario-dublado', 'a-surpresa-do-bilionario-dublado', 'a-mendiga-e-o-bilionario'], ['genero/ident-oculta', 'Ver mais como estas']],
    'mais' => ['doramas-de-casamento-por-contrato', 'novelinhas-ex-marido-arrependido', 'novelinhas-dubladas'], 'termos' => ['bilionário', 'microdrama', 'micro-dorama', 'novelinha', 'vertical'],
],
'novelinhas-de-mafia' => [
    'grupo' => 'novelinhas', 'menu' => 'Novelinhas de máfia', 'titulo' => 'Novelinhas de máfia: o chefão, a noiva e o acordo perigoso', 'busca' => 'Novelinha de máfia: tipos de história e séries para assistir',
    'desc' => 'O que são as novelinhas de máfia, o que quer dizer don, consigliere e capo, e quais séries assistir em episódios curtos no celular.',
    'corpo' => <<<'T'
O chefão que assusta a cidade inteira e obedece a uma única pessoa. A novelinha de máfia junta perigo, casamento forçado pelas circunstâncias e um protetor que não sabe dizer que ama.

## De onde vem esse tipo de história

O tema já existia em livros de romance e ganhou força nos vídeos verticais, principalmente nas produções com elenco ocidental. Os nomes são italianos, irlandeses ou russos, e o cenário costuma ser Nova York ou Chicago.

## As histórias que mais se repetem

- **A dívida**: ela aceita o acordo para salvar alguém da família.
- **A troca de noivas**: a irmã foge e ela sobe ao altar no lugar.
- **A babá**: ela cuida da filha dele e descobre quem é o patrão.
- **O arrependimento**: ele percebe tarde demais quem o amava de verdade.

## Pequeno dicionário da máfia de novelinha

- **Don**: o chefe da família.
- **Capo**: quem comanda um grupo abaixo do don.
- **Consigliere**: o conselheiro, em geral o único que diz a verdade ao chefe.
- **Omertà**: a lei do silêncio.

## Tem dorama coreano de máfia?

Tem. **Vincenzo** (2021, 20 episódios) é o mais famoso, com um advogado da máfia italiana em Seul, e está na lista de [doramas de vingança](/guias/doramas-de-vinganca). **My Name** (2021, 8 episódios) segue uma jovem dentro de uma gangue.

## É para que idade?

Em geral, para adultos. Há violência, sequestro e relações de controle tratadas como romance. É fantasia para divertir, não modelo de namoro.
T,
    'dora' => ['Novelinhas de máfia para ver agora', ['nas-maos-do-mafioso', 'o-chefe-da-mafia-implora', 'a-baba-da-filha-do-mafioso', 'meu-novo-marido-e-o-don-dublado'], ['genero/mafia', 'Ver séries de máfia']],
    'mais' => ['doramas-de-vinganca', 'novelinhas-de-bilionario', 'novelinhas-de-lobisomem'], 'termos' => ['máfia', 'mafioso', 'gângster', 'gangue'],
],
'novelinhas-de-lobisomem' => [
    'grupo' => 'novelinhas', 'menu' => 'Alfa, luna e lobisomem', 'titulo' => 'Novelinhas de lobisomem: o que são alfa, luna e ômega', 'busca' => 'Alfa, luna e ômega: o que significam nas novelinhas de lobisomem',
    'desc' => 'Alfa, beta, ômega, luna, companheira e rejeição: entenda os termos das novelinhas de lobisomem e veja séries para assistir.',
    'corpo' => <<<'T'
Se você caiu em uma novelinha em que alguém grita "eu, alfa, rejeito você como minha luna", este guia é para você. As histórias de lobisomem têm regras próprias, e quase todas usam as mesmas palavras.

## O que significa cada termo

- **Alfa**: o líder da alcateia, forte, rico e quase sempre o par romântico.
- **Luna**: a companheira do alfa, que governa ao lado dele.
- **Beta**: o braço direito do alfa.
- **Ômega**: a posição mais baixa da alcateia. A heroína costuma começar aqui.
- **Companheira ou companheiro destinado** (*mate*): o par escolhido pelo destino ou pela deusa da lua.
- **Rejeição**: quando um dos dois recusa esse laço em voz alta. É o ponto de partida de muitas tramas.
- **Alcateia**: o grupo, com território e leis.
- **Rei alfa**: quem está acima dos outros alfas.

## Como costuma ser a história

A ômega maltratada é rejeitada pelo alfa, vai embora e descobre que tem um poder raro ou outro companheiro, mais forte. Quando o ex percebe o erro, já é tarde. É o mesmo gosto das novelinhas de [ex-marido arrependido](/guias/novelinhas-ex-marido-arrependido), com lua cheia.

## Alfa e ômega quer dizer a mesma coisa em todo lugar?

Não. No **omegaverse**, muito usado em histórias BL e em quadrinhos asiáticos, alfa, beta e ômega são quase um segundo gênero, com regras próprias. Nas novelinhas de lobisomem, são cargos dentro da alcateia.

## E vampiro?

É o vizinho do gênero. Troque a alcateia pelo clã e a luna pela noiva, e a estrutura continua parecida: um ser poderoso, uma humana diferente e um segredo de sangue.
T,
    'dora' => ['Alfas, lunas e vampiros para ver agora', ['tarde-demais-sou-a-companheira-do-alfa-db3c', 'a-baba-humana-do-rei-alfa-fc42', 'minha-irma-me-roubou-tudo-dublado', 'casei-com-o-rei-vampiro-depois-que-me-trairam'], ['genero/lobisomem', 'Ver séries de lobisomem']],
    'mais' => ['novelinhas-ex-marido-arrependido', 'novelinhas-de-mafia', 'novelinhas-dubladas'], 'termos' => ['lobisomem', 'vampiro', 'vampira', 'fantasma', 'fantasia'],
],
'novelinhas-ex-marido-arrependido' => [
    'grupo' => 'novelinhas', 'menu' => 'Ex-marido arrependido', 'titulo' => 'Novelinhas de ex-marido arrependido: quando ele percebe tarde demais', 'busca' => 'Novelinha do ex-marido arrependido: histórias e onde assistir',
    'desc' => 'Ela pede o divórcio, ele ri, e a vida dos dois vira. Entenda as novelinhas de ex-marido arrependido e veja séries para assistir.',
    'corpo' => <<<'T'
Ela assina o divórcio sem pedir nada. Ele acha que ela volta em uma semana. Dez episódios depois, ele está na chuva pedindo perdão. Poucos temas rendem tantos comentários quanto este.

## Por que faz tanto sucesso

A história entrega uma satisfação simples: alguém que não foi valorizado finalmente é visto. Não é bem vingança, porque ela não precisa fazer nada contra ele. Basta viver melhor.

## As versões mais comuns

- **A esposa era a rica**: ela escondia a fortuna, e a empresa dele dependia dela.
- **O primeiro amor voltou**: ele larga a família por alguém do passado e se arrepende.
- **A filha desiste primeiro**: a criança para de chamar de pai, e isso dói mais que o divórcio.
- **Abandonada no altar**: ele escolhe outra na hora do sim, e ela reconstrói a vida sem ele.

## Eles voltam no final?

Depende da série. Existem duas linhas: a da **reconquista**, em que ele muda e recebe outra chance, e a do **tarde demais**, em que ela segue com outro ou sozinha. Na busca, "reconquistar a esposa" leva à primeira, e "marido arrependido" costuma levar à segunda.

## Tem dorama longo com essa história?

- **Rainha das Lágrimas** (2024, 16 episódios): o casal está para se separar quando precisa se unir de novo.
- **The World of the Married** (2020, 16 episódios): a versão sem perdão, bem mais sombria.
- **18 Again** (2020, 16 episódios): ele ganha um corpo jovem e enxerga o que perdeu em casa.

Se prefere quando ela parte para o ataque, vá para os [doramas de vingança](/guias/doramas-de-vinganca).
T,
    'dora' => ['Tarde demais para pedir perdão', ['a-gloria-da-ex-esposa-bilionaria-apos-o-divorcio', 'papai-eu-desisto', 'ele-escolheu-outra-no-altar', 'de-dona-de-casa-a-rainha-dos-bilhoes'], ['genero/pos-divorcio', 'Ver histórias pós-divórcio']],
    'mais' => ['doramas-de-vinganca', 'novelinhas-de-bilionario', 'novelinhas-de-lobisomem'], 'termos' => ['divórcio', 'ex-marido', 'ex-esposa', 'traição'],
],
'novelinhas-dubladas' => [
    'grupo' => 'novelinhas', 'menu' => 'Novelinhas dubladas', 'titulo' => 'Novelinhas dubladas: como achar a versão em português', 'busca' => 'Novelinhas dubladas em português: como achar e assistir',
    'desc' => 'Como encontrar novelinhas dubladas em português, por que o título muda de um lugar para o outro e séries dubladas para assistir.',
    'corpo' => <<<'T'
Novelinha é para ver lavando louça, no ônibus ou com o celular apoiado na mesa. Por isso a versão dublada é tão procurada: não precisa ficar lendo legenda em tela pequena.

## Como achar a versão dublada

- Junte **dublado** ao nome da série na busca. Muitas plataformas criam uma página para cada versão.
- Na Doraimando, as dubladas trazem a palavra no título e ficam reunidas em um gênero próprio.
- Se só achar legendada, procure pelo tema. As histórias de [bilionário](/guias/novelinhas-de-bilionario) e de [máfia](/guias/novelinhas-de-mafia) têm várias opções em português.

## Por que o mesmo título tem nomes diferentes?

Porque a tradução é feita por cada distribuidor. Um título como "The CEO's Secret Wife" pode virar "A Esposa Secreta do CEO" em um lugar e "Casada em Segredo com o Chefe" em outro. Para confirmar que é a mesma série, compare o rosto dos atores e o nome dos personagens na sinopse.

## Dublagem com inteligência artificial: dá para perceber?

Às vezes. Parte dos micro-doramas usa voz sintética para chegar a vários idiomas de uma vez. Os sinais mais comuns são emoção igual em todas as falas, respiração ausente e nomes próprios pronunciados de um jeito estranho.

## Dublado ou legendado?

Dublado para acompanhar fazendo outra coisa. Legendado para ouvir a voz original e aprender algumas palavras. Se este for o seu caso, veja as [frases em coreano que mais aparecem](/guias/frases-em-coreano-dos-doramas).
T,
    'dora' => ['Novelinhas dubladas para ver agora', ['de-plebeia-a-princesa-da-mafia-dublado', 'o-taxista-de-ferro-dublado', 'o-soldado-ao-lado-da-ceo-dublado', 'escolhi-seu-rival-dublado'], ['genero/dublado', 'Ver todas as dubladas']],
    'mais' => ['novelinhas-de-bilionario', 'novelinhas-de-mafia', 'frases-em-coreano-dos-doramas'], 'termos' => ['dublado', 'dublada', 'dublagem'],
],
'novela-das-frutas' => [
    'grupo' => 'novelinhas', 'menu' => 'Novela das frutas', 'titulo' => 'Novela das frutas: quem são Moranguete e Abacatudo', 'busca' => 'Novela das frutas: Moranguete, Abacatudo e onde assistir',
    'desc' => 'O que é a novela das frutas, quem são Moranguete e Abacatudo, onde assistir, como é feita com IA e por que não é para crianças.',
    'corpo' => <<<'T'
Um morango traído por um abacate, com direito a barraco e reconciliação. A **novela das frutas** é uma série de vídeos curtos feitos com inteligência artificial, em que frutas ganham rosto, voz e problemas de gente grande. Em 2026, virou febre no Brasil.

## Quem são Moranguete e Abacatudo?

São o casal mais conhecido. **Moranguete** é o morango e **Abacatudo** é o abacate, e a história deles gira em torno de traição, briga e reconciliação. Como muitos perfis fazem a própria versão, a trama muda de um canal para outro.

## De onde veio a ideia?

A versão brasileira é uma adaptação de **Fruit Love Island**, tendência que se popularizou nos Estados Unidos. Aqui ela ganhou o tempero das novelas de TV e das novelinhas verticais. Marcas conhecidas também entraram na brincadeira.

## Onde assistir?

No TikTok e no Instagram, em perfis dedicados ao tema. Cada parte costuma ter de dois a quatro minutos e termina em suspense. Não existe um canal único nem uma ordem oficial, então siga o mesmo perfil para não se perder.

## É para crianças?

Não, apesar da aparência de desenho. Há cenas sexuais, violência doméstica e nenhuma classificação indicativa. As histórias também foram criticadas por retratar as mulheres como interesseiras.

## Novela de IA e novelinha vertical são a mesma coisa?

Não. As duas são curtas e feitas para o celular, mas a novelinha vertical tradicional tem atores de verdade, roteiro fechado e final. Se o que prende você é a traição seguida de arrependimento, veja as [novelinhas de ex-marido arrependido](/guias/novelinhas-ex-marido-arrependido).
T,
    'dora' => ['Traição e reviravolta, com atores de verdade', ['minha-irma-me-roubou-tudo-dublado', 'ele-escolheu-outra-no-altar', 'coracao-ja-era-dublado', 'escolhi-seu-rival-dublado'], ['genero/vinganca', 'Ver histórias de vingança']],
    'mais' => ['novelinhas-ex-marido-arrependido', 'novelinhas-dubladas', 'novelinhas-de-bilionario'], 'termos' => ['novela das frutas', 'moranguete', 'inteligência artificial'],
],
'oppa-unnie-hyung-noona' => [
    'grupo' => 'dicionario', 'menu' => 'Oppa, unnie, hyung e noona', 'titulo' => 'Oppa, unnie, hyung e noona: o que significam e quem usa', 'busca' => 'O que significa oppa, unnie, hyung e noona nos doramas',
    'desc' => 'Oppa, unnie, hyung, noona, sunbae, ssi e ajumma: o que cada palavra significa, quem pode usar e por que vira cena de romance.',
    'corpo' => <<<'T'
Em coreano, chamar alguém mais velho só pelo nome soa rude. Por isso existem palavras para cada relação, e a escolha certa depende de duas coisas: quem fala e com quem fala.

## As quatro principais

- **Oppa**: mulher falando com um homem mais velho e próximo.
- **Unnie**: mulher falando com uma mulher mais velha e próxima.
- **Hyung**: homem falando com um homem mais velho e próximo.
- **Noona**: homem falando com uma mulher mais velha e próxima.

As quatro querem dizer irmão ou irmã mais velha, mas valem também para amigos e, no caso de oppa e noona, para namorados.

## Por que oppa vira cena de romance?

Porque marca intimidade. Quando a personagem troca o nome formal por **oppa**, a relação mudou. Em muitas séries, ele passa episódios inteiros pedindo para ser chamado assim.

## Outras formas de tratamento

- **Ssi**: depois do nome, como um "senhor" ou "senhora" educado. Min-ji ssi.
- **Nim**: ainda mais respeitoso. Aparece em *seonsaengnim*, professor ou médico, e *sajangnim*, dono da empresa.
- **Sunbae** e **hoobae**: veterano e novato na escola, no trabalho ou no K-pop.
- **Dongsaeng**: irmão ou amigo mais novo.
- **Maknae**: o caçula do grupo.
- **Ajumma** e **ajusshi**: senhora e senhor de meia-idade. Chamar uma mulher jovem de ajumma é ofensa clássica de comédia.
- **Eomma** e **appa**: mamãe e papai.
- **Halmeoni** e **harabeoji**: avó e avô.

## Posso chamar meu ídolo de oppa?

Mulheres fazem isso com artistas mais velhos que elas. Se o artista for mais novo, a palavra não cabe. Homens usam **hyung**.

## Por que perguntam a idade logo que se conhecem?

Para saber como se tratar. Um ano de diferença já muda a palavra. Quando os dois têm a mesma idade, viram **chingu**, amigos, e podem falar de modo informal.
T,
    'dora' => ['Pratique o ouvido com episódios curtos', ['casamento-relampago-com-o-bilionario-secreto', 'do-campones-ao-marido-da-imperatriz', 'a-familia-que-me-condenou-agora-me-quer-de-volta', 'a-ceo-da-cinderela'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['frases-em-coreano-dos-doramas', 'dicionario-do-kpop', 'doramas-de-epoca'], 'termos' => ['oppa', 'unnie', 'noona', 'hyung', 'maknae'],
],
'frases-em-coreano-dos-doramas' => [
    'grupo' => 'dicionario', 'menu' => 'Frases em coreano', 'titulo' => 'Frases em coreano que você mais ouve nos doramas', 'busca' => 'Frases em coreano dos doramas: 27 palavras e o significado',
    'desc' => 'Saranghae, daebak, aigoo, fighting, jinjja: 27 palavras e frases em coreano dos doramas, com significado e quando são usadas.',
    'corpo' => <<<'T'
Depois de alguns doramas, você começa a entender sem ler a legenda. Estas são as palavras que mais aparecem, escritas do jeito que se leem no alfabeto ocidental.

## Amor

- **Saranghae**: eu te amo, para alguém próximo.
- **Saranghaeyo**: a mesma frase, mais educada.
- **Joahae**: gosto de você. É a declaração mais comum do primeiro beijo.
- **Bogoshipeo**: estou com saudade, quero te ver.
- **Jagiya**: amor, querido, querida.

## Dia a dia

- **Annyeong**: oi e tchau, entre amigos.
- **Annyeonghaseyo**: olá, na forma educada.
- **Gomawo** e **kamsahamnida**: obrigado, do informal ao formal.
- **Mianhae** e **joesonghamnida**: desculpa, do informal ao formal.
- **Ne** e **aniyo**: sim e não.
- **Gwaenchana**: está tudo bem. Também serve como pergunta.
- **Bap meogeosseo?**: já comeu? É um jeito de mostrar carinho.

## Reações

- **Jinjja?**: sério? de verdade?
- **Daebak**: incrível, que demais.
- **Omo**: minha nossa.
- **Aigoo**: ai, ai. Serve para pena, cansaço ou bronca de avó.
- **Heol**: não acredito.
- **Aish**: que droga.
- **Hwaiting** ou **fighting**: força, você consegue.

## Ordens e pedidos

- **Kajima**: não vá embora. A frase das cenas de chuva.
- **Hajima**: não faça isso, pare.
- **Kaja**: vamos.
- **Ppalli**: rápido.
- **Jamkkanman**: espera um pouco.

## Qual é a diferença entre as formas com e sem "yo"?

O **yo** no fim deixa a frase educada. Sem ele, a fala é íntima, usada com amigos, família e pessoas mais novas. Quando um personagem para de usar o yo, ou está apaixonado ou está muito bravo.

Para saber como as pessoas se chamam, veja o guia de [oppa, unnie, hyung e noona](/guias/oppa-unnie-hyung-noona).
T,
    'dora' => ['Histórias curtas para ver sem pressa', ['viciada-no-meu-medico-ceo', 'madrasta-por-contrato', 'jogue-me-duas-vezes', 'papai-eu-desisto'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['oppa-unnie-hyung-noona', 'dicionario-do-kpop', 'novelinhas-dubladas'], 'termos' => ['coreano', 'idioma', 'saranghae'],
],
'dicionario-do-kpop' => [
    'grupo' => 'dicionario', 'menu' => 'Dicionário do K-pop', 'titulo' => 'Dicionário do K-pop: bias, comeback, maknae e outras gírias', 'busca' => 'O que é bias, comeback e maknae: dicionário do K-pop',
    'desc' => 'Bias, bias wrecker, comeback, maknae, lightstick, fancam, all-kill e trainee: o significado das gírias do K-pop em um só lugar.',
    'corpo' => <<<'T'
Entrar em um fandom é aprender um idioma novo. Estas são as palavras que aparecem nas notícias, nas lives e nas brigas de comentário.

## Sobre os artistas

- **Idol**: artista de K-pop formado por uma agência.
- **Trainee**: quem ainda treina para estrear.
- **Debut**: a estreia oficial do grupo ou solista.
- **Comeback**: cada lançamento novo, mesmo que o grupo nunca tenha parado.
- **Maknae**: o integrante mais novo.
- **Líder**: quem fala pelo grupo, nem sempre o mais velho.
- **Visual**: o integrante considerado o mais bonito, segundo os padrões coreanos.
- **Center**: quem fica no meio da coreografia.
- **Sub-unit**: um subgrupo com parte dos integrantes.
- **Disband**: o fim do grupo.

## Sobre os fãs

- **Fandom**: a base de fãs, quase sempre com nome próprio. ARMY é a do BTS, BLINK a do BLACKPINK, STAY a do Stray Kids.
- **Bias**: o seu integrante favorito.
- **Bias wrecker**: aquele que ameaça roubar o lugar do seu bias.
- **Ultimate bias**, ou **utt**: o favorito entre todos os grupos.
- **Stan**: ser muito fã. "Eu estano" é a versão brasileira.
- **Multi**: quem acompanha vários grupos.
- **Sasaeng**: quem persegue o artista e invade a vida dele. Não é elogio.

## Sobre música e shows

- **Title track**: a música principal do lançamento.
- **MV**: o clipe.
- **All-kill**: primeiro lugar em todas as paradas coreanas ao mesmo tempo.
- **Lightstick**: o bastão de luz oficial de cada grupo.
- **Fanchant**: o que a plateia grita durante a música, combinado antes.
- **Fancam**: vídeo que filma um integrante só.
- **Photocard**, ou **PC**: a foto colecionável que vem no álbum.

## O que é daesang?

É o grande prêmio de uma premiação coreana, acima das categorias. Vale para música e também para séries, como nos prêmios de fim de ano das emissoras.

Agora falta a trilha: ligue a [Rádio Dorama](/radio) e veja os [grupos mais ouvidos](/guias/grupos-de-kpop-mais-ouvidos).
T,
    'dora' => ['Um episódio cabe no intervalo do comeback', ['acelerando-meu-coracao-dublado', 'jogue-me-duas-vezes', 'um-beijo-de-natal-do-meu-rival-dublado', 'morde-me-com-ternura-herdeiro-vampiro'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['grupos-de-kpop-mais-ouvidos', 'doramas-com-idols-de-kpop', 'oppa-unnie-hyung-noona'], 'termos' => ['comeback', 'debut', 'fandom', 'lightstick', 'melon music awards'],
],
'grupos-de-kpop-mais-ouvidos' => [
    'grupo' => 'dicionario', 'menu' => 'K-pop mais ouvido', 'titulo' => 'Grupos de K-pop mais ouvidos em 2026, no Brasil e no mundo', 'busca' => 'Grupos de K-pop mais ouvidos em 2026: Brasil e mundo',
    'desc' => 'O ranking dos artistas de K-pop mais ouvidos no Spotify em 2026, no Brasil e no mundo, e por onde começar em cada um.',
    'corpo' => <<<'T'
O Brasil é o quinto país que mais ouve K-pop no Spotify. Reunimos os rankings divulgados em 2026 para mostrar quem lidera aqui e lá fora.

## Os mais ouvidos no Brasil

- 1º **BTS**
- 2º **Stray Kids**
- 3º **BLACKPINK**
- 4º **TWICE**
- 5º **ENHYPEN**

Dados do Spotify publicados pela [Billboard Brasil](https://billboard.com.br/k-pop-brasilo-5o-mais-ouve-spotify/) em outubro de 2026. O dia de maior audiência do gênero no país em dois anos foi 20 de março de 2026, no lançamento do álbum ARIRANG, do BTS.

## Os mais ouvidos no mundo

- 1º **BTS**
- 2º **Stray Kids**
- 3º **Jennie**
- 4º **ENHYPEN**
- 5º **ILLIT**
- 6º **BLACKPINK**
- 7º **LE SSERAFIM**
- 8º **TWICE**
- 9º **HUNTR/X**
- 10º **Jungkook**

Retrospectiva do Spotify de 2026, segundo o [Soompi](https://www.soompi.com/article/1893742wpp/spotify-wrapped-2026-reveals-most-streamed-k-pop-artists-songs-and-albums-of-the-year). HUNTR/X é o trio fictício do filme Guerreiras do K-pop.

## A música de K-pop mais ouvida do ano

Foi **SWIM**, do BTS. Em seguida vieram **Golden**, de HUNTR/X, e **APT.**, de Rosé com Bruno Mars.

## Por onde começar em cada um

- **BTS**: Spring Day, Dynamite e SWIM mostram três fases diferentes.
- **Stray Kids**: God's Menu e S-Class, para quem gosta de batida pesada.
- **BLACKPINK**: DDU-DU DDU-DU e How You Like That.
- **TWICE**: What Is Love? e Feel Special, pop para cantar junto.
- **ENHYPEN**: Bite Me, com o clima de vampiro que combina com dorama.

Não entendeu alguma gíria? O [dicionário do K-pop](/guias/dicionario-do-kpop) explica.
T,
    'dora' => ['Clima de vampiro também em série', ['casei-com-o-rei-vampiro-depois-que-me-trairam', 'morde-me-com-ternura-herdeiro-vampiro', 'acelerando-meu-coracao-dublado', 'jogue-me-duas-vezes'], ['genero/vampiro', 'Ver séries de vampiro']],
    'mais' => ['dicionario-do-kpop', 'doramas-com-idols-de-kpop', 'frases-em-coreano-dos-doramas'], 'termos' => ['bts', 'blackpink', 'stray kids', 'twice', 'spotify'],
],
'atores-coreanos' => [
    'grupo' => 'dicionario', 'menu' => 'Atores coreanos', 'titulo' => 'Atores coreanos famosos e em quais doramas ver cada um', 'busca' => 'Atores coreanos famosos: em quais doramas ver cada um',
    'desc' => 'Doramas com Cha Eun-woo, Song Kang, Park Bo-gum, Jung Hae-in, Lee Min-ho, Ji Chang-wook e outros atores coreanos, por onde começar.',
    'corpo' => <<<'T'
Gostou de um ator e quer ver tudo dele? Estes são alguns dos nomes que os brasileiros mais procuram, cada um com três séries para começar.

## Cha Eun-woo

Cantor do ASTRO e ator. Está no serviço militar, com dispensa prevista para janeiro de 2027.

- **Beleza Verdadeira** (2020, 16 episódios)
- **Minha Identidade É Beleza Gangnam** (2018, 16 episódios)
- **The WONDERfools** (2026, 8 episódios)

## Song Kang

Voltou do serviço militar e estreou no segundo semestre de 2026 como um pianista prodígio.

- **Four Hands** (2026, 12 episódios)
- **Meu Demônio Favorito** (2023, 16 episódios)
- **Sweet Home** (2020, 10 episódios na primeira temporada)

## Park Bo-gum

- **Se a Vida Te Der Tangerinas** (2025, 16 episódios)
- **Amor ao Luar** (2016, 18 episódios)
- **Reply 1988** (2015, 20 episódios)

## Jung Hae-in

- **O Amor Mora ao Lado** (Love Next Door, 2024, 16 episódios)
- **D.P. Dog Day** (2021, duas temporadas de 6 episódios)
- **Something in the Rain** (2018, 16 episódios)

## Lee Min-ho

- **Boys Over Flowers** (2009, 25 episódios)
- **The Heirs** (2013, 20 episódios)
- **O Rei Eterno** (The King: Eternal Monarch, 2020, 16 episódios)

## Ji Chang-wook

- **Healer** (2014, 20 episódios)
- **Welcome to Samdal-ri** (2023, 16 episódios)
- **The Manipulated** (2025, 12 episódios)

## Byeon Woo-seok

- **Lovely Runner** (2024, 16 episódios)
- **Perfect Crown** (2026, 12 episódios)

## Hyun Bin e Gong Yoo

- **Pousando no Amor** (2019, 16 episódios), com Hyun Bin. Veja também os [doramas parecidos](/guias/doramas-parecidos-com-pousando-no-amor).
- **Goblin** (2016, 16 episódios), com Gong Yoo.
- **Coffee Prince** (2007, 17 episódios), com Gong Yoo.

## Por que eles somem por mais de um ano?

O serviço militar é obrigatório para os homens na Coreia do Sul e dura cerca de um ano e meio no Exército. Por isso muitos gravam séries antes e elas estreiam enquanto eles servem. Para os que também cantam, veja os [doramas com idols](/guias/doramas-com-idols-de-kpop).
T,
    'dora' => ['Novos galãs, em episódios curtos', ['viciada-no-meu-medico-ceo', 'acelerando-meu-coracao-dublado', 'madrasta-por-contrato', 'casamento-relampago-com-o-bilionario-secreto'], ['genero/romance', 'Ver romances']],
    'mais' => ['doramas-com-idols-de-kpop', 'doramas-parecidos-com-beleza-verdadeira', 'doramas-parecidos-com-pousando-no-amor'], 'termos' => ['cha eun', 'song kang', 'park bo', 'jung hae', 'lee min-ho', 'ji chang', 'byeon woo', 'serviço militar', 'gong yoo', 'galã'],
],
'doramas-japoneses' => [
    'grupo' => 'paises', 'menu' => 'Doramas japoneses', 'titulo' => 'Doramas japoneses: 6 séries para começar no J-drama', 'busca' => 'Doramas japoneses: 6 séries para começar no J-drama',
    'desc' => 'Doramas japoneses para começar: First Love, Alice in Borderland, Um Litro de Lágrimas e mais, e o que muda em relação aos coreanos.',
    'corpo' => <<<'T'
A palavra dorama nasceu no Japão: é o jeito japonês de falar *drama*. Mesmo assim, muita gente que ama série coreana nunca viu uma japonesa. Vale a tentativa, porque o ritmo é outro.

## O que muda em relação ao coreano

- **Duração**: em geral, de 9 a 12 episódios de cerca de 45 minutos na TV.
- **Tom**: mais contido no romance e mais exagerado na comédia.
- **Origem**: muitos títulos são adaptações de mangá.

## Seis para começar

- **First Love** (2022, 9 episódios): um casal separado na juventude se cruza vinte anos depois, ao som de Hikaru Utada.
- **Alice in Borderland** (2020): amigos presos em uma Tóquio vazia, onde só sai vivo quem vence jogos. Bom para quem gostou de Round 6.
- **From Me to You: Kimi ni Todoke** (2023): a garota que todos acham assustadora e o colega mais querido da sala.
- **The Makanai: Cooking for the Maiko House** (2023): amizade e comida em uma casa de aprendizes de gueixa, em Quioto.
- **Um Litro de Lágrimas** (2005, 11 episódios): o mais triste, já citado entre os [doramas para chorar](/guias/doramas-para-chorar).
- **Marry My Husband: Japan** (2025, 10 episódios): a versão japonesa de A Esposa do Meu Marido.

## Hana Yori Dango é o quê?

É a versão japonesa de 2005 da história que os coreanos refizeram como **Boys Over Flowers** e os tailandeses como **F4 Thailand**. Todas saíram do mesmo mangá.

## Dorama japonês tem dublagem?

Alguns têm, principalmente os produzidos para streaming. Os de TV costumam chegar só com legenda. Confira as opções de áudio na página do título antes de começar.
T,
    'dora' => ['Quer algo ainda mais curto?', ['o-portal-magico-do-amor', 'casei-pobre-amei-um-bilionario-dublado', 'a-loba-de-gelo-2', 'saia-da-minha-propriedade'], ['catalogo', 'Ver o catálogo']],
    'mais' => ['doramas-tailandeses', 'doramas-curtos', 'doramas-escolares'], 'termos' => ['japonês', 'japonesa', 'j-drama', 'japão'],
],
'doramas-tailandeses' => [
    'grupo' => 'paises', 'menu' => 'Doramas tailandeses', 'titulo' => 'Doramas tailandeses: 6 séries e o que é lakorn', 'busca' => 'Doramas tailandeses: 6 séries para ver e o que é lakorn',
    'desc' => 'Doramas tailandeses para começar: F4 Thailand, Garota de Fora, 2gether e mais. Entenda o que é lakorn e por que o país lidera o BL.',
    'corpo' => <<<'T'
A Tailândia produz de novela melodramática a suspense escolar, e virou referência em romance entre homens. Se a Coreia já está bem explorada na sua lista, este é o próximo país.

## O que é lakorn?

É a novela da TV tailandesa: capítulos longos, família rica, rival elegante e reviravolta. Para quem cresceu com novela brasileira, a sensação é familiar.

## Seis para começar

- **F4 Thailand: Boys Over Flowers** (2021, 16 episódios): a bolsista contra os quatro donos do colégio, em versão mais atual e com mais crítica social.
- **Garota de Fora** (Girl from Nowhere, 2018): Nanno muda de escola a cada história e expõe o pior de alunos e professores.
- **2gether** (2020, 13 episódios): o namoro de mentira que levou o BL tailandês para o mundo.
- **My School President** (2022, 12 episódios): o presidente do grêmio e o vocalista do clube de música. Leve e musical.
- **I Told Sunset About You** (2020, 5 episódios): dois ex-amigos se reencontram no cursinho. É o mais delicado da lista.
- **Theory of Love** (2019, 12 episódios): o estudante de cinema apaixonado pelo melhor amigo.

## Por que a Tailândia tem tanto BL?

As produtoras perceberam cedo que esse público é fiel e internacional. Muitas séries saem com legenda no canal oficial do YouTube, e os casais seguem juntos em shows e encontros com fãs.

## O que assistir depois?

Se gostou de F4, vá para os [doramas escolares](/guias/doramas-escolares). Se gostou de ver um país diferente, experimente os [japoneses](/guias/doramas-japoneses).
T,
    'dora' => ['Romance entre eles em episódios curtos', ['jogue-me-duas-vezes', 'acelerando-meu-coracao-dublado', 'morde-me-com-ternura-herdeiro-vampiro', 'um-beijo-de-natal-do-meu-rival-dublado'], ['genero/bl', 'Ver séries BL']],
    'mais' => ['doramas-japoneses', 'doramas-escolares', 'doramas-comedia-romantica'], 'termos' => ['tailandês', 'tailandesa', 'tailândia', 'lakorn', 'boys love'],
],
];
