<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\AnnouncementRequests\StoreAnnouncementRequest;
use App\Http\Requests\AnnouncementRequests\UpdateAnnouncementRequest;
use App\Services\AnnouncementService;
use Illuminate\Http\Request;

class AnnouncementController extends AbstractCrudController
{
    public function __construct(AnnouncementService $announcementService)
    {
        parent::__construct($announcementService);
    }
    public function store(StoreAnnouncementRequest $request)
    {
        $announcement = $this->service->createObj($request->validated());
        return $this->success($announcement, 'Request completed successfully.', 201);
    }
    public function update(UpdateAnnouncementRequest $request, $id)
    {
        $announcement = $this->service->updateObj($id, $request->validated());
        return $this->success($announcement, 'Request completed successfully.', 200);
    }
}
