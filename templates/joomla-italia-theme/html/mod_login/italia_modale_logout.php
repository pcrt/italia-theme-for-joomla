<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_login
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * Accesso dalla topbar (issue #12), utente collegato: il suo nome nella topbar con un menu a
 * tendina (profilo ed esci), nel disegno "utente collegato" dell'intestazione di Bootstrap
 * Italia. Lo stampa il template (includes/login_topbar.php); non e' un layout da scegliere
 * in un modulo.
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$app->getDocument()->getWebAssetManager()->useScript('keepalive');

$baseImagePath = Uri::root(false) . 'media/templates/site/joomla-italia-theme/images/';
$nomeUtente    = htmlspecialchars((string) ($params->get('name', 0) ? $user->username : $user->name), ENT_QUOTES, 'UTF-8');
?>
<div class="it-user-wrapper nav-item dropdown jit-login-topbar">
    <a class="btn btn-primary btn-icon btn-full" href="#" role="button" id="jit-utente-topbar" data-bs-toggle="dropdown" aria-expanded="false" aria-label="<?php echo Text::sprintf('TPL_PCRT_LOGIN_TOPBAR_USERMENU', $nomeUtente); ?>">
        <span class="rounded-icon">
            <svg class="icon icon-primary" aria-hidden="true">
                <use href="<?php echo $baseImagePath; ?>sprites.svg#it-user"></use>
            </svg>
        </span>
        <span class="d-none d-lg-block"><?php echo $nomeUtente; ?></span>
        <svg class="icon icon-white d-none d-lg-block" aria-hidden="true">
            <use href="<?php echo $baseImagePath; ?>sprites.svg#it-expand"></use>
        </svg>
    </a>
    <div class="dropdown-menu" aria-labelledby="jit-utente-topbar">
        <div class="row">
            <div class="col-12">
                <div class="link-list-wrapper">
                    <ul class="link-list">
                        <li class="d-lg-none">
                            <span class="list-item jit-utente-nome"><?php echo $nomeUtente; ?></span>
                        </li>
                        <?php if ($params->get('profilelink', 1)) : ?>
                        <li>
                            <a class="dropdown-item list-item" href="<?php echo Route::_('index.php?option=com_users&view=profile'); ?>"><span><?php echo Text::_('TPL_PCRT_LOGIN_TOPBAR_PROFILE'); ?></span></a>
                        </li>
                        <?php endif; ?>
                        <li>
                            <form class="jit-logout-topbar" action="<?php echo Route::_('index.php', true); ?>" method="post">
                                <button type="submit" class="dropdown-item list-item"><span class="fw-bold"><?php echo Text::_('JLOGOUT'); ?></span></button>
                                <input type="hidden" name="option" value="com_users">
                                <input type="hidden" name="task" value="user.logout">
                                <input type="hidden" name="return" value="<?php echo $return; ?>">
                                <?php echo HTMLHelper::_('form.token'); ?>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
