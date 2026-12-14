<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Vienna');
error_reporting(E_ALL);
ini_set('display_errors', '0');

require __DIR__ . '/lib/phpmailer/Exception.php';
require __DIR__ . '/lib/phpmailer/PHPMailer.php';
require __DIR__ . '/lib/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

header('Content-Type: application/json; charset=utf-8');

function antwortOk(?string $hinweis = null): never {
    echo json_encode(['ok' => true, 'hinweis' => $hinweis]); exit;
}
function antwortFehler(string $code): never {
    echo json_encode(['ok' => false, 'fehler' => $code]); exit;
}
function feld(string $name): string { return trim((string) ($_POST[$name] ?? '')); }
function kopfzeileSaeubern(string $wert): string {
    return trim(str_replace(["\r", "\n", '%0a', '%0d', '%0A', '%0D'], '', $wert));
}
function datenVerzeichnis(): string {
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? __DIR__;
    $ausserhalb = rtrim(dirname($docRoot), '/\\') . '/formular-daten';
    if ((is_dir($ausserhalb) || @mkdir($ausserhalb, 0700, true)) && is_writable($ausserhalb)) {
        return $ausserhalb;
    }
    return __DIR__;
}
function rateLimitErreicht(string $pfad, string $schluessel, int $maxProStunde): bool {
    $jetzt = time();
    $handle = @fopen($pfad, 'c+');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        if ($handle) fclose($handle);
        return false;
    }
    $inhalt = stream_get_contents($handle) ?: '';
    $eintraege = [];
    foreach (preg_split('/\r?\n/', $inhalt) as $zeile) {
        $zeile = trim($zeile);
        if ($zeile === '' || !str_contains($zeile, ':')) continue;
        [$k, $t] = explode(':', $zeile, 2);
        $t = (int) $t;
        if ($jetzt - $t < 3600) $eintraege[] = [$k, $t];
    }
    $vorhandene = 0;
    foreach ($eintraege as $e) if ($e[0] === $schluessel) $vorhandene++;
    $eintraege[] = [$schluessel, $jetzt];
    ftruncate($handle, 0); rewind($handle);
    foreach ($eintraege as $e) fwrite($handle, $e[0] . ':' . $e[1] . "\n");
    fflush($handle); flock($handle, LOCK_UN); fclose($handle);
    return ($vorhandene + 1) > $maxProStunde;
}
// 14.12.2026: Jede Mail an eine interne Adresse geht zusätzlich verdeckt an den Inhaber der Firma,
// damit er jede Anfrage und Bewerbung mitlesen kann. Die Kopie hängt am Empfänger, nicht am
// Aufrufort: So bekommt sie jedes interne Formular, die Bestätigung an Interessenten aber nie.
const BLINDKOPIE_INTERN = 'a.flechl@unternehmercircle.at';

