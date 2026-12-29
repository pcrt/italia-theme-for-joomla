<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.Subform
 *
 * @copyright   (C) 2019 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

$document = \Joomla\CMS\Factory::getApplication()->getDocument();
// Leaflet 1.9.4 servito dal tema (registrato in joomla.asset.json): nessuna richiesta a CDN esterne.
// Senza defer: lo script inline della mappa, più sotto, usa L subito.
$document->getWebAssetManager()
    ->useStyle('template.css.leaflet')
    ->useScript('template.js.leaflet');


if (!$context || empty($field->subform_rows)) {
    return;
}

$result = '';
$resultdefault = '';
// Titolo del subform
$label = $field->label;


$subformContainerClass = $field->params->get('prefix', '');

$subformResultClass = $field->params->get('suffix', '');

// Issue #20: ogni riga del subform e' una sede, con le sue coordinate e il suo nome.
// Prima le coordinate si leggevano solo dall'ultima riga e tutte le sedi finivano in un
// unico riquadro con una sola mappa.
$sedi = [];

// Iterate over each row that we have
foreach ($field->subform_rows as $subform_row) {
    // Placeholder array to generate this rows output
    $row_output = [];
    $gpsRiga    = '';
    $nomeRiga   = '';

    // Iterate over each sub field inside of that row
    foreach ($subform_row as $subfield) {
        // Coordinate e nome della sede: sottocampi con titolo "Gps" e "Nome Sede"
        $titoloSottocampo = strtolower(trim((string) $subfield->title));

        if ($titoloSottocampo === 'gps') {
            $gpsRiga = trim(strip_tags((string) $subfield->value));
        } elseif ($titoloSottocampo === 'nome sede') {
            // Solo testo: nella mappa il nome entra come testo, quindi "&amp;" torna "&".
            $nomeRiga = trim(html_entity_decode(strip_tags((string) $subfield->value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        $class   = trim($subfield->params->get('render_class', ''));
        $layout  = trim($subfield->params->get('layout', 'render'));
        $content = trim(
            FieldsHelper::render(
                $context,
                'field.' . $layout, // normally just 'field.render'
                ['field' => $subfield]
            )
        );

        // Skip empty output
        if ($content === '') {
            continue;
        }

        // Generate the output for this sub field and row
        $row_output[] = $content;
    }

    // Skip empty rows
    if (count($row_output) == 0) {
        continue;
    }

    $resultdefault .= implode('', $row_output);
    
    $result .= sprintf('<div class="calendar-date %s">%s</div>', ($subformResultClass ? (' ' . $subformResultClass) : ''), implode('', $row_output));

    // Le coordinate valgono solo se sono due numeri "latitudine, longitudine" (punto come
    // separatore decimale) dentro i limiti del globo: finiscono in uno script, quindi non si
    // stampa mai il testo cosi' com'e'. Senza coordinate valide la sede esce senza mappa.
    $coordinate = null;

    if (preg_match('/^(-?\d{1,2}(?:\.\d+)?)\s*[,;\s]\s*(-?\d{1,3}(?:\.\d+)?)$/', $gpsRiga, $numeri)
        && abs((float) $numeri[1]) <= 90 && abs((float) $numeri[2]) <= 180) {
        $coordinate = [(float) $numeri[1], (float) $numeri[2]];
    }

    $sedi[] = ['html' => implode('', $row_output), 'coordinate' => $coordinate, 'nome' => $nomeRiga];
}

// Il blocco delle sedi si riconosce dall'etichetta del campo.
$eLuogo = in_array($label, ['Luoghi in cui viene erogato il servizio', 'Dove si trova', 'Sede', 'Sedi', 'Luogo', 'Luoghi'], true);

// Ogni mappa della pagina ha un id proprio: "mappaluogo" la prima (come nelle versioni
// precedenti), poi "mappaluogo-2", "mappaluogo-3"... anche fra campi diversi.
// Joomla puo' preparare lo stesso campo piu' volte nella stessa richiesta (una per ogni
// evento che legge i campi): la stessa sede riceve sempre lo stesso id, altrimenti la mappa
// stampata non sarebbe "mappaluogo".
$mappe                    = [];
$GLOBALS['jitMappeLuogo'] = $GLOBALS['jitMappeLuogo'] ?? [];
$elementoDelCampo         = (isset($item) && is_object($item) && isset($item->id)) ? (string) $item->id : '';

foreach ($sedi as $indice => $sede) {
    $sedi[$indice]['mappa'] = '';

    if (!$eLuogo || $sede['coordinate'] === null) {
        continue;
    }

    $chiaveMappa = $context . '|' . $elementoDelCampo . '|' . $field->id . '|' . $indice;

    if (!isset($GLOBALS['jitMappeLuogo'][$chiaveMappa])) {
        $numeroMappa                            = count($GLOBALS['jitMappeLuogo']) + 1;
        $GLOBALS['jitMappeLuogo'][$chiaveMappa] = 'mappaluogo' . ($numeroMappa > 1 ? '-' . $numeroMappa : '');
    }

    $idMappa                = $GLOBALS['jitMappeLuogo'][$chiaveMappa];
    $sedi[$indice]['mappa'] = $idMappa;
    $mappe[]                  = ['id' => $idMappa, 'lat' => $sede['coordinate'][0], 'lng' => $sede['coordinate'][1], 'nome' => $sede['nome']];
}

?>

<?php if (trim($result) != '') : ?>
    <?php if($label == 'Calendario tempi e scadenze' || $label == 'Date e Orari' ):?>
        <div class="calendar-vertical mb-5" data-element="service-calendar-list">
                <?php echo $result; ?>
        </div>
    <?php elseif ($eLuogo) : ?>
        <?php // Issue #20: un riquadro per sede, ciascuno con la sua mappa. ?>
        <?php foreach ($sedi as $indice => $sede) : ?>
        <div class="card card-bg rounded <?php echo $indice === array_key_last($sedi) ? 'mb-5' : 'mb-4'; ?>">
            <div class="card-body">
            <div class="row">
                <?php if ($sede['mappa'] !== '') : ?>
                <div class="col-lg-5 pe-0 pt-0">
                    <div id="<?php echo $sede['mappa']; ?>" class="mappaluogo"></div>
                </div>
                <div class="col-lg-7">
                <?php else : ?>
                <div class="col-12">
                <?php endif; ?>
                    <ul data-element="places" class="location-list mt-2">
                        <?php echo $sede['html']; ?>
                    </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if ($mappe) : ?>
        <script>
            (function () {
                <?php // JSON_HEX_*: nomi e numeri non possono chiudere lo script ne' uscire dalle stringhe. ?>
                var sedi = <?php echo json_encode($mappe, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

                sedi.forEach(function (sede) {
                    var mappa = L.map(sede.id, {scrollWheelZoom: false}).setView([sede.lat, sede.lng], 13);

                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(mappa);

                    var segnaposto = L.marker([sede.lat, sede.lng], {alt: sede.nome || 'Posizione della sede sulla mappa', keyboard: false}).addTo(mappa);

                    if (sede.nome) {
                        // Il nome entra come testo, non come HTML.
                        var etichetta = document.createElement('span');
                        etichetta.textContent = sede.nome;
                        segnaposto.bindPopup(etichetta);
                    }
                });
            })();
        </script>
        <?php endif; ?>
    <?php elseif($label == 'Allegati' || $label == 'Documenti'): ?> 
        <div class="row mb-5">
            <?php echo $resultdefault; ?>
        </div>
    <?php else : ?> 

        <?php echo $resultdefault; ?>
  
    <?php endif; ?>

<?php endif; ?>


