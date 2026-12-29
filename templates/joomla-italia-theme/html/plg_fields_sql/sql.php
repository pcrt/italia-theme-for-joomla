<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.Sql
 *
 * @copyright   (C) 2017 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Contact\Site\Helper\RouteHelper as ContactRouteHelper;
use Joomla\Component\Content\Administrator\Extension\ContentComponent;
use Joomla\Component\Content\Site\Helper\RouteHelper;

$baseImagePath = Uri::root(false) . "media/templates/site/joomla-italia-theme/images/";

$value = $field->value;
$label = $field->label;
$labelico = $field->label;
if ($value == '') {
    return;
}


// Aggiungo il data element
switch ($label) :
    case 'Struttura responsabile del servizio':
        $dtelm = 'data-element="structures"';
        $icostruttura = 'it-pa';
    break;
    case 'Progetti correlati':
        $dtelm = '';
        $icostruttura = 'it-files';
    break;
    case 'Il Luogo è sede di':
        $dtelm = '';
        $icostruttura = 'it-pa';
    break;
default:
        $dtelm = '';
        $icostruttura = 'it-flag';
endswitch;



$db    = Factory::getContainer()->get('DatabaseDriver');
$value = (array) $value;
$query = $db->createQuery();
$sql   = $fieldParams->get('query', '');

$bindNames = $query->bindArray($value, ParameterType::STRING);

// Run the query with a having condition because it supports aliases
$query->setQuery($sql . ' HAVING ' . $db->quoteName('value') . ' IN (' . implode(',', $bindNames) . ')');

try {
    $db->setQuery($query);
    $items = $db->loadObjectList();
} catch (Exception $e) {
    // If the query failed, we fetch all elements
    $db->setQuery($sql);
    $items = $db->loadObjectList();
}

// Issue #18: le persone del sito sono contatti di Joomla. Se la query del campo legge la
// tabella dei contatti (#__contact_details) le voci scelte sono persone e non articoli:
// escono come schede con foto (o icona), nome e incarico, e portano alla pagina della persona.
$ePersone = stripos($sql, 'contact_details') !== false;

$texts   = [];
$scelte  = array_map('strval', $value);
$livelli = Factory::getApplication()->getIdentity()->getAuthorisedViewLevels();
?>
<div class="row mb-5">
<?php
foreach ($items as $item) {
    // Solo le voci scelte nel campo: se la query con HAVING fallisce arrivano tutte.
    if (!in_array((string) $item->value, $scelte, true)) {
        continue;
    }

    $array[] = $item->text;
    $texts[] = $item->text;

    if ($ePersone) {
        $idPersona = (int) $item->value;
        $queryP    = $db->createQuery()
            ->select($db->quoteName(['id', 'name', 'alias', 'catid', 'language', 'con_position', 'image']))
            ->from($db->quoteName('#__contact_details'))
            ->where($db->quoteName('id') . ' = :idpersona')
            ->where($db->quoteName('published') . ' = 1')
            ->whereIn($db->quoteName('access'), $livelli)
            ->bind(':idpersona', $idPersona, ParameterType::INTEGER);
        $persona = $db->setQuery($queryP)->loadObject();

        // Contatto cancellato, non pubblicato o riservato: nessuna scheda.
        if (!$persona) {
            continue;
        }

        $nomePersona = htmlspecialchars((string) $persona->name, ENT_QUOTES, 'UTF-8');
        ?>
<div class="col-12 col-lg-6 mb-4">
    <div class="card card-servizi card-bg card-icon card-persona rounded h-100">
        <a href="<?php echo Route::_(ContactRouteHelper::getContactRoute($persona->id . ':' . $persona->alias, $persona->catid, $persona->language)); ?>">
            <div class="card-body">
                <?php if (!empty($persona->image)) : ?>
                    <div class="avatar">
                        <?php echo LayoutHelper::render('joomla.html.image', ['src' => $persona->image, 'alt' => '']); ?>
                    </div>
                <?php else : ?>
                    <svg class="icon" aria-hidden="true">
                        <use xlink:href="<?= $baseImagePath ?>sprites.svg#it-user"></use>
                    </svg>
                <?php endif; ?>
                <div class="card-icon-content">
                    <p>
                        <strong><?php echo $nomePersona; ?></strong>
                    </p>
                    <?php if (trim((string) $persona->con_position) !== '') : ?>
                        <small><?php echo htmlspecialchars((string) $persona->con_position, ENT_QUOTES, 'UTF-8'); ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    </div>
</div>
        <?php
        continue;
    }

    // SELECT id as 'value', title as 'text' FROM #__content WHERE catid=39
    $db2    = Factory::getContainer()->get('DatabaseDriver');
    $query2 = $db2->createQuery();
    $query2->select($db2->quoteName(['content.id', 'content.title', 'content.introtext', 'content.fulltext', 'content.catid', 'content.alias', 'content.language', 'categories.parent_id', 'categories.level']))
        ->from($db2->quoteName('#__content', 'content'))
        ->leftJoin($db2->quoteName('#__categories', 'categories') . ' ON ' . $db2->quoteName('content.catid') . ' = ' . $db2->quoteName('categories.id'))
        ->where($db2->quoteName('content.id') . ' = ' . (int) $item->value);
    $db2->setQuery($query2);
    $items2 = $db2->loadObjectList();

    // Articolo collegato che non esiste piu': nessuna scheda (prima usciva un avviso di PHP).
    if (empty($items2[0])) {
        continue;
    }

    $titoloCollegato = htmlspecialchars((string) $items2[0]->title, ENT_COMPAT, 'UTF-8');
    ?>
<div class="col-12 col-lg-6 mb-4">
    <div class="card card-servizi card-bg card-icon rounded h-100" <?php echo $dtelm; ?>>
        <a href="<?php echo Route::_(RouteHelper::getArticleRoute($items2[0]->id . ':' . $items2[0]->alias, $items2[0]->catid, $items2[0]->language)); ?>" title="<?php echo $titoloCollegato; ?>">

        <div class="card-body">
                <svg class="icon">
                    <use xlink:href="<?= $baseImagePath ?>sprites.svg#<?php echo $icostruttura; ?>"></use>
                </svg>
                <div class="card-icon-content">
                    <p>
                        <strong><?php echo $titoloCollegato; ?></strong>
                    </p>
                    <small><?php echo $items2[0]->introtext; ?></small>
                </div>
            </div>
        </a>
    </div>
</div>

<?php } ?>
</div>
