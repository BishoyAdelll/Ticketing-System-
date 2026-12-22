<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{

    protected $guarded = [];

    protected $casts = [
        'product_categories_of_interest' => 'array',
        'requested_items' => 'array',
        'privacy_agreed' => 'boolean',
    ];

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            // رقم الهاتف يكون مطلوب فقط لو الـ interested قيمتها true
            'phone' => $this->interested ? 'required|string|max:50' : 'nullable|string|max:50',
            'category' => 'required|string',
            'property_type' => 'required|string',
            'district' => 'required|string',
            'area' => 'required|numeric|min:1',
            'budget' => 'required|numeric|min:0',
            'down_payment' => 'required|numeric|min:0',
            'installment_years' => 'required|integer|min:0',
            'interested' => 'boolean',
        ];
    }

}
