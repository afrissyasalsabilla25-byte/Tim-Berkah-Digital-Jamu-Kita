<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class StoreProductRequest extends ProductFormRequest
{
    /**
     * Unique validation rule for creating a new product.
     */
    protected function nameUniqueRule(): mixed
    {
        return Rule::unique('products', 'name');
    }
}
