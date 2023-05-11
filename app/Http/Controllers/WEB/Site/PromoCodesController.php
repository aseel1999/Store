<?php

namespace App\Http\Controllers\WEB\Site;
use App\Models\Setting;
use App\Models\PromoCode;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Carbon;
use App\Models\Cart;
use App\Models\Country;
use App\Models\Coupon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Image;
use App\Models\Language;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class PromoCodesController extends Controller
{
    public function __construct()
    {
        $this->settings = Setting::query()->first();
        view()->share([
            'settings' => $this->settings,
        ]);
    }
    
    public function updateUses(Request $request,PromoCode $promo_code){
        $validator = Validator($request->all(), [
           // 'max_usage' => 'required|integer',
           
        ]);

        if (!$validator->fails()) {

            $isSaved = $promo_code->increment("count_usage");
           
            return response()->json(
                ['message' => $isSaved ? 'Used Times Increased successfully' : 'Save failed!'],
                $isSaved ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST
            );
        } else {
            return response()->json(
                ['message' => $validator->getMessageBag()->first()],
                Response::HTTP_BAD_REQUEST,
            );
        } 
    }

    }
    
   














