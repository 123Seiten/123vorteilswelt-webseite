<?php
/**
 * Vorlage. Kopieren → drive-config.php, Werte eintragen, per FTP nach
 * /123vorteilswelt.at/ laden. drive-config.php gehört NICHT ins Repo.
 * Der Service-Account-Schlüssel (JSON) liegt AUSSERHALB des Webroots.
 */
return [
    // JSON-Schlüssel des Service Accounts, außerhalb des Webroots ablegen:
    'serviceAccountFile' => dirname(__DIR__) . '/drive-service-account.json',
    // ID des Basis-Ordners in Drive (letzter Teil der Ordner-Adresse).
    // Je Einsendung wird darin ein Unterordner angelegt.
    'parentFolderId'     => 'HIER_DIE_ORDNER_ID_EINTRAGEN',
    // Wirft der Upload Zugriffsfehler: auf 'https://www.googleapis.com/auth/drive' ändern.
    'scope'              => 'https://www.googleapis.com/auth/drive.file',
];