function istInternerEmpfaenger(array $config, string $an): bool {
    $intern = array_map('strtolower', array_values($config['empfaenger'] ?? []));
    return in_array(strtolower(trim($an)), $intern, true);
}
function blindkopien(array $config): array {
    $wert = array_key_exists('bcc', $config) ? $config['bcc'] : BLINDKOPIE_INTERN;
    $liste = is_array($wert) ? $wert : [$wert];
    return array_values(array_filter(array_map('trim', $liste), static fn($a) => $a !== ''));
}
function mailVersenden(array $config, string $an, string $betreff, string $text,
                       string $replyToAdresse = '', string $replyToName = ''): bool {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = $config['secure'];
        $mail->Port = $config['port'];
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->setFrom($config['from'], $config['fromName']);
        $mail->addAddress($an);
        if (istInternerEmpfaenger($config, $an)) {
            foreach (blindkopien($config) as $blind) { $mail->addBCC($blind); }
        }
        if ($replyToAdresse !== '') $mail->addReplyTo($replyToAdresse, $replyToName);
        $mail->Subject = $betreff;
        $mail->isHTML(false);
        $mail->Body = $text;
        $mail->send();
        return true;
    } catch (\Throwable $e) {
        return false;
    }
}
function eingereichteDateien(): array {
    $out = [];
    if (empty($_FILES['angebote']) || !is_array($_FILES['angebote']['name'])) return $out;
    $f = $_FILES['angebote'];
    for ($i = 0; $i < count($f['name']); $i++) {
        if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
        $out[] = ['name' => (string) $f['name'][$i], 'tmp' => (string) $f['tmp_name'][$i],
                  'size' => (int) $f['size'][$i], 'error' => (int) $f['error'][$i]];
    }
    return $out;
}
function istPdf(string $tmp): bool {
    if (!is_uploaded_file($tmp)) return false;
    $fi = new finfo(FILEINFO_MIME_TYPE);
    return $fi->file($tmp) === 'application/pdf';
}
function dateinameSaeubern(string $name): string {
    $name = preg_replace('/[^\w.\- ]+/u', '_', $name) ?? 'datei';
    return mb_substr(trim($name), 0, 80);
}
function base64url(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}
function driveAccessToken(array $sa, string $scope): ?string {
    $now = time();
    $head  = base64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $claim = base64url(json_encode([
        'iss'   => $sa['client_email'],
        'scope' => $scope,
        'aud'   => 'https://oauth2.googleapis.com/token',
        'iat'   => $now, 'exp' => $now + 3600,
    ]));
    $sig = '';
    if (!openssl_sign($head . '.' . $claim, $sig, $sa['private_key'], OPENSSL_ALGO_SHA256)) return null;
    $assertion = $head . '.' . $claim . '.' . base64url($sig);
    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
        CURLOPT_POSTFIELDS => http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $assertion])]);
    $res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($code !== 200 || !$res) return null;
    return json_decode($res, true)['access_token'] ?? null;
}
// Legt den Unterordner an. Gibt ['id' => …, 'link' => …] oder null zurück.
function driveCreateFolder(string $token, string $parentId, string $name): ?array {
    $meta = json_encode(['name' => $name, 'mimeType' => 'application/vnd.google-apps.folder', 'parents' => [$parentId]]);
    $ch = curl_init('https://www.googleapis.com/drive/v3/files?supportsAllDrives=true&fields=id,webViewLink');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $meta]);
    $res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($code !== 200 || !$res) return null;
    $j = json_decode($res, true);
    if (empty($j['id'])) return null;
    return ['id' => $j['id'], 'link' => $j['webViewLink'] ?? ('https://drive.google.com/drive/folders/' . $j['id'])];
}
function driveUpload(string $token, string $ordnerId, string $tmp, string $name): bool {
    $boundary = 'b' . bin2hex(random_bytes(12));
    $meta = json_encode(['name' => $name, 'parents' => [$ordnerId]]);
    $body  = "--$boundary\r\nContent-Type: application/json; charset=UTF-8\r\n\r\n$meta\r\n";
    $body .= "--$boundary\r\nContent-Type: application/pdf\r\n\r\n" . file_get_contents($tmp) . "\r\n--$boundary--";
    $ch = curl_init('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&supportsAllDrives=true&fields=id');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 60,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token,
                               'Content-Type: multipart/related; boundary=' . $boundary],
        CURLOPT_POSTFIELDS => $body]);
    $res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    return $code === 200 && $res && !empty(json_decode($res, true)['id']);
}

// 1 · Nur POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); antwortFehler('methode'); }
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) { antwortFehler('upload'); }

// 2 · Konfiguration
$configPfad = __DIR__ . '/mail-config.php';
if (!is_file($configPfad)) antwortFehler('konfiguration');
$config = require $configPfad;

// 3 · Honeypot
if (!empty($_POST['_gotcha'])) antwortOk(null);

// Formulartyp
$formular = $_POST['formular'] ?? '';
if (!in_array($formular, ['anfrage', 'franchise'], true)) antwortFehler('formular');

// 4 · Zeitprüfung (< 3s = Bot)
$ts = (float) ($_POST['_ts'] ?? 0);
if ($ts <= 0 || (microtime(true) * 1000 - $ts) < 3000) antwortFehler('validierung');

// 5 · Sperrlisten
$datenDir = datenVerzeichnis();
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$emailRoh = feld('email');
$emailHash = hash('sha256', strtolower($emailRoh));
$ipLimit = rateLimitErreicht($datenDir . '/_rate-ip.txt', $ip, 3);
$mailLimit = rateLimitErreicht($datenDir . '/_rate-mail.txt', $emailHash, 2);
$bestaetigungGrund = $ipLimit ? 'IP-Grenze überschritten, max. 3 pro Stunde'
    : ($mailLimit ? 'E-Mail-Grenze überschritten, max. 2 pro Stunde' : null);
