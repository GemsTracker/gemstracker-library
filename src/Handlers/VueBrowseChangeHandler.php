<?php

namespace Gems\Handlers;

use Gems\Api\Model\ModelApiHelper;
use Gems\Exception;
use Gems\Model\ModelGroup;
use Gems\SnippetsActions\Browse\BrowseFilteredAction;
use Gems\SnippetsActions\Delete\DeleteAction;
use Gems\SnippetsActions\Export\ExportAction;
use Gems\SnippetsActions\Show\ShowAction;
use Gems\SnippetsActions\Vue\BrowseAction;
use Gems\SnippetsActions\Vue\CreateAction;
use Gems\SnippetsActions\Vue\EditAction;
use Mezzio\Router\RouteResult;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Zalt\Base\TranslatorInterface;
use Zalt\Model\Data\DataReaderInterface;
use Zalt\Model\MetaModellerInterface;
use Zalt\Model\MetaModelLoader;
use Zalt\Model\ObjectModelRepository;
use Zalt\SnippetsActions\SnippetActionInterface;
use Zalt\SnippetsLoader\SnippetResponderInterface;

class VueBrowseChangeHandler extends BrowseChangeHandler
{
    public static $actions = [
        'autofilter' => BrowseFilteredAction::class,
        'index'      => BrowseAction::class,
        'create'     => CreateAction::class,
        'show'       => ShowAction::class,
        'edit'       => EditAction::class,
        'export'     => ExportAction::class,
        'delete'     => DeleteAction::class,
    ];

    protected string $dataEndpoint;

    protected string|null $dataResource = null;

    protected ?DataReaderInterface $model = null;

    public static ?string $modelClass = null;

    public static ?string $modelType = 'object';

    protected array $routeOptions = [];

    public function __construct(
        SnippetResponderInterface $responder,
        MetaModelLoader $metaModelLoader,
        TranslatorInterface $translate,
        CacheItemPoolInterface $cache,
        protected readonly ObjectModelRepository $objectModelRepository,
        protected readonly ContainerInterface $container,
        protected readonly ModelApiHelper $modelApiHelper,
    ) {
        parent::__construct($responder, $metaModelLoader, $translate, $cache);
    }

    protected function getModel(SnippetActionInterface $action): MetaModellerInterface
    {
        if (isset($this->model)) {
            return $this->model;
        }
        if (isset($this->routeOptions['model'])) {
            static::$modelClass = $this->routeOptions['model'];
        }

        if (static::$modelType === 'object') {
            // TODO: Add groups based on action
            $this->model = $this->objectModelRepository->createModel(
                static::$modelClass,
                ModelGroup::ACTION_GROUPS[$this->requestInfo->getCurrentAction()] ?? []);
            return $this->model;
        }

        if ($this->container->has(static::$modelClass)) {
            $this->model = $this->container->get(static::$modelClass);
            return $this->model;
        }

        throw new Exception('No valid model could be created');
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var RouteResult $routeResult */
        $routeResult = $request->getAttribute(RouteResult::class);
        $route = $routeResult->getMatchedRoute();
        if ($route) {
            $this->routeOptions = $route->getOptions();
            $routeParts = explode('.', $route->getName());
            $this->dataEndpoint = join('/', array_slice($routeParts, 0, -1));
        }
        return parent::handle($request);
    }

    public function prepareAction(SnippetActionInterface $action): void
    {
        parent::prepareAction($action);

        if ($action instanceof CreateAction || $action instanceof BrowseAction) {
            $action->dataEndpoint = $this->dataEndpoint;
            if ($this->dataResource !== null) {
                $action->dataResource = $this->dataResource;
            } else {
                $model = $this->getModel($action);
                $action->dataResource = $model->getName();
            }
            $this->addStructure($action);
            if ($action instanceof BrowseAction) {
                $this->addTableHeaders($action);
                $this->addSearchStructure($action);
            }
            if ($action instanceof CreateAction) {
                $action->afterSaveAction = 'show';
            }
        }
    }

    protected function addSearchStructure(BrowseAction $action): void
    {
        $action->searchStructure = [
            'search' => [
                'name' => 'search',
                'label' => $this->_('Search'),
                'elementOptions' => [
                    'enterAction' => true,
                ],
            ],
        ];
    }

    public function addStructure(CreateAction|BrowseAction $action): void
    {
        $action->structure = $this->modelApiHelper->getStructure($this->getModel($action)->getMetaModel(), true, true);
    }

    public function addTableHeaders(BrowseAction $action): void
    {
        $action->headers = array_keys(array_filter($action->structure, function ($structureRow) {
            return isset($structureRow['label']);
        }));
    }
}