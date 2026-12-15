<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('mod_herodice');
$wa->useStyle('mod_herodice.style');
$wa->useScript('mod_herodice.script');

$heading      = $params->get('heading', 'Prøv et helteslag');
$intro        = $params->get('intro', 'Slå en d10 og se, hvad der sker i heltetabellen.');
$buttonText   = $params->get('button_text', 'Slå d10');
$showModifier = (bool) $params->get('show_modifier', 1);
$modifierMin  = (int) $params->get('modifier_min', -5);
$modifierMax  = (int) $params->get('modifier_max', 5);
$showTable    = (bool) $params->get('show_table', 1);

if ($modifierMin > $modifierMax) {
    [$modifierMin, $modifierMax] = [$modifierMax, $modifierMin];
}

$normaliseMedia = static function ($media) {
    if (is_string($media) && $media !== '' && str_starts_with(trim($media), '{')) {
        $decoded = json_decode($media);

        if (json_last_error() === JSON_ERROR_NONE && !empty($decoded->imagefile)) {
            return $decoded->imagefile;
        }
    }

    if (is_object($media) && !empty($media->imagefile)) {
        return $media->imagefile;
    }

    if (is_array($media) && !empty($media['imagefile'])) {
        return $media['imagefile'];
    }

    return is_string($media) ? $media : '';
};

$diceImage = $normaliseMedia($params->get('dice_image', ''));

$results = [
    [
        'key'   => 'critical-fumble',
        'range' => '< 1',
        'min'   => null,
        'max'   => 0,
        'title' => $params->get('result_title_critical_fumble', 'Kritisk Fumble'),
        'text'  => $params->get('result_text_critical_fumble', 'Du mister <strong>1d4+1 loot</strong>. Den første loot gives til spilleren til højre, den næste til spilleren to pladser til højre osv. Du mister desuden <strong>alle dine heltekort</strong> og må ikke trække nye i denne runde.'),
        'image' => $normaliseMedia($params->get('result_image_critical_fumble', '')),
    ],
    [
        'key'   => 'fumble',
        'range' => '1–2',
        'min'   => 1,
        'max'   => 2,
        'title' => $params->get('result_title_fumble', 'Fumble'),
        'text'  => $params->get('result_text_fumble', 'Du mister <strong>1 loot</strong> til spilleren til højre.'),
        'image' => $normaliseMedia($params->get('result_image_fumble', '')),
    ],
    [
        'key'   => 'boring',
        'range' => '3–4',
        'min'   => 3,
        'max'   => 4,
        'title' => $params->get('result_title_boring', 'Du er kedelig'),
        'text'  => $params->get('result_text_boring', 'Der sker ingenting.'),
        'image' => $normaliseMedia($params->get('result_image_boring', '')),
    ],
    [
        'key'   => 'tavern',
        'range' => '5–6',
        'min'   => 5,
        'max'   => 6,
        'title' => $params->get('result_title_tavern', 'Samling på kroen'),
        'text'  => $params->get('result_text_tavern', '<strong>Fælles skål!</strong>'),
        'image' => $normaliseMedia($params->get('result_image_tavern', '')),
    ],
    [
        'key'   => 'market',
        'range' => '7',
        'min'   => 7,
        'max'   => 7,
        'title' => $params->get('result_title_market', 'Besøg markedspladsen'),
        'text'  => $params->get('result_text_market', 'Byt <strong>1 loot</strong> med en valgfri spiller. Har du ingen loot, kan du ikke foretage byttet. Træk derefter <strong>1 BONUS-heltekort</strong>.'),
        'image' => $normaliseMedia($params->get('result_image_market', '')),
    ],
    [
        'key'   => 'good',
        'range' => '8–9',
        'min'   => 8,
        'max'   => 9,
        'title' => $params->get('result_title_good', 'Flot slag'),
        'text'  => $params->get('result_text_good', 'Du tager <strong>1 loot</strong> fra en valgfri spiller.'),
        'image' => $normaliseMedia($params->get('result_image_good', '')),
    ],
    [
        'key'   => 'critical',
        'range' => '10',
        'min'   => 10,
        'max'   => 10,
        'title' => $params->get('result_title_critical', 'Kritisk slag'),
        'text'  => $params->get('result_text_critical', 'Du tager <strong>1 loot</strong> fra en valgfri spiller, aktiverer din <strong>helts evne</strong> og trækker <strong>2 BONUS-heltekort</strong>.'),
        'image' => $normaliseMedia($params->get('result_image_critical', '')),
    ],
    [
        'key'   => 'epic',
        'range' => '11+',
        'min'   => 11,
        'max'   => null,
        'title' => $params->get('result_title_epic', 'Episk kritisk slag'),
        'text'  => $params->get('result_text_epic', 'Du tager <strong>2 tilfældige loot</strong>, aktiverer din <strong>helts evne</strong>, trækker <strong>2 BONUS-heltekort</strong> og slår d10 én gang til. Derefter <strong>kasserer du alle dine heltekort</strong> – både bonus- og negative kort.'),
        'image' => $normaliseMedia($params->get('result_image_epic', '')),
    ],
];
?>

<div
    class="hero-dice"
    id="hero-dice-<?php echo (int) $module->id; ?>"
    data-modifier-min="<?php echo $modifierMin; ?>"
    data-modifier-max="<?php echo $modifierMax; ?>"
