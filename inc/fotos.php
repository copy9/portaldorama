<?php
/** Fotos das matérias iniciais, em img/fotos/ (nome.jpg e nome-p.jpg). A foto enviada pelo painel tem prioridade. */
$commons = fn(string $autor, string $licenca, string $arquivo) => "[$autor, $licenca, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:" . rawurlencode($arquivo) . ')';
return [
    'tantara-chega-ao-fim-no-natal-com-os-sete-ultimos-episodios' => ['tantara-elenco', '50% 25%',
        'Elenco de Tantara na apresentação da série em Seul, em 3 de dezembro de 2026.', $commons('República da Coreia', 'CC BY-SA 4.0', 'Netflix_Series_Tantara_cast.jpg')],
    'mission-cross-2-leva-o-casal-de-agentes-para-uma-vila-de-pescadores' => ['hwang-jung-min', '50% 70%',
        'Hwang Jung Min em Seul, em 2026.', $commons('República da Coreia', 'CC BY-SA 4.0', 'Hwang_Jung-min.jpg')],
    'tantara-parte-1-o-que-aconteceu-nos-episodios-1-a-8' => ['song-hye-kyo', '60% 20%',
        'Song Hye Kyo na apresentação de Tantara em Seul, em 3 de dezembro de 2026.', $commons('República da Coreia', 'CC BY-SA 4.0', 'Netflix_Series_Tantara_12_(55687355224).jpg')],
    'gift-episodio-6-deokcheon-vence-mas-o-craque-vira-disputa' => ['kim-woo-bin', '50% 12%',
        'Kim Woo Bin em 2026.', $commons('K-POPIT', 'CC BY 4.0', 'Kim_Woo-bin_in_2026.png')],
    'sbs-drama-awards-quatro-nomes-disputam-o-grande-premio' => ['lim-ji-yeon', '50% 18%',
        'Lim Ji Yeon na apresentação de My Royal Nemesis, em maio de 2026.', $commons('TV10', 'CC BY 3.0', 'Lim_Jiyeon_My_Royal_Nemesis_press_conference_May_2026.jpg')],
    'vampira-espioes-e-feira-de-rua-as-estreias-de-janeiro' => ['suzy', '50% 18%',
        'Suzy em evento de março de 2026.', $commons('TV10', 'CC BY 4.0', 'Suzy_at_the_Longines_2026_new_product_presentation,_25_March_2026_04.png')],
    'audiencia-love-on-the-menu-lidera-e-gift-bate-recorde' => ['kim-woo-bin-2024', '50% 14%',
        'Kim Woo Bin, de Gift, em março de 2024.', $commons('K-POPIT', 'CC BY 3.0', 'Kim_Woo-bin_in_March_2024.jpg')],
    'my-ghostly-running-mate-teaser-mostra-kim-yoon-seok-como-fantasma' => ['kim-seon-ho', '50% 15%',
        'Kim Seon Ho, um dos protagonistas, em 2026.', $commons('TV10', 'CC BY 4.0', 'Kim_Seon-ho_CTLBT_Presscon_03.jpg')],
    'the-second-signal-episodio-1-lee-jae-han-volta-e-ninguem-o-reconhece' => ['lee-je-hoon', '50% 15%',
        'Lee Je Hoon, de The Second Signal, em 2023.', $commons('K-POPIT', 'CC BY 3.0', 'Lee_Je-Hoon_이제훈_at_CHANEL_photo_call_05.jpg')],
    'ena-mostra-oito-series-para-2027-de-espia-a-estrela-de-cinema-no-futuro' => ['jung-kyung-ho', '50% 15%',
        'Jung Kyung Ho em 2021.', $commons('셀러게이트', 'CC BY 3.0', 'Jung_Kyung-ho,_in_2021.png')],
    'bts-leva-seis-trofeus-no-melon-music-awards-2026' => ['bts', '50% 40%',
        'BTS no show da final da Copa do Mundo, em julho de 2026.', $commons('Casa Branca', 'domínio público', 'P20260719DT-1104_BTS_perform_at_the_FIFA_World_Cup_Final.jpg')],
    'minji-do-newjeans-prepara-a-estreia-como-atriz' => ['minji', '50% 15%',
        'Minji em campanha de 2024.', $commons('OLensglobal', 'CC BY 3.0', 'Minji_Olens_2024_FW_2.jpg')],
];
