<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_content
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Event\Content\AfterDisplayEvent;
use Joomla\CMS\Event\Content\AfterTitleEvent;
use Joomla\CMS\Event\Content\BeforeDisplayEvent;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\FileLayout;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\Event\DispatcherInterface;
use Joomla\Component\Content\Site\Helper\RouteHelper;

use Joomla\CMS\Uri\Uri;
$url = Uri::root();

$app = Factory::getApplication();

// Eventi dei plugin dei contenuti, lanciati come fa il core da Joomla 6:
// $app->triggerEvent() e' deprecato e la 7.0 lo toglie.
$dispatcher = Factory::getContainer()->get(DispatcherInterface::class);

$this->category->text = $this->category->description;

$contentEventArguments = [
    'context' => $this->category->extension . '.categories',
    'subject' => $this->category,
    'params'  => $this->params,
    'page'    => 0,
];

$dispatcher->dispatch('onContentPrepare', new ContentPrepareEvent('onContentPrepare', $contentEventArguments));

$this->category->description = $this->category->text;

$results = $dispatcher->dispatch(
    'onContentAfterTitle',
    new AfterTitleEvent('onContentAfterTitle', $contentEventArguments)
)->getArgument('result', []);
$afterDisplayTitle = trim(implode("\n", $results));

$results = $dispatcher->dispatch(
    'onContentBeforeDisplay',
    new BeforeDisplayEvent('onContentBeforeDisplay', $contentEventArguments)
)->getArgument('result', []);
$beforeDisplayContent = trim(implode("\n", $results));

$results = $dispatcher->dispatch(
    'onContentAfterDisplay',
    new AfterDisplayEvent('onContentAfterDisplay', $contentEventArguments)
)->getArgument('result', []);
$afterDisplayContent = trim(implode("\n", $results));

$htag    = $this->params->get('show_page_heading') ? 'h2' : 'h1';

                //echo json_encode($this->category); 
                //echo $this->category->parent_id;
$catactive =  $this->category->title;

// Titolo del browser univoco anche sulle sottocategorie (WCAG 2.4.2)
require __DIR__ . '/_condiviso/titolo_pagina.php';

$imgdesc = $this->category->getParams()->get('image')

?>



<?php // La pagina non produce markup proprio: garantiamo comunque un h1 (WCAG 1.3.1) ?>
<?php require __DIR__ . "/_condiviso/h1_fallback.php"; ?>
