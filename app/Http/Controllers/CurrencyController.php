<?php

namespace App\Http\Controllers;

use App\Models\DailyCurrencyRate;
use Illuminate\Http\Request;
use App\Models\Currency;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Session;
use Auth;
class CurrencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $result=$this->fetch_rates();
        // keep saved symbols selectable even when the rates service is down
        foreach (Currency::pluck('rate','currency_symbol') as $symbol=>$rate){
            if($symbol && !isset($result[$symbol])){
                $result[$symbol]=$rate;
            }
        }
        return view('setup.Currencies.index',compact('result'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules=[
            'rate'=>'required',
            'country'=>'required',
        ];
        $mesage=[
            'currency_name.required'=>'Currency Name required',
            'country.required'=>'Country required'
        ];
        $this->validate($request, $rules, $mesage);
        $id=$request->id;
        $data=request()->except(['_token']);
        if($id==0 || $id==''){
            $data['created_by']=Auth::user()->id;
            $ret=Currency::create($data);
            DailyCurrencyRate::create($data);
        }else{
            $data['updated_by']=Auth::user()->id;
            $ret=Currency::where('id', $id)->update($data);
            $data['created_by'] = Auth::user()->id;
            DailyCurrencyRate::create($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
        }
    }
    //@dispay the listing data
    public function get_data(Request $request){
        return Currency::with('country')->orderByDesc('id')->get();
    }
    /**
     * Latest rates as [symbol => rate]. The service updates once a day, so
     * results are cached; if it fails, the last good rates (or []) are returned.
     */
    private function fetch_rates($base='SAR'){
        $fresh='currency_rates_'.$base;
        $last_good='currency_rates_last_'.$base;
        if($rates=Cache::get($fresh)){
            return $rates;
        }
        try{
            $response=Http::timeout(8)->get('https://open.er-api.com/v6/latest/'.$base);
            $rates=$response->json('rates');
            if($response->successful() && is_array($rates) && $rates){
                Cache::put($fresh, $rates, now()->addHours(6));
                Cache::forever($last_good, $rates);
                return $rates;
            }
            Log::warning('Currency rates request failed', ['base'=>$base, 'status'=>$response->status()]);
        }catch(\Exception $e){
            Log::warning('Currency rates request failed', ['base'=>$base, 'error'=>$e->getMessage()]);
        }
        return Cache::get($last_good, []);
    }
    //@display fetch api currenceis
    public function get_apicurrency($base='SAR'){
        $base=strtoupper($base);
        if(!preg_match('/^[A-Z]{3}$/', $base)){
            $base='SAR';
        }
        $result=$this->fetch_rates($base);
        Session::put('currencies',$result);
        return view('setup.Currencies.currency_api',compact('result','base'));
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return Currency::find($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return Currency::destroy($id);
    }
    /*
     * currency history
     */
    public function currency_history(){
        return view('setup.Currencies.currency_history');
    }
    public function get_currency_history(){
        return DailyCurrencyRate::with('country')->orderByDesc('id')->get();
    }
}
