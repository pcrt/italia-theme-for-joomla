<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.singleedit
 *
 * @copyright   (C) Protocolli Creativi
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Pcrt\Plugin\System\Singleedit\Extension\SingleEdit;

return new class () implements ServiceProviderInterface {
    /**
     * Registers the service provider with a DI container.
     *
     * @param   Container  $container  The DI container.
     *
     * @return  void
     */
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $config = (array) PluginHelper::getPlugin('system', 'singleedit');

                // Da Joomla 5.3 il costruttore dei plugin riceve solo la configurazione: il
                // dispatcher lo assegna Joomla, e passarglielo e' una forma deprecata che la 7.0
                // non accetta. Fino alla 5.2 invece e' obbligatorio.
                $plugin = version_compare(JVERSION, '5.3.0', '>=')
                    ? new SingleEdit($config)
                    : new SingleEdit($container->get(DispatcherInterface::class), $config);
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
