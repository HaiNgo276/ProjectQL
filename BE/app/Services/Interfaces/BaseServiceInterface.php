<?php
namespace App\Services\Interfaces;

use Illuminate\Http\Request;

interface BaseServiceInterface{
    public function getResource($resource, $type = 'model');
    public function paginate(Request $request);
    public function save(Request $request, ?int $id = null);
    public function delete(int $id);
    public function show(int $id);
    public function bulkDestroy(Request $request);
    public function bulkSave(Request $request, string $action = '');
    public function processRelation(Request $request, string $action = '');
    public function findByField(string $field = '', mixed $value = '');
}