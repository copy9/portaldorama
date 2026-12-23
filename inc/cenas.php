<?php
/** Capas ilustradas do portal. Cada cena é um SVG 800x500 desenhado em código. */
const CENAS = [
    'palco' => 'Palco com microfone', 'radio' => 'Rádio comunicador', 'beisebol' => 'Campo de beisebol',
    'retrato' => 'Retrato misterioso', 'vila' => 'Vila de pescadores', 'fantasma' => 'Fantasma no palanque',
    'trofeu' => 'Troféu', 'carro' => 'Lava-rápido', 'seul' => 'Seul ao anoitecer', 'tv' => 'Televisão', 'show' => 'Show de K-pop',
];

function cena(string $nome): string
{
    static $n = 0;
    $k = 'c' . (++$n);
    $grad = fn($i, $a, $b) => "<linearGradient id='$k$i' x1='0' y1='0' x2='0' y2='1'><stop stop-color='$a'/><stop offset='1' stop-color='$b'/></linearGradient>";
    $ceu = fn($a, $b) => "<defs>{$grad('s', $a, $b)}</defs><rect width='800' height='500' fill='url(#{$k}s)'/>";
    $torre = "<path d='M590 190h12l4 90h-20z' fill='#3a1f3d'/><path d='M572 168h48l-8 24h-32z' fill='#3a1f3d'/><path d='M594 90h4v80h-4z' fill='#3a1f3d'/><path d='M572 168h48l-2 6h-44z' fill='#ffd98a'/>";

    switch ($nome) {
    case 'palco':
        $s = $ceu('#7d1535', '#c93250');
        $s .= "<path d='M400-20 180 500h440z' fill='#ffd98a' opacity='.22'/><path d='M400-20 270 500h260z' fill='#ffe9b8' opacity='.3'/>";
        foreach ([0, 1, 2, 3] as $i) {
            $x = $i * 46; $c = $i % 2 ? '#8f1a3b' : '#6a0f2d';
            $s .= "<path d='M$x 0h46q10 220-14 430h-46q18-220 14-430z' fill='$c'/><path d='M" . (800 - $x) . " 0h-46q-10 220 14 430h46q-18-220-14-430z' fill='$c'/>";
        }
        $s .= "<path d='M0 0h800v44q-50 46-100 0-50 46-100 0-50 46-100 0-50 46-100 0-50 46-100 0-50 46-100 0-50 46-100 0-50 46-100 0z' fill='#55092a'/>";
        $s .= "<path d='M0 420h800v80H0z' fill='#3b0b22'/><ellipse cx='400' cy='446' rx='190' ry='22' fill='#ffd98a' opacity='.55'/>";
        $s .= "<path d='M396 250h9v190h-9z' fill='#2a0d1c'/><ellipse cx='400' cy='442' rx='58' ry='10' fill='#2a0d1c'/>";
        $s .= "<rect x='352' y='112' width='97' height='150' rx='46' fill='#d9dde0'/><path d='M401 112a46 46 0 0 1 48 46v58a46 46 0 0 1-48 46z' fill='#a9b0b6'/>";
        foreach ([140, 156, 172, 202, 218, 234] as $y) $s .= "<path d='M362 {$y}h77' stroke='#5b6067' stroke-width='6' stroke-linecap='round'/>";
        $s .= "<path d='M352 180h97v13h-97z' fill='#f4b93f'/><path d='M340 186v36a60 52 0 0 0 121 0v-36' fill='none' stroke='#2a0d1c' stroke-width='8'/>";
        break;
    case 'radio':
        $s = $ceu('#f4774f', '#ffd08a');
        $s .= "<circle cx='600' cy='190' r='92' fill='#fff0c9'/>";
        $s .= "<path d='M0 360 120 300l90 40 140-90 130 80 120-60 200 90v180H0z' fill='#d9543f'/><path d='M0 430l160-60 180 50 200-70 260 80v70H0z' fill='#8f2f3d'/>";
        foreach ([70, 115, 160] as $r) $s .= "<path d='M" . (322 + $r * .7) . ' ' . (70 - $r * .35) . "a$r $r 0 0 1 0 $r' fill='none' stroke='#fff6e0' stroke-width='9' stroke-linecap='round'/>";
        $s .= "<g transform='rotate(-7 290 320)'><rect x='312' y='20' width='17' height='150' rx='8' fill='#241a22'/><rect x='212' y='150' width='150' height='380' rx='20' fill='#33404a'/><path d='M300 150h42a20 20 0 0 1 20 20v340h-62z' fill='#222c35'/><rect x='234' y='178' width='106' height='56' rx='6' fill='#ffd98a'/><path d='M246 216h12v-10h12v-8h12v-8h12v26z' fill='#8f2f3d'/>";
        foreach ([262, 280, 298, 316, 334] as $y) $s .= "<path d='M242 {$y}h90' stroke='#131a20' stroke-width='8' stroke-linecap='round'/>";
        $s .= "<circle cx='262' cy='392' r='20' fill='#d42a50'/><circle cx='314' cy='392' r='20' fill='#5b6a75'/><rect x='198' y='250' width='16' height='70' rx='7' fill='#d42a50'/><rect x='232' y='130' width='30' height='24' rx='5' fill='#131a20'/></g>";
        break;
    case 'beisebol':
        $s = $ceu('#12586b', '#4fa3a0');
        foreach ([90, 640] as $x) {
            $s .= "<path d='M" . ($x + 32) . " 120h10v190h-10z' fill='#0b3a48'/><rect x='$x' y='70' width='76' height='54' rx='5' fill='#0b3a48'/>";
            foreach ([0, 1, 2] as $i) foreach ([0, 1] as $j) $s .= "<circle cx='" . ($x + 16 + $i * 22) . "' cy='" . (86 + $j * 22) . "' r='8' fill='#fff3c4'/>";
        }
        $s .= "<path d='M0 300q400-70 800 0v40H0z' fill='#0e4757'/><path d='M0 325q400-60 800 0v175H0z' fill='#3f8f4f'/><path d='M400 330 760 500H40z' fill='#c98249'/><path d='M400 366 610 500H190z' fill='#58a85f'/>";
        $s .= "<g transform='rotate(38 560 300)'><path d='M546 60q14-16 28 0l6 200-12 190h-16l-12-190z' fill='#e0a45c'/><path d='M562 52q8 0 12 8l6 200-12 190h-6z' fill='#b97a38'/><rect x='549' y='446' width='22' height='14' rx='6' fill='#8a5525'/></g>";
        $s .= "<circle cx='300' cy='230' r='104' fill='#fffaf0'/><path d='M368 151a104 104 0 1 1-160 128 130 130 0 0 0 160-128z' fill='#e5dccb'/>";
        $s .= "<path d='M232 152q56 78 0 156M368 152q-56 78 0 156' fill='none' stroke='#d42a50' stroke-width='5'/><path d='M232 152q56 78 0 156M368 152q-56 78 0 156' fill='none' stroke='#d42a50' stroke-width='20' stroke-dasharray='4 14'/>";
        break;
    case 'retrato':
        $s = $ceu('#2f4a45', '#56756a');
        $s .= "<rect x='60' y='50' width='190' height='270' fill='#1d302d'/><rect x='72' y='62' width='166' height='246' fill='#c4d7c0'/><circle cx='170' cy='130' r='38' fill='#fffbe6'/><path d='M72 270q60-60 166-20v58H72z' fill='#6f8f7f'/><path d='M151 62h8v246h-8zM72 180h166v8H72z' fill='#1d302d'/>";
        $s .= "<path d='M0 420h800v80H0z' fill='#3a2320'/><path d='M455 60 370 480h16l90-420zM565 60l90 420h-16L545 60z' fill='#8a5a34'/><rect x='385' y='52' width='250' height='320' fill='#a9743f'/><rect x='400' y='67' width='220' height='290' fill='#8e1f38'/>";
        $s .= "<path d='M400 357q10-86 78-98h64q68 12 78 98z' fill='#f3e4d0'/><path d='M478 259l32 60 32-60z' fill='#c93250'/><path d='M494 215h33v48q-16 16-33 0z' fill='#e2b495'/><ellipse cx='510' cy='180' rx='44' ry='54' fill='#f6d3b8'/><path d='M510 126a44 54 0 0 1 0 108q24-54 0-108z' fill='#e2b495' opacity='.7'/><path d='M462 190q-12-84 48-88 60 4 48 88-8-46-40-56-40 10-56 56z' fill='#1b1218'/><circle cx='510' cy='98' r='22' fill='#1b1218'/><path d='M482 98h58' stroke='#f4b93f' stroke-width='6' stroke-linecap='round'/>";
        $s .= "<path d='M487 178q8 6 16 0M519 178q8 6 16 0' stroke='#1b1218' stroke-width='4' fill='none' stroke-linecap='round'/><path d='M500 209q10 9 21 0-10-6-21 0z' fill='#b3132f'/><path d='M517 212q4 10 1 17' stroke='#b3132f' stroke-width='4' fill='none' stroke-linecap='round'/><rect x='375' y='368' width='270' height='14' fill='#6b4326'/>";
        break;
    case 'vila':
        $s = $ceu('#ffb27a', '#ffe1b0');
        $s .= "<circle cx='250' cy='170' r='60' fill='#fff6dc'/><path d='M0 260q160-90 330-20 200-90 470 10v60H0z' fill='#d9785e'/>";
        foreach ([[470, 210, '#8e1f38'], [560, 190, '#0b6b63'], [655, 215, '#7a3b52']] as [$x, $y, $c])
            $s .= "<path d='M$x {$y}h80v90h-80z' fill='#fff1dc'/><path d='M" . ($x - 14) . " {$y}q54-10 54-44 0 34 54 44z' fill='$c'/><path d='M" . ($x + 30) . ' ' . ($y + 40) . "h22v50h-22z' fill='$c'/>";
        $s .= "<path d='M0 300h800v200H0z' fill='#1c7f86'/><path d='M0 390q100-26 200 0t200 0 200 0 200 0v110H0z' fill='#12616c'/><path d='M190 312h120M230 332h50M206 352h90' stroke='#fff6dc' stroke-width='6' stroke-linecap='round'/>";
        $s .= "<path d='M470 350h250q-14 56-60 56H530q-46 0-60-56z' fill='#d42a50'/><path d='M474 364h242l-6 14H480z' fill='#fff1dc'/><path d='M570 296h72v54h-72z' fill='#fff1dc'/><path d='M584 308h20v20h-20zM612 308h20v20h-20z' fill='#12616c'/><path d='M560 288h92v10h-92z' fill='#7a1530'/>";
        $s .= "<path d='M168 260h64l-8 30q74 40 66 118-6 66-54 92h-72q-48-26-54-92-8-78 66-118z' fill='#8fc7a8'/><path d='M204 260h28l-8 30q74 40 66 118-6 66-54 92h-26q50-100-6-240z' fill='#67a688'/><path d='M130 410q20-40 40 0t40 0 40 0' fill='none' stroke='#eefaf0' stroke-width='6'/><circle cx='200' cy='350' r='20' fill='none' stroke='#eefaf0' stroke-width='6'/><ellipse cx='200' cy='260' rx='34' ry='8' fill='#437a62'/>";
        break;
    case 'fantasma':
        $s = $ceu('#f2a0a0', '#ffe0cf');
        foreach ([40, 180, 320, 460, 600, 740] as $i => $x) $s .= "<path d='M$x 0v" . (110 + $i % 2 * 30) . "' stroke='#c76a72' stroke-width='3'/><path d='M" . ($x - 34) . " 0h68l-34 " . (70 + $i % 2 * 24) . "z' fill='" . ($i % 2 ? '#0b6b63' : '#d42a50') . "'/>";
        $s .= "<path d='M0 400q200-50 400 0t400 0v100H0z' fill='#4d8c62'/><path d='M0 440q200-40 400 0t400 0v60H0z' fill='#33704a'/>";
        $s .= "<path d='M450 290h220l-22 180H472z' fill='#8a4a34'/><path d='M560 290h110l-22 180h-88z' fill='#6b3526'/><path d='M436 270h248v26H436z' fill='#a9604a'/><circle cx='560' cy='376' r='34' fill='#ffd98a'/><path d='M560 352l7 16 17 2-13 12 4 17-15-9-15 9 4-17-13-12 17-2z' fill='#d42a50'/><path d='M500 270q-10-50 24-70M620 270q10-50-24-70' stroke='#2a1a22' stroke-width='6' fill='none'/><circle cx='526' cy='196' r='11' fill='#2a1a22'/><circle cx='594' cy='196' r='11' fill='#2a1a22'/>";
        $s .= "<path d='M170 430V230a92 92 0 0 1 184 0v200q-22 26-46 0-22 26-46 0-22 26-46 0-22 26-46 0z' fill='#fffaf4'/><path d='M300 146a92 92 0 0 1 54 84v200q-22 26-46 0 20-170-8-284z' fill='#f0d6d2'/><circle cx='236' cy='226' r='11' fill='#2a1a22'/><circle cx='290' cy='226' r='11' fill='#2a1a22'/><path d='M250 254q13 14 26 0' stroke='#2a1a22' stroke-width='6' fill='none' stroke-linecap='round'/><path d='M250 296l12-12 12 12-6 12 8 62-14 18-14-18 8-62z' fill='#d42a50'/>";
        break;
    case 'trofeu':
        $s = $ceu('#0b5a55', '#1f8a7c');
        $s .= "<path d='M0 0 330 500h140L90 0zM800 0 470 500H330L710 0z' fill='#fff3c4' opacity='.16'/>";
        $cor = ['#ffd98a', '#f2849a', '#fffaf0'];
        for ($i = 0; $i < 34; $i++) { $x = ($i * 137) % 800; $y = ($i * 89) % 360; $r = $i * 40; $s .= "<rect x='$x' y='$y' width='14' height='7' fill='{$cor[$i % 3]}' transform='rotate($r $x $y)'/>"; }
        $s .= "<path d='M0 430h800v70H0z' fill='#073f3c'/><path d='M280 390h240v60H280z' fill='#7a1530'/><path d='M400 390h120v60H400z' fill='#5b0d24'/><rect x='320' y='408' width='160' height='24' rx='4' fill='#ffd98a'/>";
        $s .= "<path d='M300 120H220q-6 110 100 128M500 120h80q6 110-100 128' fill='none' stroke='#e0a030' stroke-width='18'/><path d='M284 90h232q4 190-90 222v40h40v38H334v-38h40v-40q-94-32-90-222z' fill='#f8c75a'/><path d='M420 90h96q4 190-90 222v40h40v38h-66v-80q60-70 20-220z' fill='#d99a2b'/><ellipse cx='400' cy='90' rx='116' ry='16' fill='#a96f16'/><path d='M400 142l17 36 39 5-29 27 8 39-35-19-35 19 8-39-29-27 39-5z' fill='#fff6dc'/>";
        break;
    case 'carro':
        $s = $ceu('#ffcf6b', '#ffe7ae');
        $s .= "<path d='M60 90h680v300H60z' fill='#e85d4a'/><path d='M40 60h720v50H40z' fill='#8e1f38'/><path d='M120 130h560v260H120z' fill='#5b1a30'/>";
        foreach ([150, 230, 520, 600] as $i => $x) { $c = $i % 2 ? '#1c8f91' : '#ffd98a'; $s .= "<path d='M$x 130h50v210q-6 18-12 0-7 18-13 0-7 18-13 0-6 18-12 0z' fill='$c'/>"; }
        $s .= "<path d='M0 390h800v110H0z' fill='#a86a52'/><ellipse cx='400' cy='436' rx='260' ry='20' fill='#7c4838'/>";
        $s .= "<path d='M170 400q-14-86 60-96l54-8 52-66q10-12 28-12h112q18 0 30 14l54 64 54 12q34 10 30 92z' fill='#0f7f84'/><path d='M166 360h478q2 20 0 40H170q-6-20-4-40z' fill='#0a5c63'/><path d='M318 292l38-46q6-8 16-8h38v54zM426 238h44q10 0 16 8l40 46H426z' fill='#d8f1ec'/>";
        foreach ([260, 546] as $x) $s .= "<circle cx='$x' cy='402' r='42' fill='#22161d'/><circle cx='$x' cy='402' r='19' fill='#e8e2d8'/>";
        $s .= "<circle cx='630' cy='340' r='13' fill='#fff3c4'/>";
        foreach ([[250, 300, 26], [290, 288, 18], [215, 318, 20], [470, 222, 24], [508, 240, 17], [430, 212, 16], [600, 306, 20], [120, 190, 14], [690, 230, 18], [700, 150, 11]] as [$x, $y, $r]) $s .= "<circle cx='$x' cy='$y' r='$r' fill='#fffdf5'/><circle cx='" . ($x - $r / 3) . "' cy='" . ($y - $r / 3) . "' r='" . ($r / 4) . "' fill='#bfe5e2'/>";
        break;
    case 'tv':
        $s = $ceu('#ffc9c4', '#ffe6d6');
        $s .= "<circle cx='640' cy='140' r='70' fill='#fff8ec'/><path d='M0 410h800v90H0z' fill='#a83a4e'/><path d='M110 380h580v36H110z' fill='#6b1f35'/><path d='M150 416h20v84h-20zM630 416h20v84h-20z' fill='#4c1226'/>";
        $s .= "<path d='M400 110 320 20M400 110l90-84' stroke='#2a1a22' stroke-width='8' stroke-linecap='round'/><rect x='210' y='100' width='380' height='270' rx='30' fill='#d98a3d'/><path d='M500 100h60a30 30 0 0 1 30 30v210a30 30 0 0 1-30 30h-60z' fill='#b36c26'/><rect x='234' y='126' width='256' height='218' rx='24' fill='#0b4d50'/>";
        foreach ([[258, 90, '#ffd98a'], [312, 130, '#f2849a'], [366, 66, '#fffaf0'], [420, 164, '#ffd98a']] as [$x, $h, $c]) $s .= "<rect x='$x' y='" . (326 - $h) . "' width='42' height='$h' rx='5' fill='$c'/>";
        $s .= "<circle cx='544' cy='166' r='24' fill='#4c2a12'/><path d='M544 166v-18' stroke='#ffd98a' stroke-width='6' stroke-linecap='round'/><circle cx='544' cy='228' r='17' fill='#4c2a12'/><path d='M524 270h40M524 288h40M524 306h40' stroke='#4c2a12' stroke-width='7' stroke-linecap='round'/>";
        $s .= "<path d='M632 380q-4-60 26-110M640 380q0-50-34-86M646 380q10-50 48-70' stroke='#2c7a5a' stroke-width='9' fill='none' stroke-linecap='round'/><path d='M616 340h56l-8 44h-40z' fill='#fff1dc'/>";
        break;
    case 'show':
        $s = $ceu('#c2224a', '#ff8d7a');
        $s .= "<path d='M400 180 0 0h170zM400 180 800 0H630zM400 180 300 0h200z' fill='#fff3c4' opacity='.3'/><path d='M130 90h540v210H130z' fill='#6a0f2d'/><path d='M150 108h500v176H150z' fill='#ffd98a'/>";
        foreach ([250, 325, 400, 475, 550] as $i => $x) { $y = $i % 2 ? 190 : 176; $c = ['#8e1f38', '#0b6b63', '#2a1a22', '#0b6b63', '#8e1f38'][$i]; $a = $i % 2 ? "M$x " . ($y + 30) . "l32-52" : "M$x " . ($y + 30) . "l-34-46"; $s .= "<circle cx='$x' cy='$y' r='17' fill='$c'/><path d='M" . ($x - 22) . ' ' . ($y + 22) . "h44l-6 50 10 60h-20l-6-44-6 44h-20l10-60z' fill='$c'/><path d='$a' stroke='$c' stroke-width='12' stroke-linecap='round'/>"; }
        $s .= "<path d='M90 300h620l40 40H50z' fill='#8f1a3b'/><path d='M0 340h800v160H0z' fill='#4a0c22'/>";
        for ($i = 0; $i < 13; $i++) { $x = 20 + $i * 63; $y = 400 + ($i * 37) % 50; $c = ['#fff3c4', '#9ff0dc', '#ffb9c6'][$i % 3]; $s .= "<path d='M$x " . ($y + 20) . "v90' stroke='#2a0614' stroke-width='22' stroke-linecap='round'/><path d='M$x {$y}v36' stroke='#fffaf4' stroke-width='8'/><circle cx='$x' cy='" . ($y - 18) . "' r='34' fill='$c' opacity='.25'/><circle cx='$x' cy='" . ($y - 18) . "' r='20' fill='$c'/>"; }
        break;
    default:
        $s = $ceu('#e8607a', '#ffc793');
        $s .= "<circle cx='250' cy='150' r='66' fill='#fff3d6'/><path d='M0 300q220-110 420-40 170-90 380 30v80H0z' fill='#a8446a'/>$torre";
        for ($i = 0; $i < 16; $i++) { $h = 50 + ($i * 53) % 110; $x = $i * 52 - 10; $s .= "<path d='M$x " . (370 - $h) . "h46v{$h}h-46z' fill='" . ($i % 2 ? '#5a2850' : '#6f3159') . "'/>"; for ($j = 0; $j < 3; $j++) if (($i + $j) % 3) $s .= "<rect x='" . ($x + 9 + $j % 2 * 16) . "' y='" . (384 - $h + $j * 22) . "' width='9' height='11' fill='#ffd98a'/>"; }
        $s .= "<path d='M0 370h800v130H0z' fill='#b84a6c'/><path d='M190 390h120M210 412h80M176 436h150' stroke='#fff3d6' stroke-width='7' stroke-linecap='round'/><path d='M0 352h800v14H0z' fill='#3a1f3d'/><path d='M80 360q90-70 180 0M260 360q90-70 180 0M440 360q90-70 180 0M620 360q90-70 180 0' fill='none' stroke='#3a1f3d' stroke-width='8'/><path d='M70 360h20v60H70zM250 360h20v60h-20zM430 360h20v60h-20zM610 360h20v60h-20z' fill='#3a1f3d'/>";
    }
    return "<svg class='cena' viewBox='0 0 800 500' preserveAspectRatio='xMidYMid slice' aria-hidden='true'>$s</svg>";
}
