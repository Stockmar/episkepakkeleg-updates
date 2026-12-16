<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('mod_gamefacts');
$wa->useStyle('mod_gamefacts.style');

$facts = $params->get('facts', []);

if (is_object($facts)) {
    $facts = (array) $facts;
}
?>

<?php if (!empty($facts)) : ?>
<div class="mod-gamefacts">
    <?php foreach ($facts as $fact) : ?>
        <?php
        if (is_array($fact)) {
            $fact = (object) $fact;
        }

        $icon  = $fact->icon ?? '';
        $value = trim((string) ($fact->value ?? ''));
        $label = $fact->label ?? '';

        if (is_string($icon) && $icon !== '' && str_starts_with(trim($icon), '{')) {
            $decoded = json_decode($icon);

            if (json_last_error() === JSON_ERROR_NONE && !empty($decoded->imagefile)) {
                $icon = $decoded->imagefile;
            }
        }

        if (is_object($icon) && !empty($icon->imagefile)) {
            $icon = $icon->imagefile;
        }

        if (is_array($icon) && !empty($icon['imagefile'])) {
            $icon = $icon['imagefile'];
        }

        $contentClass = 'mod-gamefacts__content';

        if ($value === '') {
            $contentClass .= ' mod-gamefacts__content--label-only';
        }
        ?>

        <div class="mod-gamefacts__item">
            <div class="<?php echo $contentClass; ?>">

                <?php if (!empty($icon)) : ?>
                    <div class="mod-gamefacts__icon">
                        <img
                            src="<?php echo htmlspecialchars((string) $icon, ENT_QUOTES, 'UTF-8'); ?>"
                            alt=""
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                <?php endif; ?>

                <?php if ($value !== '') : ?>
                    <div class="mod-gamefacts__value">
                        <?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($label !== '') : ?>
                    <div class="mod-gamefacts__label">
                        <?php echo htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
