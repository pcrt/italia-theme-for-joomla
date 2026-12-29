<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_fields
 *
 * @copyright   (C) 2016 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

// Check if we have all the data
if (!array_key_exists('item', $displayData) || !array_key_exists('context', $displayData)) {
    return;
}

// Setting up for display
$item = $displayData['item'];

if (!$item) {
    return;
}

$context = $displayData['context'];

if (!$context) {
    return;
}

$parts     = explode('.', $context);
$component = $parts[0];
$fields    = null;

if (array_key_exists('fields', $displayData)) {
    $fields = $displayData['fields'];
} else {
    $fields = $item->jcfields ?: \Joomla\Component\Fields\Administrator\Helper\FieldsHelper::getFields($context, $item, true);
}

if (empty($fields)) {
    return;
}

$output = [];

// Issue #63: "Titolo Timeline" e "Sottotitolo Timeline" sono l'intestazione della linea del
// tempo. Quando l'elemento ha una linea del tempo compilata li stampa il layout "timeline",
// quindi qui non escono una seconda volta come campi sciolti.
$campiDellElemento = (is_object($item) && !empty($item->jcfields) && is_array($item->jcfields)) ? $item->jcfields : $fields;
$haLineaDelTempo   = false;

foreach ($campiDellElemento as $campo) {
    if ($campo->params->get('layout') === 'timeline' && is_scalar($campo->value ?? null) && trim((string) $campo->value) !== '') {
        $haLineaDelTempo = true;
        break;
    }
}

foreach ($fields as $field) {
    // If the value is empty do nothing
    if (!isset($field->value) || trim($field->value) === '') {
        continue;
    }

    if ($haLineaDelTempo && in_array($field->name, ['titolo-timeline', 'sottotitolo-timeline'], true)) {
        continue;
    }

    $class = $field->name . ' ' . $field->params->get('render_class');
    $layout = $field->params->get('layout', 'render');

    // Ai layout dei campi arrivano anche l'elemento e il contesto: servono a quelli che
    // leggono gli altri campi dello stesso elemento (la linea del tempo, issue #63).
    $content = FieldsHelper::render($context, 'field.' . $layout, ['field' => $field, 'item' => $item, 'context' => $context]);

    // If the content is empty do nothing
    if (trim($content) === '') {
        continue;
    }

    $output[] = $content;
}

if (empty($output)) {
    return;
}
?>
<div class="fields-container">
    <?php echo implode("\n", $output); ?>
</div>
