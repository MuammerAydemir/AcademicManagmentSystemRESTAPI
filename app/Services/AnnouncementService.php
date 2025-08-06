<?php

namespace App\Services;

use App\Models\Announcement;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\AnnouncementServiceInterface;

class AnnouncementService extends BaseService implements AnnouncementServiceInterface
{
    protected string $model=Announcement::class;
}