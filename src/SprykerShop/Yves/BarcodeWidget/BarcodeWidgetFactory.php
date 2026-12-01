<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\BarcodeWidget;

use Spryker\Yves\Kernel\AbstractFactory;
use SprykerShop\Yves\BarcodeWidget\Dependency\Service\BarcodeWidgetToBarcodeServiceInterface;

/**
 * @deprecated Use {@link \SprykerShop\Yves\ProductBarcodeWidget\Widget\ProductBarcodeWidget} for SKU barcodes or {@link \Spryker\Service\Barcode\BarcodeServiceInterface} directly instead.
 */
class BarcodeWidgetFactory extends AbstractFactory
{
    public function getBarcodeService(): BarcodeWidgetToBarcodeServiceInterface
    {
        return $this->getProvidedDependency(BarcodeWidgetDependencyProvider::SERVICE_BARCODE);
    }
}
