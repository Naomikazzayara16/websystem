<?php

namespace App\Imports;

use App\Models\ParameterDetail;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        //START CATEGORY
        $category = ParameterDetail::where('value1', $row['category'])->first();

        if($category == null){
            
            $order_number = ParameterDetail::where('parameter_master_id', config('constant.product_category_master'))->orderByDesc('order_number')->first();

            $category = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => config('constant.product_category_master'),
                'value1' => $row['category']
            ]);
        }
        //END CATEGORY

        return new Product([
            'code' => $row['code'],
            'product_name' => $row['name'],
            'category_product_id' => $category->id,
            'basic_price' => $row['basic_price'],
            'advance_price' => $row['advance_price'],
            'enterprise_price' => $row['enterprise_price'],
            'description' => $row['description']
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'required | unique:products,code',
            'name' => 'required | string',
            'category'=> 'required'
        ];
    }
}
