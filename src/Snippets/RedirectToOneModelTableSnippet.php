<?php

namespace Gems\Snippets;

use Zalt\Model\Bridge\BridgeAbstract;
use Zalt\Model\Bridge\BridgeInterface;
use Zalt\Model\Data\DataReaderInterface;
use Zalt\Snippets\ModelBridge\TableBridgeAbstract;

class RedirectToOneModelTableSnippet extends ModelTableSnippet
{
    protected ?int $totalItems = null;

    public function getRedirectRoute(): ?string
    {
        if ($this->totalItems === 1) {
            $model = $this->getModel();
            $keys = $model->getMetaModel()->getKeys();
            $params = array_intersect_key($model->loadFirst(null, null, $keys), $keys);
            $route = $this->menuHelper->getRelatedRoute('show');
            return $this->menuHelper->getRouteUrl($route, $params);
        }
        return null;
    }


    /**
     * Update ensureRepeater to use the total count already calculated in hasHtmlOutput
     *
     * @param BridgeInterface $bridge
     * @param DataReaderInterface $dataModel
     * @return void
     */
    protected function ensureRepeater(BridgeInterface $bridge, DataReaderInterface $dataModel)
    {
        if (! $bridge->hasRepeater()) {
            if ($this->browse) {
                $items  = $this->getPageItems();
                $page   = $this->getPageNumber();

                $bridge->setRepeater($dataModel->loadPage($page, $items));
                if ($bridge instanceof TableBridgeAbstract) {
                    $this->addPaginator($bridge->getTable(), $this->totalItems ?? self::NO_COUNT_ITEMS, $page, $items);
                }
            } elseif ($this->bridgeMode === BridgeInterface::MODE_LAZY) {
                $bridge->setRepeater($dataModel->loadRepeatable());
            } elseif ($this->bridgeMode === BridgeInterface::MODE_SINGLE_ROW && $bridge instanceof BridgeAbstract) {
                $bridge->setRow($dataModel->loadFirst());
            } else {
                $bridge->setRepeater($dataModel->load());
            }
        }
    }

    public function hasHtmlOutput(): bool
    {
        if (!$this->showTotal) {
            return true;
        }
        $model = $this->getModel();
        $this->totalItems = $model->loadCount();
        if ($this->totalItems === 1) {
            return false;
        }
        return true;
    }
}