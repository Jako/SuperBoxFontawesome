<?php
/**
 * Resolve the outdated FontAwesome URL
 *
 * Settings are not overwritten during an upgrade, so sites installed with a
 * version before 2.0.2 still use the fa-4 branch, which does not exist anymore.
 *
 * @package superboxfontawesome
 * @subpackage build
 *
 * @var array $options
 * @var xPDOTransport $transport
 */

/** @var modX $modx */
$modx = $transport->xpdo;

$oldUrl = 'https://raw.githubusercontent.com/FortAwesome/Font-Awesome/fa-4/scss/_icons.scss';
$newUrl = 'https://raw.githubusercontent.com/FortAwesome/Font-Awesome/4.x/scss/_icons.scss';

switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        /** @var modSystemSetting $setting */
        $setting = $modx->getObject('modSystemSetting', ['key' => 'superboxfontawesome.fontawesomeUrl']);
        if ($setting && trim($setting->get('value')) === $oldUrl) {
            $setting->set('value', $newUrl);
            $setting->save();
        }
        break;
}

return true;
