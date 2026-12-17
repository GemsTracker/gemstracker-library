<?php

namespace Gems\SnippetsActions\Vue;

use Gems\Snippets\Generic\MenuContentTitleSnippet;
use Gems\Snippets\Generic\CurrentButtonRowSnippet;
use Gems\Snippets\Vue\BrowseSnippet;
use Gems\SnippetsActions\ButtonRowActiontrait;
use Gems\SnippetsActions\ContentTitleActionTrait;
use Zalt\SnippetsActions\AbstractAction;

class BrowseAction extends AbstractAction
{
    use ButtonRowActiontrait;
    use ContentTitleActionTrait;

    protected array $_snippets = [
        BrowseSnippet::class,
    ];

    protected array $_startSnippets = [
        MenuContentTitleSnippet::class,
    ];

    protected array $_stopSnippets = [
        CurrentButtonRowSnippet::class,
    ];

    public string $dataEndpoint;

    public string $dataResource;

    protected ?array $endButtons = null;

    public array $headers = [];

    public int|null $perPage = null;

    public array $rowClasses = [];

    public array $searchStructure = [];

    public array $structure = [];

    protected ?array $startButtons = null;

    public string $tag;

    public array $vueOptions = [];

    public function getSnippetClasses() : array
    {
        return array_merge(
            $this->_startSnippets,
            parent::getSnippetClasses(),
            $this->_stopSnippets
        );
    }
}