$bestaetigungVersuchen = $bestaetigungGrund === null;
$hinweisCode = $ipLimit ? 'rate-ip' : ($mailLimit ? 'rate-mail' : null);

// 6 · Pflichtfelder
$name = feld('name');
$email = $emailRoh;
$telefon = feld('telefon');
$termin = feld('termin');
if ($formular === 'anfrage') {
    $anrede = in_array(feld('anrede'), ['Frau', 'Herr', 'Divers'], true) ? feld('anrede') : '';
    $titel = kopfzeileSaeubern(feld('titel'));
    $vorname = kopfzeileSaeubern(feld('vorname'));
    $nachname = kopfzeileSaeubern(feld('nachname'));
    $plz = feld('plz');
    $ort = kopfzeileSaeubern(feld('ort'));
    if ($vorname === '' || $nachname === '' || $email === '' || $plz === '' || $ort === '' || empty($_POST['datenschutz'])) antwortFehler('validierung');
    $name = implode(' ', array_filter([$titel, $vorname, $nachname]));
} else {
    $bestehenderBetrieb = feld('bestehender_betrieb');
    $regionenRoh = array_map('strval', $_POST['regionen'] ?? []);
    if ($name === '' || $email === '' || $bestehenderBetrieb === '' || $regionenRoh === [] || empty($_POST['datenschutz'])) antwortFehler('validierung');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) antwortFehler('validierung');

// 7 · Säubern
$name = kopfzeileSaeubern($name);
$email = kopfzeileSaeubern($email);
$telefon = kopfzeileSaeubern($telefon);
$termin = kopfzeileSaeubern($termin);
$datum = date('d.m.Y'); $uhrzeit = date('H:i');

