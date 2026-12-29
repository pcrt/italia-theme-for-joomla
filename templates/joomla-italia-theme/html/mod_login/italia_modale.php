<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_login
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * Accesso dalla topbar (issue #12), visitatore non collegato: il modulo di accesso di Joomla
 * senza contorno, da mettere nel corpo della finestra che il template apre dal pulsante
 * "Accedi" (includes/login_topbar.php). Non e' un layout da scegliere in un modulo.
 */

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Language\Text;

$app->getDocument()->getWebAssetManager()
    ->useScript('core')
    ->useScript('keepalive')
    ->useScript('field.passwordview');

Text::script('JSHOWPASSWORD');
Text::script('JHIDEPASSWORD');

$usersConfig = ComponentHelper::getParams('com_users');

require ModuleHelper::getLayoutPath('mod_login', 'italia_campi');
