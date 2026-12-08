<?php
/**
 * Formulaire de contact de la landing page Institut & Académie Debby.
 * Reçoit les demandes et les envoie par e-mail à l'institut.
 *
 * À adapter :
 *  - DESTINATAIRE : l'adresse qui reçoit les demandes.
 *  - EXPEDITEUR   : une adresse du domaine hébergé (ex. contact@votre-domaine.fr),
 *                   sinon beaucoup d'hébergeurs bloquent l'envoi ou le classent en spam.
 */
const DESTINATAIRE = 'sosdebbynails@gmail.com';
const EXPEDITEUR   = 'no-reply@starry-plum-panther-03.hostingersite.com';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function reponse(int $code, array $data): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    reponse(405, ['ok' => false, 'error' => 'Méthode non autorisée']);
}

// Piège à robots : ce champ est invisible pour les visiteurs
if (!empty($_POST['site'])) {
    reponse(200, ['ok' => true]);
}

// Limite simple : une demande toutes les 30 secondes par visiteur
session_start();
if (isset($_SESSION['dernier_envoi']) && time() - $_SESSION['dernier_envoi'] < 30) {
    reponse(429, ['ok' => false, 'error' => 'Merci de patienter quelques secondes.']);
}

function champ(string $nom, int $max = 200): string {
    $v = trim((string)($_POST[$nom] ?? ''));
    $v = str_replace(["\r", "\n"], ' ', $v);           // pas d'injection d'en-têtes
    return mb_substr(strip_tags($v), 0, $max);
}

$prenom  = champ('prenom', 80);
$tel     = champ('telephone', 30);
$email   = champ('email', 120);
$sujet   = champ('sujet', 120);
$rappel  = champ('rappel', 30);
$source  = champ('source', 60);
$message = mb_substr(strip_tags(trim((string)($_POST['message'] ?? ''))), 0, 2000);
$accord  = ($_POST['consentement'] ?? '') === 'oui';

if ($prenom === '' || strlen(preg_replace('/[^\d]/', '', $tel)) < 9 || !$accord) {
    reponse(422, ['ok' => false, 'error' => 'Champs obligatoires manquants']);
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    reponse(422, ['ok' => false, 'error' => 'E-mail invalide']);
}

$corps = "Nouvelle demande depuis la landing page réseaux sociaux\n\n"
       . "Prénom : $prenom\n"
       . "Téléphone : $tel\n"
       . "E-mail : " . ($email ?: '-') . "\n"
       . "Demande : $sujet\n"
       . "Rappel souhaité : $rappel\n"
       . "Provenance : " . ($source ?: 'landing') . "\n\n"
       . "Message :\n" . ($message ?: '-') . "\n\n"
       . "Consentement au recontact : oui\n"
       . "Date : " . date('d/m/Y H:i') . "\n";

$entetes = [
    'From: Institut Debby <' . EXPEDITEUR . '>',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP',
];
if ($email !== '') {
    $entetes[] = 'Reply-To: ' . $email;
}

$objet = '=?UTF-8?B?' . base64_encode("Demande de rappel : $prenom ($sujet)") . '?=';

if (!mail(DESTINATAIRE, $objet, $corps, implode("\r\n", $entetes))) {
    reponse(500, ['ok' => false, 'error' => "L'envoi a échoué"]);
}

$_SESSION['dernier_envoi'] = time();
reponse(200, ['ok' => true]);