// 8 · Interne Mail
if ($formular === 'anfrage') {
    $firma = kopfzeileSaeubern(feld('firma'));
    $bereiche = array_map('kopfzeileSaeubern', array_map('strval', $_POST['bereiche'] ?? []));
    $bereicheAnzeige = $bereiche !== [] ? implode(', ', $bereiche) : 'Allgemein';
    // Freitext behält Zeilenumbrüche und landet nur im Mail-Body, nie in einer Kopfzeile.
    // Umbrüche vor dem Kürzen vereinheitlichen, sonst zählt \r\n doppelt gegenüber dem Browser.
    $nachricht = mb_substr(str_replace(["\r\n", "\r"], "\n", feld('nachricht')), 0, 2000);

    // PDF-Anhänge: prüfen, dann in einen eigenen Drive-Unterordner legen (nie in die Mail)
    $dateien = eingereichteDateien();
    if (count($dateien) > 3) antwortFehler('upload');
    foreach ($dateien as $d) {
        if ($d['error'] !== UPLOAD_ERR_OK) antwortFehler('upload');
        if ($d['size'] > 10 * 1024 * 1024) antwortFehler('upload');
        if (!istPdf($d['tmp'])) antwortFehler('upload');
    }
    $uploadOrdnerLink = null;
    $uploadDateien = [];
    $uploadFehlerAnzahl = 0;
    if ($dateien !== []) {
        $driveCfgPfad = __DIR__ . '/drive-config.php';
        $saToken = null; $driveCfg = null;
        // Über der IP-Grenze wird nichts abgelegt, damit niemand den Drive-Speicher vollschreibt.
        if (!$ipLimit && is_file($driveCfgPfad)) {
            $driveCfg = require $driveCfgPfad;
            $sa = @json_decode((string) @file_get_contents($driveCfg['serviceAccountFile']), true);
            if (is_array($sa)) $saToken = driveAccessToken($sa, $driveCfg['scope'] ?? 'https://www.googleapis.com/auth/drive.file');
        }
        $ordner = null;
        if ($saToken && $driveCfg) {
            $ordnerName = dateinameSaeubern($vorname . ' ' . $nachname) . ' – ' . date('Y-m-d H-i');
            $ordner = driveCreateFolder($saToken, $driveCfg['parentFolderId'], $ordnerName);
        }
        if ($ordner) {
            $uploadOrdnerLink = $ordner['link'];
            foreach ($dateien as $d) {
                if (driveUpload($saToken, $ordner['id'], $d['tmp'], dateinameSaeubern($d['name'])))
                    $uploadDateien[] = dateinameSaeubern($d['name']);
                else $uploadFehlerAnzahl++;
            }
        } else {
            $uploadFehlerAnzahl = count($dateien);
        }
    }

    $person = [];
    if ($anrede !== '') $person[] = 'Anrede:    ' . $anrede;
    if ($titel !== '')  $person[] = 'Titel:     ' . $titel;
    $person[] = 'Vorname:   ' . $vorname;
    $person[] = 'Nachname:  ' . $nachname;
    $funktion = in_array(feld('funktion'), ['Geschäftsführer', 'Einkaufsabteilung', 'Inhaber', 'Mitarbeiter', 'Sonstiges'], true) ? feld('funktion') : '';
    if ($funktion !== '') $person[] = 'Funktion:  ' . $funktion;

    $kontakt = $person;
    if ($firma !== '')   $kontakt[] = 'Firma:     ' . $firma;
    $kontakt[] = 'E-Mail:    ' . $email;
    if ($telefon !== '') $kontakt[] = 'Telefon:   ' . $telefon;
    $kontakt[] = 'PLZ:       ' . $plz;
    $kontakt[] = 'Ort:       ' . $ort;

    $abschnitte = [
        'Neue Anfrage über 123vorteilswelt.at',
        'Eingegangen am ' . $datum . ' um ' . $uhrzeit,
        '', 'AUSGEWÄHLTE BEREICHE',
        $bereiche !== [] ? implode("\n", array_map(fn($b) => '- ' . $b, $bereiche)) : '- Allgemein',
        '', 'KONTAKT', implode("\n", $kontakt),
    ];
    if ($nachricht !== '') { $abschnitte[] = ''; $abschnitte[] = 'NACHRICHT'; $abschnitte[] = $nachricht; }
    if ($dateien !== []) {
        $abschnitte[] = ''; $abschnitte[] = 'HOCHGELADENE DATEIEN';
        if ($uploadOrdnerLink) {
            $abschnitte[] = 'Drive-Ordner: ' . $uploadOrdnerLink;
            foreach ($uploadDateien as $n) $abschnitte[] = '- ' . $n;
        }
        if ($uploadFehlerAnzahl > 0) {
            $abschnitte[] = 'HINWEIS: ' . $uploadFehlerAnzahl . ' Datei(en) konnten nicht in Drive abgelegt werden. '
                . 'Bitte die Unterlagen beim Absender anfordern – eine Antwort auf diese E-Mail erreicht ihn direkt.';
        }
    }
    if ($termin !== '') { $abschnitte[] = ''; $abschnitte[] = 'WUNSCHTERMIN'; $abschnitte[] = $termin; }
    if ($bestaetigungGrund !== null) { $abschnitte[] = ''; $abschnitte[] = 'HINWEIS: Bestätigungsmail nicht versendet (' . $bestaetigungGrund . ').'; }
    $abschnitte[] = ''; $abschnitte[] = '--';
    $abschnitte[] = 'Antworten Sie direkt auf diese E-Mail — sie geht an ' . $email . '.';

    $internErfolg = mailVersenden($config, $config['empfaenger']['anfrage'],
        '[Anfrage] ' . $bereicheAnzeige . ' – ' . $plz, implode("\n", $abschnitte), $email, $name);
} else {
    $firma = kopfzeileSaeubern(feld('firma'));
    $plz = kopfzeileSaeubern(feld('plz'));
    $bestehenderBetrieb = kopfzeileSaeubern($bestehenderBetrieb);
    $regionen = array_map('kopfzeileSaeubern', $regionenRoh);
    $regionenAnzeige = implode(', ', $regionen);

    $angaben = ['Region(en):          ' . $regionenAnzeige,
                'Ich bin:             ' . $bestehenderBetrieb];
    if ($plz !== '')   $angaben[] = 'PLZ:                 ' . $plz;
    if ($firma !== '') $angaben[] = 'Firma:               ' . $firma;

    $bewerber = ['Name:      ' . $name, 'E-Mail:    ' . $email];
    if ($telefon !== '') $bewerber[] = 'Telefon:   ' . $telefon;

    $abschnitte = [
        'Neue Franchise-Bewerbung über 123vorteilswelt.at',
        'Eingegangen am ' . $datum . ' um ' . $uhrzeit,
        '', 'BEWERBER', implode("\n", $bewerber),
        '', 'ANGABEN', implode("\n", $angaben),
    ];
    if ($termin !== '') { $abschnitte[] = ''; $abschnitte[] = 'WUNSCHTERMIN'; $abschnitte[] = $termin; }
    if ($bestaetigungGrund !== null) { $abschnitte[] = ''; $abschnitte[] = 'HINWEIS: Bestätigungsmail nicht versendet (' . $bestaetigungGrund . ').'; }
    $abschnitte[] = ''; $abschnitte[] = '--';
    $abschnitte[] = 'Antworten Sie direkt auf diese E-Mail — sie geht an ' . $email . '.';

    $internErfolg = mailVersenden($config, $config['empfaenger']['franchise'],
        '[Franchise] ' . $regionenAnzeige . ' – ' . $name, implode("\n", $abschnitte), $email, $name);
}
if (!$internErfolg) antwortFehler('versand');

