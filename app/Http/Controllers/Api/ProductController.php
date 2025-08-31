<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreProductRequest, UpdateProductRequest};
use App\Models\Product;


class ProductController extends Controller {
public function index(){ return Product::where('is_active',1)->orderBy('id','desc')->get(); }
public function store(StoreProductRequest $r){ return Product::create($r->validated()); }
public function show($id){ return Product::findOrFail($id); }
public function update(UpdateProductRequest $r, $id){ $p=Product::findOrFail($id); $p->update($r->validated()); return $p; }
public function destroy($id){ Product::findOrFail($id)->delete(); return ['deleted'=>true]; }
}