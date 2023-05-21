<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use DateTime;
class Product extends Model
{
    public $quantity=1;
    use HasFactory,Translatable,SoftDeletes;
    protected $translatedAttributes=['name','description'];
    protected $hidden = ['translations' ,'updated_at'];
    protected $table='products';
    protected $appends = ['has_offer','offer_price','start_date','end_date'];
    public function scopeFilter($query)
    {
        if (request()->has('name')) {
            if (request()->get('name') != null)
                $query->where(function ($q) {
                    $q->whereTranslationLike('name', '%' . request()->get('name') . '%');
                });
        }
        
        if (request()->has('id')) {
            if (request()->get('id') != null)
                $query->where(function ($q) {
                    $q->whereTranslationLike('id', '%' . request()->get('id') . '%');
                });
        }

    }
    public function category()
    {
        return $this->belongsTo(
            Category::class, 
            'category_id', 
            'id'
        );
    }
    
    public function user()
    {
        return $this->belongsTo(
            User::class, 
            'user_id', 
            'id' 
        );
    }
    
    public function getImageAttribute($image)
    {
        return !is_null($image) ? url('uploads/images/products/' . $image) : url('uploads/images/d.jpg');
    }
    public function images()
    {
        return $this->morphMany(ProductImage::class, 'object', 'object_type', 'object_id', 'id');
    }
    public function sizesForColor($colorId)
   {
    return $this->hasManyThrough(Size::class, ProductColorSize::class, 'product_id', 'id', 'id', 'size_id')
                ->where('color_id', $colorId)
                  ->get();
   }
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_color_sizes')
                    ->withPivot(['quantity'])
                    ->withTimestamps();
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_color_sizes')
                    ->withPivot(['quantity'])
                    ->withTimestamps();
    }
    public function brand(){
        return $this->belongsTo(Brand::class);
    }
    public function offers()
    {
        return $this->hasMany(ProductOffer::class, 'product_id', 'id');
    }
    public function getHasOfferAttribute()
    {
        $currentDate = Carbon::now()->format('Y-m-d H:i:s');
       

        if ( $this->offers()->count() > 0){
            $start_date = $this->offers()->first()->start_date;
            $startDate = new DateTime($start_date);
            $end_date = $this->offers()->first()->end_date;
            $formattedStartDate = $startDate->format('Y-m-d H:i:s');
            $endDate = new DateTime($end_date);
            $formattedEndDate = $endDate->format('Y-m-d H:i:s');
            if ($currentDate >= $formattedStartDate && $currentDate <= $formattedEndDate)
           
            return true;
           
        }
        
        else
        return false;
    }

    public function getDiscountAttribute()
    {
        if ($this->offers()->count() > 0) {
            return $this->offers()->first()->discount;
        }
        return null;
    }
    public function getOfferPriceAttribute()
    {
        if ($this->offers()->count() > 0) {
            return $this->price - $this->offers()->first()->discount;
        }
        return null;
    }
    public function getStartDateAttribute()
    {
        if ($this->offers()->count() > 0) {
            return $this->offers()->first()->start_date;

        }
        return null;

    }
    public function getEndDateAttribute()
    {
        if ($this->offers()->count() > 0) {
            return $this->offers()->first()->end_date;

        }
        return null;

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
