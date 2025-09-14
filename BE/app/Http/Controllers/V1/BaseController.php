<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


abstract class BaseController extends Controller {
    
    protected $service;

    public function __construct()
    {
        $this->service = $this->getService();
    }

    public abstract function getService();

    public function index(Request $request){
        $response = $this->service->paginate($request);
        return ApiResource::ok($response, 'success');
    }
    public function baseSave(Request $request, ?int $id = null) : JsonResponse{
       $response = $this->service->save($request, $id);
       return ApiResource::ok($response, 'success');
    }   

    public function destroy(int $id) : JsonResponse {
        $response = $this->service->delete($id);
        return ApiResource::message('Xoá bản ghi thành công');
    }

    public function show(int $id) : JsonResponse {
        $response = $this->service->show($id);
        return ApiResource::ok($response, 'success');
    }

    public function bulkDestroy(Request $request) : JsonResponse {
        $countRecord = count($request->ids);
        $response = $this->service->bulkDestroy($request);
        return ApiResource::message("Xoá ($countRecord) bản ghi thành công");
    }

    public function baseBulkSave(Request $request, string $action = '') : JsonResponse
    {
        
        $countRecord = count($request->data);
        $message =  $action === 'store' ? "Thêm mới ($countRecord) thành công"
                                        : "Cập nhật ($countRecord) thành công";
        $response = $this->service->bulkSave($request, $action);
        return ApiResource::message($message);
    }

    public function baseHandleRelation(Request $request, string $action = '') : JsonResponse {
        $response = $this->service->processRelation($request, $action);
        return ApiResource::message('Cập nhập thông tin thành công');
    }
}