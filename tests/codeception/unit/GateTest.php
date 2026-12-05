<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace euro_office\unit;

use euro_office\EuroOfficeTestCase;
use humhub\components\gates\GateManager;
use humhub\components\gates\RequestClass;
use humhub\modules\user\components\MaintenanceModeGate;
use Yii;

class GateTest extends EuroOfficeTestCase
{
    protected function _after()
    {
        Yii::$app->settings->delete(MaintenanceModeGate::SETTING_MAINTENANCE_MODE);
        parent::_after();
    }

    public function testDocumentServerCallbacksPassTheMaintenanceMode(): void
    {
        Yii::$app->settings->set(MaintenanceModeGate::SETTING_MAINTENANCE_MODE, true);
        $this->logout();

        $manager = new GateManager();

        // The document server fetches and saves files without a session
        $this->assertNull($manager->findOpenGate(RequestClass::FullPage, 'euro-office/callback/download'));
        $this->assertNull($manager->findOpenGate(RequestClass::FullPage, 'euro-office/callback/track'));

        // Everything else stays behind the maintenance mode, the editor page included
        $this->assertInstanceOf(MaintenanceModeGate::class, $manager->findOpenGate(RequestClass::FullPage, 'euro-office/open/index'));
        $this->assertInstanceOf(MaintenanceModeGate::class, $manager->findOpenGate(RequestClass::FullPage, 'dashboard/dashboard'));
    }
}
