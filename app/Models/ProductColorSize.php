<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductColorSize extends Model
{
    use HasFactory;
    protected $table='product_color_sizes';
    public function products()
  {
    return $this->belongsToMany(
         Product::class,
         'product_id'
     );
   }
   public function size(){
    return $this->belongsto(Size::class ,'size_id','id');
}
public function color(){
    return $this->belongsto(Color::class ,'color_id','id');
}
public function quantityForColorAndSize($color_id, $size_id)
{
    $color = $this->colors()->find($color_id);
    $size = $this->sizes()->find($size_id);
    
    if (!$color || !$size) {
        return 0;
    }
    
    $pivot = $color->pivot;
    $quantity = $pivot->where('size_id', $size_id)->value('quantity');
    
    return $quantity ?? 0;
}
}
