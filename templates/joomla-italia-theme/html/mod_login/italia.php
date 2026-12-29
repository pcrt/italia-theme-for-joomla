<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_login
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * Layout "italia" del modulo di accesso (issue #49): il modulo nativo di Joomla con la
 * grafica di Bootstrap Italia, in una scheda centrata dentro un contenitore. Pensato per le
 * posizioni "below" e "user", che non aggiungono contenitori. Si sceglie dal campo Layout del
 * modulo (Avanzate); il layout predefinito resta quello del core.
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
?>
<div class="container py-5 mod-login-italia">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card card-bg rounded">
                <div class="card-body">
                    <?php if ((bool) $module->showtitle) : ?>
                        <h2 class="h4 mb-4"><?php echo $module->title; ?></h2>
                    <?php endif; ?>
<?php require ModuleHelper::getLayoutPath('mod_login', 'italia_campi'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