>
    <div class="hero-dice__intro">
        <?php if ($heading !== '') : ?>
            <h2 class="hero-dice__heading"><?php echo htmlspecialchars($heading, ENT_QUOTES, 'UTF-8'); ?></h2>
        <?php endif; ?>

        <?php if ($intro !== '') : ?>
            <div class="hero-dice__lead"><?php echo $intro; ?></div>
        <?php endif; ?>
    </div>

    <div class="hero-dice__play-area">
        <div class="hero-dice__left">
            <div class="hero-dice__roller-panel">
<div class="hero-dice__dice-stage">
                    <?php if ($diceImage !== '') : ?>
                        <img
                            class="hero-dice__dice-image"
                            src="<?php echo htmlspecialchars($diceImage, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="d10"
                        >
                    <?php else : ?>
                        <div class="hero-dice__die" aria-hidden="true"></div>
                    <?php endif; ?>

                    <span class="hero-dice__die-number" role="img" aria-label="10"></span>
                </div>

                <div class="hero-dice__formula hero-dice__formula--mobile" aria-label="Slagberegning">
                    <div class="hero-dice__formula-box">
                        <span class="hero-dice__formula-label">Slag</span>
                        <strong class="hero-dice__raw-roll">–</strong>
                    </div>

                    <span class="hero-dice__operator">+</span>

                    <div class="hero-dice__formula-box">
                        <span class="hero-dice__formula-label">Bonus</span>
                        <strong class="hero-dice__modifier-result">+0</strong>
                    </div>

                    <span class="hero-dice__operator">=</span>

                    <div class="hero-dice__formula-box">
                        <span class="hero-dice__formula-label">Resultat</span>
                        <strong class="hero-dice__total">–</strong>
                    </div>
                </div>

<?php if ($showModifier) : ?>
                    <div class="hero-dice__modifier-block">
                        <div class="hero-dice__modifier-title">Bonus</div>

                        <div class="hero-dice__modifier-control">
                            <button
                                class="hero-dice__modifier-button hero-dice__modifier-button--minus"
                                type="button"
                                aria-label="Sænk modifikator"
                            >−</button>

                            <input
                                class="hero-dice__modifier-input"
                                type="number"
                                min="<?php echo $modifierMin; ?>"
                                max="<?php echo $modifierMax; ?>"
                                value="0"
                                step="1"
                                readonly
                                aria-label="Modifikator"
                            >

                            <button
                                class="hero-dice__modifier-button hero-dice__modifier-button--plus"
                                type="button"
                                aria-label="Hæv modifikator"
                            >+</button>
                        </div>
                    </div>
                <?php else : ?>
                    <input class="hero-dice__modifier-input" type="hidden" value="0">
                <?php endif; ?>

                <button class="hero-dice__roll-button" type="button">
                    <span class="hero-dice__roll-button-art" aria-hidden="true"></span>
                    <span class="hero-dice__roll-button-label">
                        <?php echo htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </button>

                <button class="hero-dice__reset-button" type="button">
                    <span aria-hidden="true">↻</span>
                    Nulstil
                </button>
</div>
        </div>

        <div class="hero-dice__right">
            <div class="hero-dice__result is-empty" aria-live="polite">
                <div class="hero-dice__result-bg" aria-hidden="true"></div>

                <div class="hero-dice__result-inner">
                    <div class="hero-dice__result-placeholder">
                        Slå terningen for at se resultatet
                    </div>

                    <div class="hero-dice__result-content">
                    <div class="hero-dice__formula">
                        <div class="hero-dice__formula-box">
                            <span class="hero-dice__formula-label">Slag</span>
                            <strong class="hero-dice__raw-roll">–</strong>
                        </div>

                        <span class="hero-dice__operator">+</span>

                        <div class="hero-dice__formula-box">
                            <span class="hero-dice__formula-label">Bonus</span>
                            <strong class="hero-dice__modifier-result">+0</strong>
                        </div>

                        <span class="hero-dice__operator">=</span>

                        <div class="hero-dice__formula-box">
                            <span class="hero-dice__formula-label">Resultat</span>
                            <strong class="hero-dice__total">–</strong>
                        </div>
                    </div>
<div class="hero-dice__result-stage">
                        <div class="hero-dice__result-copy">
                            <h3 class="hero-dice__result-title"></h3>
                            <div class="hero-dice__result-text"></div>
                        </div>

                        <div class="hero-dice__result-image-wrap">
                            <img class="hero-dice__result-image" src="" alt="" hidden>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        class="<?php echo $showTable ? 'hero-dice__table' : 'hero-dice__rules-source'; ?>"
        <?php echo $showTable ? '' : 'hidden'; ?>
    >
        <?php foreach ($results as $result) : ?>
            <article
                class="hero-dice__row"
                data-key="<?php echo htmlspecialchars($result['key'], ENT_QUOTES, 'UTF-8'); ?>"
                data-image="<?php echo htmlspecialchars($result['image'], ENT_QUOTES, 'UTF-8'); ?>"
                <?php if ($result['min'] !== null) : ?>data-min="<?php echo (int) $result['min']; ?>"<?php endif; ?>
                <?php if ($result['max'] !== null) : ?>data-max="<?php echo (int) $result['max']; ?>"<?php endif; ?>
            >
                <div class="hero-dice__range"><?php echo htmlspecialchars($result['range'], ENT_QUOTES, 'UTF-8'); ?></div>

                <div class="hero-dice__rule">
                    <h3><?php echo htmlspecialchars($result['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <div class="hero-dice__rule-text"><?php echo $result['text']; ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>
