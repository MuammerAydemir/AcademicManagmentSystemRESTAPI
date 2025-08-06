<?php
namespace App\Http\Controllers;


abstract class AbstractCrudController extends Controller
{
    protected $service;  

    public function __construct($service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $items = $this->service->findAllObj();
       if ($items->isEmpty()) {
            return $this->error('Items Not found!', 404);
        }
       return $this->success($items, 'Request completed successfully.');
    }
   
    public function show($id)
    {
        $item = $this->service->findObjByID($id);
        return $this->success($item, 'Request completed successfully.');
    }

    public function destroy($id)
    {
        $this->service->deleteObj($id);
        return $this->success(null, 'Item deleted successfully.');
    }
}
