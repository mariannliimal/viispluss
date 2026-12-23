<?php
// Päringuvorm: saadab kirja koos failidega. Vajab PHP-ga veebimajutust.
// Vajadusel muuda ainult neid kahte rida.
const SAAJA = 'info@viisplusspaigaldus.ee';
const SAATJA = 'info@viisplusspaigaldus.ee'; // peab olema sama domeeni aadress

const PIIR = 15 * 1024 * 1024; // failid kokku
const LUBATUD = ['jpg','jpeg','png','webp','gif','heic','heif','avif','tif','tiff','bmp','pdf','ai','eps','svg'];

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function vasta(int $kood, string $tekst): void {
    http_response_code($kood);
    echo json_encode(['ok' => $kood === 200, 'teade' => $tekst], JSON_UNESCAPED_UNICODE);
    exit;
}
function vali(string $nimi, int $pikkus = 300): string {
    $v = $_POST[$nimi] ?? '';
    return is_string($v) ? mb_substr(trim(str_replace("\0", '', $v)), 0, $pikkus, 'UTF-8') : '';
}
function rida(string $v): string { return trim(preg_replace('/[\r\n\t]+/', ' ', $v)); }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') vasta(405, 'Ainult vormi saatmiseks.');
if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) vasta(413, 'Failid on liiga suured.');
if (vali('veebiaadress') !== '') vasta(200, 'Aitäh!'); // peidetud väli, mille täidab ainult robot

$sildid = ['pind' => 'Pind', 'laius' => 'Laius (m)', 'korgus' => 'Kõrgus (m)', 'nimi' => 'Nimi', 'epost' => 'E-post', 'telefon' => 'Telefon', 'kontakt' => 'Kontakt'];
$read = [];
foreach ($sildid as $nimi => $silt) if (($v = rida(vali($nimi))) !== '') $read[] = "$silt: $v";
$sonum = vali('kirjeldus', 5000) ?: vali('sonum', 5000);

$epost = '';
foreach (['epost', 'kontakt'] as $n) if (filter_var(rida(vali($n)), FILTER_VALIDATE_EMAIL)) { $epost = rida(vali($n)); break; }
if ($epost === '' && vali('kontakt') === '' && vali('telefon') === '') vasta(422, 'Lisage e-post või telefon.');

$manused = [];
$maht = 0;
$f = $_FILES['failid'] ?? null;
if ($f && is_array($f['name'])) {
    foreach ($f['name'] as $i => $nimi) {
        if ($f['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        if ($f['error'][$i] !== UPLOAD_ERR_OK) vasta(413, 'Faili ei saanud vastu võtta.');
        $nimi = preg_replace('/[^\p{L}\p{N}._ -]/u', '_', basename((string)$nimi)) ?: 'fail';
        if (!in_array(strtolower(pathinfo($nimi, PATHINFO_EXTENSION)), LUBATUD, true)) vasta(415, 'Seda failitüüpi ei saa lisada.');
        $maht += $f['size'][$i];
        if ($maht > PIIR || count($manused) >= 20) vasta(413, 'Failid on liiga suured.');
        $manused[] = [$nimi, file_get_contents($f['tmp_name'][$i])];
    }
}

$tekst = "Uus päring kodulehelt\n\n" . implode("\n", $read) . ($sonum !== '' ? "\n\nSõnum:\n" . str_replace("\r", '', $sonum) : '') . "\n";
$piir = 'p' . bin2hex(random_bytes(16));
$keha = "--$piir\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($tekst));
foreach ($manused as [$nimi, $sisu]) {
    $kodeeritud = rawurlencode($nimi);
    $keha .= "--$piir\r\nContent-Type: application/octet-stream\r\nContent-Disposition: attachment; filename*=UTF-8''$kodeeritud\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($sisu));
}
$keha .= "--$piir--\r\n";

$pais = ['From' => SAATJA, 'MIME-Version' => '1.0', 'Content-Type' => "multipart/mixed; boundary=\"$piir\""];
if ($epost !== '') $pais['Reply-To'] = $epost;
$pind = rida(vali('pind', 60));
$teema = '=?UTF-8?B?' . base64_encode('Päring kodulehelt' . ($pind !== '' ? ': ' . $pind : '')) . '?=';

if (!mail(SAAJA, $teema, $keha, $pais, '-f' . SAATJA)) vasta(500, 'Kirja ei saanud saata.');
vasta(200, 'Aitäh! Päring on saadetud.');
