<?php

namespace App\Http\Controllers\WEB\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\imageTrait;
use App\Models\Language;

use App\Models\Payment;
use App\Models\Setting;

class PaymentsController extends Controller
{
    use imageTrait;
    public function __construct()
    {
        $this->settings = Setting::query()->first();
        view()->share([
            'settings' => $this->settings,

        ]);
       

}
public function index()
    {
        $items =Payment::orderBy('id', 'desc')->get();
       
        return view('admin.payments.home', [
            'items' =>$items,
            
            
        ]);
    }


    public function create()
    {
       
        return view('admin.payments.create',[
            
        ]);
    }
    public function store(Request $request){
        $roles = [
            'name_payment' => 'required',
            

        ];
        $locales = Language::all()->pluck('lang');
        
        $this->validate($request, $roles);
        $item= new Payment();
        $item->name_payment=$request->name_payment;
        $item->save();
        return redirect()->back()->with('status', __('cp.create'));
        
        
    }
    public function edit($id)
        {
            
            $item = Payment::findOrFail($id);
           
            return view('admin.payments.edit', [
                'item' => $item,
                
                
            ]);

        }
        public function update(Request $request, $id)
    {
        $roles = [
            'name_payment' => 'required',
        ];
        
        $this->validate($request, $roles);

        $item = Payment::query()->findOrFail($id);

        
        $item->name_payment=$request->name_payment;
        $item->save();
        return redirect()->back()->with('status', __('cp.update'));
    }

    public function destroy($id)
    {
        $ad = Payment::query()->findOrFail($id);
        if ($ad) {
            Payment::query()->where('id', $id)->delete();

            return "success";
        }
        return "fail";
    }
}
