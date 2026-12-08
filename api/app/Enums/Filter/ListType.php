<?php

namespace App\Enums\Filter;

enum ListType: string
{
    case ALL = 'all';
    case TREE = 'tree';
    case PAGINATION = 'pagination';
    case EXPORT_BATCH_ALL = 'export_batch_all';
    case EXPORT_BATCH_PAGINATION = 'export_batch_pagination';
}
