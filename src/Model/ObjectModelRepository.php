<?php

namespace Gems\Model;

use Psr\Container\ContainerInterface;
use Zalt\Base\TranslatorInterface;
use Zalt\Loader\ProjectOverloader;
use Zalt\Model\Data\FullDataInterface;
use Zalt\Model\Mapping\Naming\NamingStrategyInterface;
use Zalt\Model\MetaModelLoader;
use Zalt\Model\Sql\SqlRunnerInterface;

class ObjectModelRepository extends \Zalt\Model\ObjectModelRepository
{
    public function __construct(
        private readonly MetaModelLoader $metaModelLoader,
        SqlRunnerInterface $sqlRunner,
        ContainerInterface $container,
        TranslatorInterface $translator,
        ProjectOverloader $projectOverloader,
        ?NamingStrategyInterface $namingStrategy = null
    ) {
        parent::__construct($metaModelLoader, $sqlRunner, $container, $translator, $projectOverloader, $namingStrategy);
    }

    public function createModel(string $className, array $groups = []): FullDataInterface
    {
        $model = parent::createModel($className, $groups);
        $metaModel = $model->getMetaModel();
        $prefix = $metaModel->getMeta('prefix');
        if ($prefix && $this->metaModelLoader instanceof \Gems\Model\MetaModelLoader) {
            $this->metaModelLoader->setChangeFields($metaModel, $prefix, false);
        }

        $aliases = $metaModel->getCol('alias_of');
        foreach($aliases as $apiName => $columnName) {
            $metaModel->set($columnName, [
                'apiName' => $apiName,
                'allow_api_load' => true,
            ]);
            $metaModel->set($apiName, [
                'allow_api_load' => true,
            ]);
        }

        return $model;
    }
}