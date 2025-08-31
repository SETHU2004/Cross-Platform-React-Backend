<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;


class StoreOrderRequest extends FormRequest {
public function authorize(): bool { return true; }
public function rules(): array {
return [
'source' => 'required|in:mobile,web,pos',
'table_code' => 'nullable|string|max:30',
'items' => 'required|array|min:1',
'items.*.product_id' => 'required|integer|exists:products,id',
'items.*.quantity' => 'required|integer|min:1',
];
}
}