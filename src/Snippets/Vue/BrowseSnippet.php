<?php

namespace Gems\Snippets\Vue;

use Gems\Layout\LayoutSettings;
use Gems\Locale\Locale;
use Gems\Menu\MenuSnippetHelper;
use Mezzio\Helper\UrlHelper;
use Zalt\Base\RequestInfo;
use Zalt\Base\TranslatorInterface;
use Zalt\SnippetsLoader\SnippetOptions;

class BrowseSnippet extends VueSnippetAbstract
{
    /**
     * True when the form should edit a new model item.
     *
     * @var boolean
     */
    protected bool $createData = false;

    protected string $dataEndpoint;

    protected string $dataResource;

    protected ?array $endButtons = null;

    protected array $headers;

    protected int|null $perPage = null;

    protected array $rowClasses = [];

    protected array $searchStructure = [];

    protected array $structure = [];

    protected ?array $startButtons = null;

    protected string $tag = 'data-table';

    public function __construct(
        SnippetOptions $snippetOptions,
        RequestInfo $requestInfo,
        LayoutSettings $layoutSettings,
        Locale $locale,
        MenuSnippetHelper $menuSnippetHelper,
        UrlHelper $urlHelper,
        array $config,
        protected readonly TranslatorInterface $translator,
    ) {
        parent::__construct(
            $snippetOptions,
            $requestInfo,
            $layoutSettings,
            $locale,
            $menuSnippetHelper,
            $urlHelper,
            $config
        );
    }

    protected function getAttributes(): array
    {
        $attributes = parent::getAttributes();
        $attributes['resource'] = $this->getDataResource();
        $attributes['endpoint'] = $this->getDataEndpoint();
        $attributes[':headers'] = $this->getHeaders();
        $attributes[':search-structure'] = $this->getSearchStructure();
        $attributes[':structure'] = $this->getStructure();
        if (isset($this->perPage)) {
            $attributes[':per-page'] = $this->perPage;
        }
        if (isset($this->rowClasses)) {
            $attributes[':row-classes'] = json_encode($this->rowClasses);
        }

        return $attributes;
    }

    protected function getDataEndpoint(): string
    {
        return $this->dataEndpoint;
    }

    protected function getDataResource(): string
    {
        return $this->dataResource;
    }

    protected function getHeaders(): string
    {
        $headers = $this->headers;
        if ($startButtons = $this->getStartButtons()) {
            array_unshift($headers, $startButtons);
        }
        if ($endButtons = $this->getEndButtons()) {
           $headers[] = $endButtons;
        }

        return json_encode(array_values($headers));
    }

    protected function getSearchStructure(): ?string
    {
        if (count($this->searchStructure) === 0) {
            return null;
        }
        return json_encode(array_values($this->searchStructure));
    }

    protected function getStructure(): ?string
    {
        if (count($this->structure) === 0) {
            return null;
        }
        return json_encode($this->structure);
    }

    protected function getStartButtons(): array
    {
        $base = [
            'valueComponent' => 'Buttons',
            'links' => []
        ];

        if ($this->startButtons !== null) {
            $base['links'] = $this->startButtons;
            return $base;
        }

        $showUrl = $this->menuSnippetHelper->getRelatedRouteUrlTemplate('show');

        if ($showUrl === null) {
            return [];
        }
        $base['links'][] = [
            'url' => $showUrl,
            'hideNull' => true,
            'label' => $this->translator->_('Show'),
        ];
        return $base;
    }

    protected function getEndButtons(): array
    {
        $base = [
            'valueComponent' => 'Buttons',
            'links' => []
        ];

        if ($this->endButtons !== null) {
            $base['links'] = $this->endButtons;
            return $base;
        }

        $editUrl = $this->menuSnippetHelper->getRelatedRouteUrlTemplate('edit');

        if ($editUrl === null) {
            return [];
        }
        $base['links'][] = [
            'url' => $editUrl,
            'hideNull' => true,
            'label' => $this->translator->_('Edit'),
        ];
        return $base;
    }
}