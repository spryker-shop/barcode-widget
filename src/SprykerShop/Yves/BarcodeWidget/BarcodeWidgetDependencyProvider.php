<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\BarcodeWidget;

use Spryker\Yves\Kernel\AbstractBundleDependencyProvider;
use Spryker\Yves\Kernel\Container;
use SprykerShop\Yves\BarcodeWidget\Dependency\Service\BarcodeWidgetToBarcodeServiceBridge;

/**
 * @deprecated Use {@link \SprykerShop\Yves\ProductBarcodeWidget\Widget\ProductBarcodeWidget} for SKU barcodes or {@link \Spryker\Service\Barcode\BarcodeServiceInterface} directly instead.
 */
class BarcodeWidgetDependencyProvider extends AbstractBundleDependencyProvider
{
    public const string SERVICE_BARCODE = 'SERVICE_BARCODE';

    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);

        $container = $this->addBarcodeService($container);

        return $container;
    }

    protected function addBarcodeService(Container $container): Container
    {
        $container->set(static::SERVICE_BARCODE, function (Container $container) {
            return new BarcodeWidgetToBarcodeServiceBridge(
                $container->getLocator()->barcode()->service(),
            );
        });

        return $container;
    }
}
