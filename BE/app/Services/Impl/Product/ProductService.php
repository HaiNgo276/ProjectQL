<?php
namespace App\Services\Impl\Product;

use App\Http\Resources\Product\ProductResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Product\ProductServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Product\ProductRepository;
use App\Enum\Common;

class ProductService extends BaseService implements ProductServiceInterface{

    protected $repository;
    protected $auth;

    protected $with = [];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'products';
    protected $cacheTags = ['products:collection'];
    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
        $this->auth = auth(Common::API);
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? ProductResource::collection($resource) : new ProductResource($resource);
    }

    public function prepareModelData(Request $request): self
    {
        return $this->initializeBasicData($request);
    }

    protected function initializeBasicData($request) : self {
        $fillable = $this->repository->getFillable();
        $this->modelData = $request->only($fillable);
        return $this;
    }

    protected function handleRelation(Request $request): self
    {
        $relationable = $this->repository->getRelationable();
        if (count($relationable)) {
            foreach ($relationable as $key => $relation) {
                if ($request->has($relation) && !is_null($request->{$relation})) {
                    $this->model->{$relation}()->sync($request->{$relation});
                }
            } 
        }
        $this->handleProductVariantRelation($request);
        return $this;
    }

    protected function handleProductVariantRelation(Request $request){
        if(!$request->has('product_variants') || !is_array($request->input('product_variants'))){
            return $this;
        }
        foreach($request->product_variants as $variantData){
            $variant = $this->model->product_variants()->create([
                ...$variantData,
                'price' => str_replace(['.',','], ['',''], $variantData['price']),
                'user_id' => $this->auth->user()->id
            ]);
            if(isset($variantData['attributes']) && is_array($variantData['attributes'])){
                $variant->attributes()->sync($variantData['attributes']);
            }
        }
    }

}