// 9 · Bestätigungsmail (scheitert sie: kein Fehler für den Absender)
if ($bestaetigungVersuchen) {
    $fuss = ["", "", "123Vorteilswelt Franchise GmbH", "Wienersdorfer Straße 20-24/M37/12/1",
             "2514 Traiskirchen", "Telefon: +43 660 7693620",
             "office@123vorteilswelt.at · 123vorteilswelt.at", "", "Diese E-Mail wurde automatisch erstellt."];
    if ($formular === 'anfrage') {
        $gruss = ($anrede === 'Frau' || $anrede === 'Herr') ? implode(' ', array_filter([$anrede, $titel, $nachname])) : $name;
        $z = ['Guten Tag ' . $gruss . ',', '',
              'vielen herzlichen Dank! Wir bestätigen den Eingang Ihrer Anfrage.',
              'Ihr regionaler Ansprechpartner meldet sich an Werktagen innerhalb von',
              '24 Stunden bei Ihnen.', '', 'Ihre Angaben im Überblick:', '',
              'Bereiche:  ' . $bereicheAnzeige];
        if ($firma !== '')   $z[] = 'Firma:     ' . $firma;
        $z = array_merge($z, $person);
        $z[] = 'E-Mail:    ' . $email;
        if ($telefon !== '') $z[] = 'Telefon:   ' . $telefon;
        $z[] = 'PLZ:       ' . $plz;
        $z[] = 'Ort:       ' . $ort;
        if ($termin !== '')  $z[] = 'Wunschtermin: ' . $termin;
        $z = array_merge($z, ['', 'Stimmt etwas nicht? Antworten Sie einfach auf diese E-Mail.',
              '', 'Freundliche Grüße', 'Ihr Team von 123Vorteilswelt'], $fuss);
        $betreff = 'Ihre Anfrage bei 123Vorteilswelt';
    } else {
        $z = ['Guten Tag ' . $name . ',', '',
              'vielen herzlichen Dank für Ihr Interesse an einer Partnerschaft mit',
              '123Vorteilswelt! Wir bestätigen den Eingang Ihrer Bewerbung.', '',
              'Wir melden uns persönlich bei Ihnen. Da wir Gebiete exklusiv vergeben,',
              'nehmen wir uns für jede Bewerbung die nötige Zeit.', '',
              'Ihre Angaben im Überblick:', '',
              'Region(en): ' . $regionenAnzeige, 'Ich bin:    ' . $bestehenderBetrieb,
              'Name:       ' . $name, 'E-Mail:     ' . $email];
        if ($telefon !== '') $z[] = 'Telefon:    ' . $telefon;
        if ($termin !== '')  $z[] = 'Wunschtermin: ' . $termin;
        $z = array_merge($z, ['', 'Möchten Sie etwas ergänzen? Antworten Sie einfach auf diese E-Mail.',
              '', 'Freundliche Grüße', 'Ihr Team von 123Vorteilswelt'], $fuss);
        $betreff = 'Ihre Bewerbung bei 123Vorteilswelt';
    }
    if (!mailVersenden($config, $email, $betreff, implode("\n", $z), $config['antwortAn'], '123Vorteilswelt')) {
        $hinweisCode = 'bestaetigung-fehler';
    }
}

antwortOk($hinweisCode);
