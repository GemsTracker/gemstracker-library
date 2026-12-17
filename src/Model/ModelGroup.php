<?php

namespace Gems\Model;

class ModelGroup
{
    public const API = 'api';
    public const BROWSE = 'browse';

    public const CREATEEDIT = 'form';

    public const CREATE = 'create';
    public const EDIT = 'edit';

    public const FORM = 'form';

    public const SHOW = 'show';

    public const ACTION_GROUPS = [
        'index'         => [self::BROWSE],
        'autofilter'    => [self::BROWSE],
        'show'          => [self::SHOW],
        'delete'        => [self::SHOW],
        'create'        => [self::FORM, self::CREATE],
        'edit'          => [self::FORM, self::EDIT],
        'api'           => [self::API],
    ];

}