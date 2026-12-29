<?php

/**
 * Accesso dalla topbar (issue #12).
 *
 * Richiamato da index.php. Se nei parametri del template e' acceso "Accesso dalla topbar":
 *  - al visitatore mostra il pulsante "Accedi", che apre il modulo di accesso in una finestra;
 *    senza JavaScript il pulsante porta alla pagina di accesso di Joomla;
 *  - all'utente collegato mostra il suo nome, con un menu a tendina (profilo ed esci).
 *
 * Il modulo e' quello di accesso di Joomla (mod_login), disegnato dai layout
 * html/mod_login/italia_modale*.php: cosi' valgono le sue regole (ricordami, passkey,
 * verifica in due passaggi, pagina dopo l'accesso) senza creare un modulo nel gestore.
 *
 * La finestra va stampata in fondo al body e non dentro l'intestazione: scorrendo la pagina
 * l'intestazione diventa una barra fissa e una finestra al suo interno non si vedrebbe
 * (issue #75).
 *
 * Variabili attese: $this (il documento), $app, $wa, $baseImagePath.
 * Definisce: $loginTopbar (da stampare nella topbar) e $loginTopbarModale (in fondo al body).
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$loginTopbar       = '';
$loginTopbarModale = '';

if ((int) $this->params->get('showLoginTopbar', 0) !== 1) {
    return;
}

$loginTopbarTesto = trim((string) $this->params->get('loginTopbarLabel', ''));
$loginTopbarTesto = htmlspecialchars($loginTopbarTesto !== '' ? $loginTopbarTesto : Text::_('TPL_PCRT_LOGIN_TOPBAR_BUTTON'), ENT_QUOTES, 'UTF-8');

// Il modulo di accesso di Joomla, costruito qui invece che nel gestore dei moduli.
$loginTopbarModulo = (object) [
    'id'        => 0,
    'title'     => $loginTopbarTesto,
    'module'    => 'mod_login',
    'name'      => 'login',
    'position'  => '',
    'content'   => '',
    'showtitle' => 0,
    'control'   => '',
    'menuid'    => 0,
    'style'     => '',
    'params'    => json_encode([
        'layout'      => 'italia_modale',
        'login'       => (string) $this->params->get('loginTopbarRedirect', ''),
        'logout'      => (string) $this->params->get('logoutTopbarRedirect', ''),
        'greeting'    => 1,
        'name'        => 0,
        'profilelink' => 1,
        'usetext'     => 0,
        'pretext'     => '',
        'posttext'    => '',
        'cache'       => 0,
    ]),
];

$loginTopbarHtml = trim((string) ModuleHelper::renderModule($loginTopbarModulo, ['contentOnly' => true]));

// Utente collegato: il layout del modulo ha gia' stampato nome e menu a tendina.
if (!$app->getIdentity()->guest) {
    $loginTopbar = $loginTopbarHtml;

    return;
}

// Visitatore: pulsante nella topbar. Se il modulo non e' disponibile resta il solo collegamento.
$loginTopbarApre = $loginTopbarHtml !== ''
    ? ' data-bs-toggle="modal" data-bs-target="#jit-login-modal" aria-haspopup="dialog"'
    : '';

$loginTopbar = '<a class="btn btn-icon btn-full jit-login-topbar" href="' . Route::_('index.php?option=com_users&view=login') . '"'
    . $loginTopbarApre . ' aria-label="' . $loginTopbarTesto . '">'
    . '<span class="rounded-icon"><svg class="icon icon-primary" aria-hidden="true">'
    . '<use href="' . $baseImagePath . 'sprites.svg#it-user"></use></svg></span>'
    . '<span class="d-none d-lg-block">' . $loginTopbarTesto . '</span></a>';

if ($loginTopbarHtml === '') {
    return;
}

$loginTopbarModale = '<div class="modal fade jit-login-modal" tabindex="-1" role="dialog" id="jit-login-modal" aria-labelledby="jit-login-modal-title">'
    . '<div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content">'
    . '<div class="modal-header">'
    . '<h2 class="modal-title h5" id="jit-login-modal-title">' . $loginTopbarTesto . '</h2>'
    . '<button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="' . htmlspecialchars(Text::_('TPL_PCRT_LOGIN_TOPBAR_CLOSE'), ENT_QUOTES, 'UTF-8') . '">'
    . '<svg class="icon" aria-hidden="true"><use href="' . $baseImagePath . 'sprites.svg#it-close"></use></svg>'
    . '</button></div>'
    . '<div class="modal-body">' . $loginTopbarHtml . '</div>'
    . '</div></div></div>';

// All'apertura il cursore va nel campo del nome utente; alla chiusura Bootstrap riporta il
// fuoco sul pulsante che ha aperto la finestra.
$wa->addInlineScript(
    "document.addEventListener('DOMContentLoaded', function () {"
    . "var finestra = document.getElementById('jit-login-modal');"
    . "if (!finestra) { return; }"
    . "finestra.addEventListener('shown.bs.modal', function () {"
    . "var campo = finestra.querySelector('input[name=\"username\"]');"
    . "if (campo) { campo.focus(); }"
    . "});"
    . "});"
);
