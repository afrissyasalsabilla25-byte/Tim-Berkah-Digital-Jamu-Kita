<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends ProductFormRequest
{
    /**
     * Unique validation rule ignoring the current product being updated.
     */
    protected function nameUniqueRule(): mixed
    {
        return Rule::unique('products', 'name')->ignore($this->route('product'));
    }
}
