<?php

namespace App\Http\Controllers\Front;

use DB;
use Config;
use Session;
use Validation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Api\v1\BaseController;
use App\Http\Requests\OrderProductRatingRequest;
use App\Models\{Category,ClientPreference,ClientCurrency,Vendor,ProductVariantSet,Product,SubscriptionInvoicesUser,LoyaltyCard,UserAddress,Order,OrderVendor,OrderProduct,VendorOrderStatus,Client,Promocode,PromoCodeDetail,VendorOrderDispatcherStatus, Payment, Rider, OrderLocations, LuxuryOption, OrderDriverRating, ProductFaq, ProductFaqSelectOption, User, VendorCategory,ClientLanguage, ClientPreferenceAdditional, PaymentOption, PickDropDriverBid, UserBidRideRequest, UserDevice, Attribute};
use App\Http\Traits\{ApiResponser,PaymentTrait};
use GuzzleHttp\Client as GCLIENT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Log,DateTime,DateTimeZone;

class PickupDeliveryController extends FrontController{

    use ApiResponser,PaymentTrait;

    public function getPaymentOptions(Request $request, $domain = '')
    {
        $code = $this->paymentOptionArray('pickup_delivery');
        $payment_options = PaymentOption::whereIn('code', $code)->where('status', 1)->get(['id', 'code','credentials' ,'title', 'off_site']);
        foreach($payment_options as $option){
            if($option->code == 'stripe'){
                $option->title = __('Credit/Debit Card (Stripe)');
            }elseif($option->code == 'kongapay'){
                $option->title = 'Pay Now';
            }elseif($option->code == 'mvodafone'){
                $option->title = 'Vodafone M-PAiSA';
            }
            elseif($option->code == 'mobbex'){
                $option->title = __('Mobbex');
            }
            elseif($option->code == 'authorize_net'){
                $option->title = __('Credit/Debit Card');
            }
            elseif($option->code == 'offline_manual'){
                $json = json_decode($option->credentials);
                $option->title = $json->manule_payment_title;
            }elseif($option->code == 'obo'){
                $option->title = __("MoMo, Airtel Money, Credit/Debit Cards by O'Pay");
            }

            $option->title = __($option->title);
            $option->slug = strtolower(str_replace(' ', '_', $option->title));
        }
        return $this->successResponse($payment_options, '', 201);
    }

    public function getOrderTrackingDetails(Request $request, $domain = ''){

        $order = OrderVendor::with('orderDetail')->where('order_id',$request->order_id)->select('*','dispatcher_status_option_id as dispatcher_status')->first()->toArray();

       $response = Http::get($request->new_dispatch_traking_url);
        
        if(count($order) > 0) {
            if($response->status() == 200){
                // dd($order['dispatcher_status']);
                if(($order['dispatcher_status'] === __("Hold On! We are looking for drivers nearby!"))){
                    if($order['order_detail']['scheduled_date_time']){ //  show scheduled ride
                        $user = Auth::user();
                        if(empty($user->timezone))
                        {
                            $client_timezone = DB::table('clients')->first('timezone');
                            $user->timezone = $client_timezone->timezone ?? $user->timezone;
                        }
                        $date = Carbon::parse($order['order_detail']['scheduled_date_time'], 'UTC');
                        $date->setTimezone( $user->timezone);
                        $schudelDate =  $date->format('d M,Y | h:i A'); //$date->isoFormat('d.m.Y, H:i A');
                       //date("F j, Y, g:i a"); //dateTimeInUserTimeZone($order['order_detail']['scheduled_date_time'], $user->timezone)
                        $order['dispatcher_status'] = __('You have successfully scheduled your ride for:') . $schudelDate   ;
                    }
                    if ($response['agent_location'] != ''){
                        $order['dispatcher_status'] = __('Your driver has been assigned!');
                    }
                }
                $type = VendorOrderDispatcherStatus::where(['order_id' =>  $order['order_id'] ,'vendor_id' =>$order['vendor_id'] ])->latest()->first();
                $order_driver_rating = OrderDriverRating::where('order_id', $request->order_id)->first();
                $order['dispatcher_status_type']=  $type ?  $type->type :1;
                $response = $response->json();
                $response['order_details'] = $order;
                $response['order_driver_rating'] = $order_driver_rating;
                return $this->successResponse($response);
            } else {

                $response = [];
                $response['order_details'] = [];
                $response['status'] = $response->status();
                return $this->successResponse($response);

            }
        } else {
            if($response->status() == 200){
                $response = $response->json();
                $response['order_details'] = [];
                return $this->successResponse($response);
            } else {
                $response = [];
                $response['order_details'] = [];
                $response['status'] = $response->status();
                return $this->successResponse($response);
            }
        }

    }

    public function postVendorListByCategoryId(Request $request, $domain = '',$category_id = 0){

        
        $vendor_type = Session::get('vendorType');
        $preferences = ClientPreference::select('distance_to_time_multiplier', 'distance_unit_for_time', 'is_hyperlocal', 'Default_location_name', 'Default_latitude', 'Default_longitude', 'pickup_delivery_service_area')->where('id', '>', 0)->first();
        $preferences->is_cab_pooling = getAdditionalPreference(['is_cab_pooling'])['is_cab_pooling'];
        $vendor_ids = [];
        $pickup_latitude = '';
        $pickup_longitude = '';
        $locations = $request->has('locations') ? json_decode($request->get('locations')) : [];
    
        if(count($locations) > 0){
            $pickup_latitude = $locations[0] ? $locations[0]->latitude : '';
            $pickup_longitude = $locations[0] ? $locations[0]->longitude : '';
        }
        // $vendor_categories = VendorCategory::where('category_id', $category_id)->where('status', 1)->get();
        $vendor_categories = VendorCategory::
         where('status', 1)
        ->when($request->is_pickup_delivery == 1 || $request->is_pickup_delivery == 0, function ($query) use ($request) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('is_pickup_delivery', $request->is_pickup_delivery);
                $q->where('status', 1);
            });
         })
        ->get();
      

       
        foreach ($vendor_categories as $vendor_category) {
           if(!in_array($vendor_category->vendor_id, $vendor_ids)){
                $vendor_ids[] = $vendor_category->vendor_id;
           }
        }

        $vendors = Vendor::select('id', 'name', 'banner', 'show_slot', 'order_pre_time', 'order_min_amount', 'vendor_templete_id')
        ->with('slot')->withAvg('product', 'averageRating');



        if(isset($preferences->pickup_delivery_service_area) && ($preferences->pickup_delivery_service_area == 1)){

            if (!empty($pickup_latitude) && !empty($pickup_longitude)) {
                $vendors = $vendors->whereHas('serviceArea', function ($query) use ($pickup_latitude, $pickup_longitude) {
                    $query->select('vendor_id')->whereRaw("ST_Contains(POLYGON, ST_GEOMFROMTEXT('POINT(".$pickup_latitude." ".$pickup_longitude.")'))");
                });
            }
        }

        $vendors = $vendors->whereIn('id', $vendor_ids)
        ->where($vendor_type, 1)
        ->where('status', 1)
        ->get();



        foreach ($vendors as $vendor) {
            $vendor->is_show_category = ($vendor->vendor_templete_id == 1) ? 0 : 1;
            unset($vendor->products);
        }

        return $this->successResponse($vendors);
    }

    public function getCategoryWiseVendors(Request $request)
    {
        $vendor_type = Session::get('vendorType');
        $preferences = ClientPreference::select('distance_to_time_multiplier', 'distance_unit_for_time', 'is_hyperlocal', 'Default_location_name', 'Default_latitude', 'Default_longitude', 'pickup_delivery_service_area')->where('id', '>', 0)->first();
        $preferences->is_cab_pooling = getAdditionalPreference(['is_cab_pooling'])['is_cab_pooling'];
        $vendor_ids = [];
        $pickup_latitude = '';
        $pickup_longitude = '';
        $locations = $request->has('locations') ? json_decode($request->get('locations')) : [];
    
        if(count($locations) > 0){
            $pickup_latitude = $locations[0] ? $locations[0]->latitude : '';
            $pickup_longitude = $locations[0] ? $locations[0]->longitude : '';
        }
        // $vendor_categories = VendorCategory::where('category_id', $category_id)->where('status', 1)->get();
        $vendor_categories = VendorCategory::
         where('status', 1)->whereHas('category', function ($q) use ($request) {
                $q->where('id', $request->category_id);
                $q->where('status', 1);
            })
        
        ->get();
      

       
        foreach ($vendor_categories as $vendor_category) {
           if(!in_array($vendor_category->vendor_id, $vendor_ids)){
                $vendor_ids[] = $vendor_category->vendor_id;
           }
        }

        $vendors = Vendor::select('id', 'name', 'banner', 'show_slot', 'order_pre_time', 'order_min_amount', 'vendor_templete_id')
        ->with('slot')->withAvg('product', 'averageRating');



        if(isset($preferences->pickup_delivery_service_area) && ($preferences->pickup_delivery_service_area == 1)){

            if (!empty($pickup_latitude) && !empty($pickup_longitude)) {
                $vendors = $vendors->whereHas('serviceArea', function ($query) use ($pickup_latitude, $pickup_longitude) {
                    $query->select('vendor_id')->whereRaw("ST_Contains(POLYGON, ST_GEOMFROMTEXT('POINT(".$pickup_latitude." ".$pickup_longitude.")'))");
                });
            }
        }

        $vendors = $vendors->whereIn('id', $vendor_ids)
        ->where($vendor_type, 1)
        ->where('status', 1)
        ->get();



        foreach ($vendors as $vendor) {
            $vendor->is_show_category = ($vendor->vendor_templete_id == 1) ? 0 : 1;
            unset($vendor->products);
        }

        

        return $this->successResponse($vendors);
     

    }
    public function getPickupCategories(Request $request){
 
        try {
        $categoryTypes = getServiceTypesCategory('pick_drop');

        $preferences = ClientPreference::select('is_hyperlocal', 'client_code', 'language_id', 'celebrity_check','distance_to_time_multiplier', 'distance_unit_for_time', 'is_hyperlocal', 'Default_location_name', 'Default_latitude', 'Default_longitude', 'is_service_area_for_banners','subscription_mode')->first();
        $type = $request->has('type') ? $request->type : 'pick_drop';
        $vendorData = Vendor::byVendorSubscriptionRule($preferences)->whereHas('getAllCategory.category',function($q)use ($categoryTypes){
            $q->whereIn('type_id',$categoryTypes);
        })->select('id', 'slug', 'name', 'desc', 'banner', 'order_pre_time', 'order_min_amount', 'vendor_templete_id', 'show_slot', 'latitude', 'longitude', 'closed_store_order_scheduled')->withAvg('product', 'averageRating','closed_store_order_scheduled')->where($type, 1);
       
        $allVendorData = clone $vendorData;
        $vendorData = $vendorData->with('slot', 'slotDate')->where('status', 1)->limit(100)->get();
        $venderIds  = $allVendorData->with('slot', 'slotDate')->where('status', 1)->pluck('id');

     
        $is_pickup = $request->is_pickup_delivery ?? 0;
     
        $categories = Category::join('category_translations as cts', 'categories.id', 'cts.category_id')
                    ->select('categories.id', 'categories.icon', 'categories.image', 'categories.slug', 'categories.parent_id', 'cts.name', 'categories.warning_page_id', 'categories.template_type_id', 'types.title as redirect_to')
                    ->whereIn('categories.type_id',$categoryTypes )
                    ->distinct('categories.slug');




        $include_categories = [4,8]; // type 4 for brands
        $celebrity_check = 0;
        if ($preferences) {
            if((isset($preferences->celebrity_check)) && ($preferences->celebrity_check == 1)){
                $celebrity_check = 1;
                $include_categories[] = 5; // type 5 for celebrity
            }
            if ((isset($preferences->is_hyperlocal)) && ($preferences->is_hyperlocal == 1)) {
                $categories = $categories->leftJoin('vendor_categories as vct', 'categories.id', 'vct.category_id')
                    ->where(function ($q1) use ($venderIds, $include_categories) {
                        $q1->whereIn('vct.vendor_id', $venderIds)
                            ->where('vct.status', 1)
                            ->orWhere(function ($q2) use($include_categories) {
                                $q2->whereIn('categories.type_id', $include_categories);
                            });
                    });
            }
        }
        
        $categories = $categories->leftjoin('types', 'types.id', 'categories.type_id')
                        ->where('categories.id', '>', '1')
                        ->whereNotNull('categories.type_id');
        if($celebrity_check == 0){
            $categories = $categories->where('categories.type_id', '!=', 5);
        }
        if ($is_pickup == 0) {
           
            $categories = $categories->where('categories.is_pickup_delivery', 0);
        } elseif ($is_pickup == 1) {
            $categories = $categories->where('categories.is_pickup_delivery', 1);
        }
        $categories = $categories->where('categories.is_visible', 1)
                        // ->where('categories.status', '!=', $status)
                        ->where('categories.is_core', 1)
                        ->where('categories.is_visible', 1)
                        ->where('cts.language_id', 1)
                        ->orderBy('categories.parent_id', 'asc')
                        ->whereNull('categories.vendor_id')
                        ->withCount('products')
                        ->orderBy('categories.position', 'asc')
                        ->groupBy('id')->get();
        if($categories){
            $categories = $this->buildTree($categories->toArray());
        }
        
        return $this->successResponse($categories);
    } catch (\Exception $e) {
        return $this->errorResponse($e->getMessage(), $e->getCode());
    }
          
    }
    public function postCabProductById(Request $request, $domain = '',$product_id = 0){
        $user = Auth::user();
        $language_id = Session::get('customerLanguage');
        $preferences = ClientPreference::where('id', '>', 0)->first();
        $preferences->is_cab_pooling = getAdditionalPreference(['is_cab_pooling'])['is_cab_pooling'];

        if(!empty($user)){
            $client_timezone = DB::table('clients')->first('timezone');
            $user->timezone = $client_timezone->timezone ?? $user->timezone;
        }

        $schedule_datetime_del = '';
        if(isset($request->schedule_date_delivery) && !empty($request->schedule_date_delivery)) {
            $schedule_datetime_del = Carbon::parse($request->schedule_date_delivery, $user->timezone)->setTimezone('UTC')->format('Y-m-d H:i:s');
        }else{
            $schedule_datetime_del = Carbon::now()->timezone('UTC')->format('Y-m-d H:i:s');
        }

        $product = Product::with(['category.categoryDetail','media.image', 'vendor', 'tollpass', 'travelmode', 'emissiontype', 'translation' => function($q) use($language_id){
                            $q->select('product_id', 'title', 'body_html', 'meta_title', 'meta_keyword', 'meta_description')->where('language_id', $language_id);
                        },'variant' => function($q) use($language_id){
                            $q->select('id','sku', 'product_id', 'quantity', 'price', 'barcode');
                            $q->groupBy('product_id');
                        }])->select('products.id', 'products.sku', 'products.requires_shipping', 'products.sell_when_out_of_stock', 'products.url_slug', 'products.weight_unit', 'products.weight', 'products.vendor_id', 'products.has_variant', 'products.has_inventory', 'products.Requires_last_mile', 'products.averageRating', 'products.category_id','products.tags', 'products.seats_for_booking', 'products.available_for_pooling', 'products.is_toll_tax', 'products.travel_mode_id', 'products.toll_pass_id', 'products.emission_type_id')->where('products.id', $product_id)->where('products.is_live', 1)->first();
        $image_url = $product->media->first() ? $product->media->first()->image->path['image_fit'].'360/360'.$product->media->first()->image->path['image_path'] : '';
        $product->image_url = $image_url;
        $tags_price = $this->getDeliveryFeeDispatcher($request, $product, $schedule_datetime_del);
       
    
        $product->service_charge_amount  = ($product->vendor->fixed_service_charge == 1)?$product->vendor->service_charge_amount:0.00;

        $product->original_tags_price = isset($tags_price['delivery_fee']) ? decimal_format($tags_price['delivery_fee'] ) :0;
        $product->tags_price = isset($tags_price['delivery_fee']) ? decimal_format($tags_price['delivery_fee'] ) :0;
        $product->toll_fee = isset($tags_price['toll_fee']) ? decimal_format($tags_price['toll_fee'] ) :0;

        $product->distance =isset($tags_price['toll_fee']) ? decimal_format($tags_price['toll_fee'] ) :0;
        $product->duration = decimal_format($tags_price['duration']);
        $product->min_tags_price = decimal_format($tags_price['min_delivery_fee']);

        //for cab pooling
        $product->seats_for_booking = ($product->seats_for_booking > 0)?$product->seats_for_booking:1;
        $no_seats_for_pooling = isset($request->no_seats_for_pooling)?$request->no_seats_for_pooling:1;
        $product->no_seats_for_pooling = $no_seats_for_pooling;
        if(!empty($request->is_cab_pooling) && $request->is_cab_pooling == 1 && !empty($preferences) && $preferences->is_cab_pooling == 1)
        {
            $product->original_tags_price = decimal_format(($product->original_tags_price/$product->seats_for_booking)*$no_seats_for_pooling);
            $product->tags_price = decimal_format(($product->tags_price/$product->seats_for_booking)*$no_seats_for_pooling);
            $product->toll_fee = decimal_format(($product->toll_fee/$product->seats_for_booking)*$no_seats_for_pooling);
        }//------

        $product->service_charge_amount  = 0.00;
        if($product->vendor->fixed_service_charge)
        {
            $product->service_charge_amount  =  $product->vendor->service_charge_amount??0.00;
        }else{

            if($product->vendor->service_fee_percent>0){

                $product->service_charge_amount  = $product->tags_price * $product->vendor->service_fee_percent/100;
            }
        }

        $product->total_tags_price = decimal_format($product->tags_price + $product->toll_fee + $product->service_charge_amount);
        $product->name = $product->translation->first() ? $product->translation->first()->title :'';
        $product->description = $product->translation->first() ? $product->translation->first()->body_html :'';
        $product->is_wishlist = $product->category->categoryDetail->show_wishlist;
        $product->faqlist = count($product->ProductFaq);
        $total_payable_amount_calc_tip = $product->total_tags_price - $product->total_other_taxes ?? 0;
        $product->tip_5_percent = decimal_format(0.05 * $total_payable_amount_calc_tip);
        $product->tip_10_percent = decimal_format(0.10 * $total_payable_amount_calc_tip);
        $product->tip_15_percent = decimal_format(0.15 * $total_payable_amount_calc_tip);
        if(isset($request->rider_id) && $request->rider_id)
        {
            $rider = Rider::where('id',$request->rider_id)->first();
            $product->friend_name = $rider->first_name.(!is_null($rider->last_name) ? " ".$rider->last_name : "");
            // $product->friend_phone_name = "+".$rider->dial_code.$rider->phone_number;
            $product->friend_phone_name = $rider->phone_number;
        }
        foreach ($product->variant as $k => $v) {
            $product->variant[$k]->price = $product->total_tags_price;
            $product->variant[$k]->toll_fee = $product->toll_fee;
            $product->variant[$k]->multiplier = 1;
        }
        $loyalty_amount_saved = 0;
        $redeem_points_per_primary_currency = '';
        $loyalty_card = LoyaltyCard::where('status', '0')->first();
        if ($loyalty_card) {
            $redeem_points_per_primary_currency = $loyalty_card->redeem_points_per_primary_currency;
        }
        $loyalty_points_used = 0;
        $order_loyalty_points_earned_detail = Order::where('user_id', $user->id)->select(DB::raw('sum(loyalty_points_earned) AS sum_of_loyalty_points_earned'), DB::raw('sum(loyalty_points_used) AS sum_of_loyalty_points_used'))->first();
        if ($order_loyalty_points_earned_detail) {
            $loyalty_points_used = $order_loyalty_points_earned_detail->sum_of_loyalty_points_earned - $order_loyalty_points_earned_detail->sum_of_loyalty_points_used;
            if ($loyalty_points_used > 0 && $redeem_points_per_primary_currency > 0) {
                $loyalty_amount_saved = $loyalty_points_used / $redeem_points_per_primary_currency;
            }
        }
        $product->loyalty_amount_saved = decimal_format((float)$loyalty_amount_saved ?? 0);

        if($product->loyalty_amount_saved > $product->total_tags_price)
        $product->loyalty_amount_saved = $product->total_tags_price;

        $subscription_features = array();
        $user_subscription = null;
        $user = Auth::user();


        $product->subscription_discount = 0;
        $product->subscription_percent_value = 0;
        if ($user) {
            $now = Carbon::now()->toDateTimeString();
            $user_subscription = SubscriptionInvoicesUser::with('features')
                ->select('id', 'user_id', 'subscription_id')
                ->where('user_id', $user->id)
                ->where('end_date', '>', $now)
                ->orderBy('end_date', 'desc')->first();
            if ($user_subscription) {
                foreach ($user_subscription->features as $feature) {
                    if ($feature->feature_id == 2) {
                        $product->subscription_discount = $product->total_tags_price - ($feature->percent_value * $product->total_tags_price / 100);
                        $product->subscription_percent_value = $feature->percent_value;
                    }
                }
            }
        }

        return $this->successResponse($product);
    }
    # get all vehicles category by vendor

    public function productsByVendorInPickupDelivery(Request $request, $domain = '',$vid = 0, $cid = 0){
        try {
            if($vid == 0){
                return response()->json(['error' => 'No record found.'], 404);
            }

            $preferences = ClientPreference::where('id', '>', 0)->first();
            $preferences->is_cab_pooling = getAdditionalPreference(['is_cab_pooling'])['is_cab_pooling'];
            $user = Auth::user();
            $userid = $user->id;
            if(empty($user->timezone)){
                $client_timezone = DB::table('clients')->first('timezone');
                $user->timezone = $client_timezone->timezone ?? $user->timezone;
            }

            $schedule_datetime_del = '';
            if (isset($request->schedule_date_delivery) && !empty($request->schedule_date_delivery)) {
                $schedule_datetime_del = Carbon::parse($request->schedule_date_delivery, $user->timezone)->setTimezone('UTC')->format('Y-m-d H:i:s');
            }else{
                $schedule_datetime_del = Carbon::now()->timezone('UTC')->format('Y-m-d H:i:s');
            }

            $paginate = $request->has('limit') ? $request->limit : 12;
            $clientCurrency = ClientCurrency::where('currency_id', Auth::user()->currency)->first();
            $language_id = Session::get('customerLanguage');
            $vendor = Vendor::select('id', 'name', 'desc', 'logo', 'banner', 'address', 'latitude', 'longitude',
                        'order_min_amount', 'order_pre_time', 'auto_reject_time', 'dine_in', 'takeaway', 'delivery', 'fixed_service_charge', 'service_charge_amount')
                        ->where('id', $vid)->first();
            if(!$vendor){
                return response()->json(['error' => 'No record found.'], 200);
            }
            $products = Product::with(['category.categoryDetail', 'tollpass', 'travelmode', 'emissiontype', 'inwishlist' => function($qry) use($userid){
                            $qry->where('user_id', $userid);
                        },'media.image', 'translation' => function($q) use($language_id){
                            $q->select('product_id', 'title', 'body_html', 'meta_title', 'meta_keyword', 'meta_description')->where('language_id', $language_id);
                        },'variant' => function($q) use($language_id){
                            $q->select('id','sku', 'product_id', 'quantity', 'price', 'barcode');
                            $q->groupBy('product_id');
                        },
                    ])->join('product_categories as pc', 'pc.product_id', 'products.id')
                    ->whereNotIn('pc.category_id', function($qr) use($vid){
                                $qr->select('category_id')->from('vendor_categories')
                                    ->where('vendor_id', $vid)->where('status', 0);
                    })
                    ->whereHas('category.categoryDetail' ,function($qryd) {
                        $qryd->where('type_id', 7);   # check only products get of pickup
                    })
                    ->select('products.id', 'products.sku', 'products.requires_shipping', 'products.sell_when_out_of_stock', 'products.url_slug', 'products.weight_unit', 'products.weight', 'products.vendor_id', 'products.has_variant', 'products.has_inventory', 'products.Requires_last_mile', 'products.averageRating', 'pc.category_id','products.tags','products.seats_for_booking', 'products.available_for_pooling', 'products.is_toll_tax', 'products.travel_mode_id', 'products.toll_pass_id', 'products.emission_type_id')
                    ->where('products.vendor_id', $vid);
                    if($cid > 0){
                        // $products = $products->where('products.category_id', $cid);
                    }

                    if(!empty($request->is_cab_pooling) && $request->is_cab_pooling == 1 && !empty($preferences) && $preferences->is_cab_pooling == 1)
                    {
                        $products = $products->where('products.available_for_pooling', 1);
                    }
                    $products = $products->where('products.is_live', 1)->distinct()->get();

    
             if(!empty($products)){
                foreach ($products as $key => $product) {
                    $tags_price = $this->getDeliveryFeeDispatcher($request, $product, $schedule_datetime_del);
                    $image_url = $product->media->first() ? $product->media->first()->image->path['image_fit'].'93/93'.$product->media->first()->image->path['image_path'] : '';
                    $product->image_url = $image_url;
                    $product->service_charge_amount  = ($vendor->fixed_service_charge == 1)?$vendor->service_charge_amount:0.00;
                    $product->name = $product->translation->first() ? $product->translation->first()->title :'';
                    $product->description = $product->translation->first() ? $product->translation->first()->meta_description :'';

                    $product->seats_for_booking = ($product->seats_for_booking > 0)?$product->seats_for_booking:1;
                    if(isset($request->is_cab_pooling) && $request->is_cab_pooling==1 && !empty($preferences) && $preferences->is_cab_pooling == 1){
                        $product->tags_price = decimal_format(($tags_price['delivery_fee']??0 + $tags_price['toll_fee'] ?? 0)/$product->seats_for_booking);
                    }else{
                        $product->tags_price = isset($tags_price['delivery_fee']) && isset($tags_price['toll_fee'])
                        ? decimal_format($tags_price['delivery_fee'] + $tags_price['toll_fee'])
                        : 0;
                                        }
                    $product->original_tags_price = $product->tags_price + $product->service_charge_amount;

                    $product->is_wishlist = $product->category->categoryDetail->show_wishlist;
                    foreach ($product->variant as $k => $v) {
                        $product->variant[$k]->price = $product->tags_price;
                        $product->variant[$k]->multiplier = 1;
                    }
                }
            }
            $loyalty_amount_saved = 0;
            $redeem_points_per_primary_currency = '';
            $loyalty_card = LoyaltyCard::where('status', '0')->first();
            if ($loyalty_card) {
                $redeem_points_per_primary_currency = $loyalty_card->redeem_points_per_primary_currency;
            }
            $loyalty_points_used = 0;
            $order_loyalty_points_earned_detail = Order::where('user_id', $userid)->select(DB::raw('sum(loyalty_points_earned) AS sum_of_loyalty_points_earned'), DB::raw('sum(loyalty_points_used) AS sum_of_loyalty_points_used'))->first();
            if ($order_loyalty_points_earned_detail) {
                $loyalty_points_used = $order_loyalty_points_earned_detail->sum_of_loyalty_points_earned - $order_loyalty_points_earned_detail->sum_of_loyalty_points_used;
                if ($loyalty_points_used > 0 && $redeem_points_per_primary_currency > 0) {
                    $loyalty_amount_saved = $loyalty_points_used / $redeem_points_per_primary_currency;
                }
            }

            $response['vendor'] = $vendor;
            $response['products'] = $products;
            $response['loyalty_amount_saved'] = decimal_format((float)$loyalty_amount_saved ?? 0 ) ;
            return $this->successResponse($response);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage().''.$e->getLineNo(), $e->getCode());
        }
    }
    /**
     * list of vehicles details
    */
     /**     * Get Company ShortCode     *     */
     public function getListOfVehicles(Request $request, $cid = 0){
        try{
            if($cid == 0){
                return response()->json(['error' => 'No record found.'], 404);
            }
            $userid = Auth::user()->id;
            $langId = Auth::user()->language;

            $user   = Auth::user();
            if(empty($user->timezone)){
                $client_timezone = DB::table('clients')->first('timezone');
                $user->timezone = $client_timezone->timezone ?? $user->timezone;
            }

            $schedule_datetime_del = '';
            if(isset($request->schedule_date_delivery) && !empty($request->schedule_date_delivery)) {
                $schedule_datetime_del = Carbon::parse($request->schedule_date_delivery, $user->timezone)->setTimezone('UTC')->format('Y-m-d H:i:s');
            }else{
                $schedule_datetime_del = Carbon::now()->timezone($user->timezone)->format('Y-m-d H:i:s');
            }


            $category = Category::with(['tags','type'  => function($q){
                            $q->select('id', 'title as redirect_to');
                        },'childs.translation'  => function($q) use($langId){
                            $q->select('category_translations.name', 'category_translations.meta_title', 'category_translations.meta_description', 'category_translations.meta_keywords', 'category_translations.category_id')->where('category_translations.language_id', $langId);
                        },'translation' => function($q) use($langId){
                            $q->select('category_translations.name', 'category_translations.meta_title', 'category_translations.meta_description', 'category_translations.meta_keywords', 'category_translations.category_id')->where('category_translations.language_id', $langId);
                        }])->select('id', 'icon', 'image', 'slug', 'type_id', 'can_add_products')
                        ->where('id', $cid)->first();
            if(!$category){
                return response()->json(['error' => 'No record found.'], 200);
            }
            $response['category'] = $category;
            $response['listData'] = $this->listData($langId, $cid, $category->type->redirect_to, $userid,$request, $schedule_datetime_del);
            return $this->successResponse($response);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode());
        }

    }

    public function listData($langId, $category_id, $type = '', $userid, $request, $schedule_datetime_del=''){
        if ($type == 'Pickup/Delivery') {
            $category_details = [];
            $deliver_charge = $this->getDeliveryFeeDispatcher($request, null, $schedule_datetime_del);
            $deliver_charge = $delivercharge['delivery_fee']??0.00;
            $toll_charge = $delivercharge['toll_fee']??0.00;
            $category_list = Category::where('parent_id', $category_id)->get();
            foreach ($category_list as $category) {
                $category_details[] = array(
                    'id' => $category->id,
                    'name' => $category->slug,
                    'icon' => $category->icon,
                    'image' => $category->image,
                    'price' => $deliver_charge + $toll_charge,
                    'toll_price' => $toll_charge,
                );
            }
            return $category_details;
        }else{
            $arr = array();
            return $arr;
        }
    }


     # get delivery fee from dispatcher
     public function getDeliveryFeeDispatcher($request, $product=null, $schedule_datetime_del = ''){
        try {
            $dispatch_domain = $this->checkIfPickupDeliveryOn();

            
            if ($dispatch_domain && $dispatch_domain != false) {
                $all_location = array();
                $postdata =  ['locations' => $request->locations,'agent_tag' => $product->tags??'', 'schedule_datetime_del' => $schedule_datetime_del, 'toll_passes' => ((!empty($product) && $product->is_toll_tax == 1)?$product->tollpass->toll_pass:'IN_FASTAG'), 'VehicleEmissionType' => ((!empty($product) && $product->is_toll_tax == 1)?$product->emissiontype->emission_type:'GASOLINE'), 'travelMode' => ((!empty($product) && $product->is_toll_tax == 1)?$product->travelmode->travelmode:'TAXI')];
                $client = new GCLIENT(['headers' => ['personaltoken' => $dispatch_domain->pickup_delivery_service_key,'shortcode' => $dispatch_domain->pickup_delivery_service_key_code,'content-type' => 'application/json']]);
                $url = $dispatch_domain->pickup_delivery_service_key_url;
               
                $res = $client->post($url.'/api/get-delivery-fee',
                    ['form_params' => ($postdata)]
                );
               
                $response = json_decode($res->getBody(), true);
                
                if($response && $response['message'] == 'success'){
                    return array('delivery_fee' => $response['total'], 'toll_fee' => isset($response['toll_fee'])?((!empty($product) && $product->is_toll_tax == 1)?$response['toll_fee']:0.00):0.00, 'distance' => isset($response['total_distance']) ? $response['total_distance'] : 0, 'duration' => isset($response['total_duration']) ? $response['total_duration'] :0, 'min_delivery_fee' => isset($response['total_minimum']) ? $response['total_minimum'] : 0);
                }else{
                    return array('delivery_fee' => 0, 'toll_fee' => 0, 'distance' => 0, 'duration' => 0, 'min_delivery_fee' => 0);
                }
            }
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }
    # check if last mile delivery on
    public function checkIfPickupDeliveryOn(){
        $preference = ClientPreference::first();
        if($preference->need_dispacher_ride == 1 && !empty($preference->pickup_delivery_service_key) && !empty($preference->pickup_delivery_service_key_code) && !empty($preference->pickup_delivery_service_key_url))
            return $preference;
        else
            return false;
    }
    /**
     * create order for booking
    */
     public function createOrder(Request $request){
            \Log::info($request);
        try {
            DB::beginTransaction();
            if(isset($request->schedule_datetime) && !empty($request->schedule_datetime))
            {
                $timezone = $request->time_zone;
                $given = new DateTime($request->schedule_datetime, new DateTimeZone($timezone));
                $given->setTimezone(new DateTimeZone("UTC"));
                $request->merge(['schedule_time' => $given->format("Y-m-d H:i:s")]);

            }

            $user = Auth::user();
            $order_place = $this->orderPlaceForPickupDelivery($request);
            // dd($order_place);
            if( ( $order_place && $order_place['status'] == 200 && ($request->payment_option_id == 1) ) || (( $request->has('transaction_id') ) && (!empty($request->transaction_id))) ){
                $data = [];
                $order = $order_place['data'];
                $request_to_dispatch = $this->placeRequestToDispatch($request, $order, $request->vendor_id);
                if($request_to_dispatch && isset($request_to_dispatch['task_id']) && $request_to_dispatch['task_id'] > 0){
                    DB::commit();
                    $order_place['data']['dispatch_traking_url'] = $request_to_dispatch['dispatch_traking_url'];
                    $order_place['data']['invalid_agent'] = $request_to_dispatch['invalid_agent'];
                    $order_place['data']['user_name'] = $user->email;
                    $order_place['data']['phone_number'] = '+'.$user->dial_code.''.$user->phone_number;


                    //Send sendNotificationToCustomer
                    if (isset($request->schedule_time) && !empty($request->schedule_time))
                    {
                        $order_number = $order_place['data']->order_number??$order_place['data']['order_number'];
                        $device_token = UserDevice::whereUserId($user->id)->orderBy('id','desc')->value('device_token');
                        sendNotificationToCustomer($device_token,$order_number);
                    }
                    
                     //Send message if ride is booked for friend
                  /*  if($request->type == 1 && isset($request->friendPhoneNumber))
                    {
                        $msg = "Hi ".($request->friendName??'User').", ".$user->name." has booked a ride for you. Tracking url is ".$request_to_dispatch['dispatch_traking_url'];
                        $send = $this->sendSms('', '', '', '', $request->friendPhoneNumber, $msg);
                    } */

                    return  $order_place;
                }
                else{
                    DB::rollback();
                    return $request_to_dispatch;
                }
            }else if($order_place && $order_place['status'] == 200 &&$request->payment_option_id == 48){
                $data = [];
                $order = $order_place['data'];
                $request_to_dispatch = $this->placeRequestToDispatch($request, $order, $request->vendor_id);
                if($request_to_dispatch && isset($request_to_dispatch['task_id']) && $request_to_dispatch['task_id'] > 0){
                    DB::commit();
                    $order_place['data']['dispatch_traking_url'] = $request_to_dispatch['dispatch_traking_url'];
                    $order_place['data']['user_name'] = $user->email;
                    $order_place['data']['phone_number'] = '+'.$user->dial_code.''.$user->phone_number;

                     //Send sendNotificationToCustomer
                     if (isset($request->schedule_time) && !empty($request->schedule_time))
                     {
                         $order_number = $order_place['data']->order_number??$order_place['data']['order_number'];
                         $device_token = UserDevice::whereUserId($user->id)->orderBy('id','desc')->value('device_token');
                         sendNotificationToCustomer($device_token,$order_number);
                     }


                     //Send message if ride is booked for friend
                  /*  if($request->type == 1 && isset($request->friendPhoneNumber))
                    {
                        $msg = "Hi ".($request->friendName??'User').", ".$user->name." has booked a ride for you. Tracking url is ".$request_to_dispatch['dispatch_traking_url'];
                        $send = $this->sendSms('', '', '', '', $request->friendPhoneNumber, $msg);
                    }*/
                    return  $order_place;
                }
                else{
                    DB::rollback();
                    return $request_to_dispatch;
                }
            }
            else{
                DB::commit();
                //DB::rollback();
                return $order_place;
            }
        }catch(\Exception $e){
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    // order update for pickup delivery
    public function orderUpdateAfterPaymentPickupDelivery($request){

          try {

            $order = Order::where('order_number',$request->order_number)->with('orderLocation')->first();

           if($order && $order->orderLocation){

            if (($request->has('transaction_id')) && (!empty($request->transaction_id))) {
                $order->payment_status = 1;
            }
            $order->save();
            $request->merge([
                "product_id" => $order->orderLocation->product_id,
                "vendor_id" => $order->orderLocation->vendor_id,
                "phone_number" => $order->orderLocation->phone_number,
                "email" => $order->orderLocation->email,
                "tasks" => $order->orderLocation->tasks ? json_decode($order->orderLocation->tasks,true) : "",
            ]);


            if (($request->payment_option_id != 1) && ($request->payment_option_id != 38) && ($request->payment_option_id != 2) && ($request->has('transaction_id')) && (!empty($request->transaction_id))) {

                $payment = Payment::where('transaction_id',$request->transaction_id)->first();
                if(!$payment){
                    $payment = new Payment();
                }
                $payment->date = date('Y-m-d');
                $payment->order_id = $order->id;
                $payment->user_id = $request->user_id;
                $payment->transaction_id = $request->transaction_id;
                $payment->balance_transaction = $order->payable_amount;
                $payment->payment_option_id = $request->payment_option_id;
                $payment->type = 'pickup_delivery';
                $payment->save();
            }
            $request_to_dispatch = $this->placeRequestToDispatch($request,$order,$request->vendor_id);
            //Log::info("Request To Dispatch");
           //// Log::info($request_to_dispatch);

            if($request_to_dispatch && isset($request_to_dispatch['task_id']) && $request_to_dispatch['task_id'] > 0){
                $user = User::find($order->user_id);
                $order_place['data']['dispatch_traking_url'] = $request_to_dispatch['dispatch_traking_url'];
                $order_place['data']['user_name'] = $user->email;
                $order_place['data']['phone_number'] = '+'.$user->dial_code.''.$user->phone_number;
                return  $order_place;
            }else{
                return $request_to_dispatch;
            }

        }
        }catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    // order place for pickup delivery

    public function orderPlaceForPickupDelivery($request){
        $total_amount = 0;
        $total_discount = 0;
        $taxable_amount = 0;
        $payable_amount = 0;
        $user = Auth::user();
        $currency_id = Session::get('customerCurrency');
        $action = 'pick_drop';
        $luxury_option = LuxuryOption::where('title', $action)->first();
        $request->address_id = $request->address_id ??null;
        $request->payment_option_id = $request->payment_option_id ??1;
        if ($user) {
            $loyalty_amount_saved = 0;
            $total_service_fee = 0;
            $total_toll_amount = 0;
            $redeem_points_per_primary_currency = '';
            $loyalty_card = LoyaltyCard::where('status', '0')->first();
            if ($loyalty_card) {
                $redeem_points_per_primary_currency = $loyalty_card->redeem_points_per_primary_currency;
            }
            $client_preference = ClientPreference::first();
            if ($client_preference->verify_email == 1) {
                if ($user->is_email_verified == 0) {
                    $data = [];
                    $data['status'] = 404;
                    $data['message'] =  'Your account is not verified.';
                    return $data;
                }
            }
            if ($client_preference->verify_phone == 1) {
                if ($user->is_phone_verified == 0) {
                    $data = [];
                    $data['status'] = 404;
                    $data['message'] =  'Your phone is not verified.';
                    return $data;
                }
            }
            $cart = Product::where('id', $request->product_id)->first();
            if ($cart) {
                $loyalty_points_used = 0;
                $order_loyalty_points_earned_detail = Order::where('user_id', $user->id)->select(DB::raw('sum(loyalty_points_earned) AS sum_of_loyalty_points_earned'), DB::raw('sum(loyalty_points_used) AS sum_of_loyalty_points_used'))->first();
                if ($order_loyalty_points_earned_detail) {
                    $loyalty_points_used = $order_loyalty_points_earned_detail->sum_of_loyalty_points_earned - $order_loyalty_points_earned_detail->sum_of_loyalty_points_used;
                    if ($loyalty_points_used > 0 && $redeem_points_per_primary_currency > 0) {
                        $loyalty_amount_saved = $loyalty_points_used / $redeem_points_per_primary_currency;
                    }
                }

                if($request->payment_option_id == 2){
                    $payment_option = 1;
                }
                else{
                    $payment_option = $request->payment_option_id;
                }
                $order                      = new Order;
                $order->user_id             = $user->id;
                $order->tip_amount          = $request->tip_amount ?? 0;
                $order->order_number        = generateOrderNo();
                $order->address_id          = $request->address_id;
                $order->payment_option_id   = $payment_option;
                $order->is_postpay          = ($request->postpay_enable)?$request->postpay_enable:0;
                $schedule_datetime_del      = NULL;
                if (isset($request->schedule_time) && !empty($request->schedule_time)) {
                    $schedule_datetime_del  =$request->schedule_time ;// Carbon::parse($request->schedule_time, $user->timezone)->setTimezone('UTC')->format('Y-m-d H:i:s');
                }
               
                $order->scheduled_date_time = $schedule_datetime_del;
                /*book for a friend*/
                $order->type                = $request->type;
                $order->friend_name         = $request->friendName;
                $order->friend_phone_number = $request->friendPhoneNumber;
                $order->luxury_option_id    = $luxury_option->id;
                $order->save();

                // save pickup delivery task
                $order_location               = new OrderLocations();
                $order_location->order_id     = $order->id;
                $order_location->product_id   = $request->product_id;
                $order_location->vendor_id    = $request->vendor_id;
                $order_location->phone_number = $request->phone_number ?? null;
                $order_location->email        = $request->email ?? null;
                $order_location->tasks        = json_encode($request->tasks );
                $order_location->save();


                $clientCurrency = ClientCurrency::where('currency_id', $currency_id)->first();
                $vendor = Vendor::whereHas('product', function ($q) use ($request) {
                    $q->where('id', $request->product_id);
                })->select('*','id as vendor_id')->orderBy('created_at', 'asc')->first();
                $vendor_id                = $vendor->id;
                $product                  = Product::where('id',$request->product_id)->with('pimage', 'variants', 'taxCategory.taxRate', 'addon')->first();
                $total_delivery_fee       = 0;
                $delivery_fee             = 0;
                $vendor_payable_amount    = 0;
                $vendor_discount_amount   = 0;
                $order_vendor             = new OrderVendor;
                $order_vendor->status     = 0;
                $order_vendor->user_id    = $user->id;
                $order_vendor->order_id   = $order->id;
                $order_vendor->vendor_id  = $vendor->id;
                $order_vendor->save();
                $variant                  = $product->variants->where('product_id', $request->product_id)->first();
                $variant->price           = $request->amount;
                $variant->toll_price      = $request->tollamount;
                $quantity_price           = 0;
                $divider                  = (empty($clientCurrency->doller_compare) || $clientCurrency->doller_compare < 0) ? 1 : $clientCurrency->doller_compare;
                $divider                  = isset($divider) ? $divider : 1;
                $price_in_currency        = $request->amount / $divider;
                $price_in_dollar_compare  = $price_in_currency * $divider;
                $quantity_price           = $price_in_dollar_compare * 1;
                $payable_amount           = $payable_amount + $quantity_price;
                $vendor_payable_amount    = $vendor_payable_amount + $quantity_price;
                $product_taxable_amount   = 0;
                $product_payable_amount   = 0;
                $vendor_taxable_amount    = 0;
                if ($product['taxCategory']) {
                    foreach ($product['taxCategory']['taxRate'] as $tax_rate_detail) {
                        $rate                  = round($tax_rate_detail->tax_rate);
                        $tax_amount            = ($price_in_dollar_compare * $rate) / 100;
                        $product_tax           = $quantity_price * $rate / 100;
                        $taxable_amount        = $taxable_amount + $product_tax;
                        $payable_amount        = $payable_amount + $product_tax;
                        $vendor_payable_amount = $vendor_payable_amount;
                    }
                }
                $vendor_taxable_amount              += $taxable_amount;
                $total_amount                       += $variant->price;
                $order_product                       = new OrderProduct;
                $order_product->order_vendor_id      = $order_vendor->id;
                $order_product->order_id             = $order->id;
                $order_product->price                = $variant->price;
                $order_product->toll_price           = $variant->toll_price;
                $order_product->quantity             = 1;
                $order_product->vendor_id            = $vendor->id;
                $order_product->product_id           = $product->id;
                $order_product->created_by           = null;
                $order_product->variant_id           = $variant->id;
                $order_product->product_name         = $product->sku;
                $order_product->no_seats_for_pooling = (isset($request->is_cab_pooling) && $request->is_cab_pooling== 1 && isset($request->no_seats_for_pooling))?$request->no_seats_for_pooling:0;
                $order_product->is_cab_pooling       = isset($request->is_cab_pooling)?$request->is_cab_pooling:0;

                if(isset($request->user_product_order_form) && !empty($request->user_product_order_form))
                $user_product_order_form             = json_encode($request->user_product_order_form);
                else
                $user_product_order_form             = null;

                $order_product->user_product_order_form = $user_product_order_form;
                if ($product->pimage) {
                    $order_product->image            = $product->pimage->first() ? $product->pimage->first()->path : '';
                }
                $order_product->save();
                $coupon_id     = null;
                $coupon_name   = null;
                $actual_amount = $vendor_payable_amount;
                if ($request->coupon_id) {
                    $coupon      = Promocode::find($request->coupon_id);
                    $coupon_id   = $coupon->id;
                    $coupon_name = $coupon->name;
                    if ($coupon->promo_type_id == 2) {
                        $coupon_discount_amount  = $coupon->amount;
                        $total_discount         += $coupon_discount_amount;
                        $vendor_payable_amount  -= $coupon_discount_amount;
                        $vendor_discount_amount +=$coupon_discount_amount;
                    } else {
                        $coupon_discount_amount = ($quantity_price * $coupon->amount / 100);
                        $final_coupon_discount_amount = $coupon_discount_amount * $clientCurrency->doller_compare;
                        $total_discount += $final_coupon_discount_amount;
                        $vendor_payable_amount -=$final_coupon_discount_amount;
                        $vendor_discount_amount +=$final_coupon_discount_amount;
                    }
                }
                $total_toll_amount     +=(isset($request->tollamount))?$request->tollamount:0.00;
                $total_service_fee     +=(isset($request->servicechargeamount))?$request->servicechargeamount:0.00;

                $vendor_payable_amount +=(isset($request->tollamount))?$request->tollamount:0.00;
                $vendor_payable_amount +=(isset($request->servicechargeamount))?$request->servicechargeamount:0.00;

                $order_vendor->coupon_id = $coupon_id;
                $order_vendor->coupon_code = $coupon_name;
                $order_vendor->order_status_option_id = 1;
                $order_vendor->subtotal_amount = $actual_amount;
                $order_vendor->payable_amount = $vendor_payable_amount;
                $order_vendor->taxable_amount = $vendor_taxable_amount;
                $order_vendor->discount_amount= $vendor_discount_amount;
                $order_vendor->payment_option_id = $request->payment_option_id;
                $order_vendor->toll_amount = (isset($request->tollamount))?$request->tollamount:0.00;
                $order_vendor->service_fee_percentage_amount = (isset($request->servicechargeamount))?$request->servicechargeamount:0.00;
                $vendor_info = Vendor::where('id', $vendor_id)->first();
                if ($vendor_info) {
                    if (($vendor_info->commission_percent) != null && $vendor_payable_amount > 0) {
                        $order_vendor->admin_commission_percentage_amount = round($vendor_info->commission_percent * ($vendor_payable_amount / 100), 2);
                    }
                    if (($vendor_info->commission_fixed_per_order) != null && $vendor_payable_amount > 0) {
                        $order_vendor->admin_commission_fixed_amount = $vendor_info->commission_fixed_per_order;
                    }
                }
                $order_vendor->save();
                $order_status = new VendorOrderStatus();
                $order_status->order_id = $order->id;
                $order_status->vendor_id = $vendor_id;
                $order_status->order_status_option_id = 1;
                $order_status->order_vendor_id = $order_vendor->id;
                $order_status->save();

                $loyalty_points_earned = LoyaltyCard::getLoyaltyPoint($loyalty_points_used, $payable_amount);
                $order->total_amount = $total_amount;
                $order->total_discount = $total_discount;
                $order->taxable_amount = $taxable_amount;
                if ($loyalty_amount_saved > 0) {
                    if ($payable_amount < $loyalty_amount_saved) {
                        $loyalty_amount_saved =  $payable_amount;
                        $loyalty_points_used = $payable_amount * $redeem_points_per_primary_currency;
                    }
                }
                $order->total_delivery_fee   = $total_delivery_fee;
                $order->loyalty_points_used  = $loyalty_points_used;
                $order->loyalty_amount_saved = $loyalty_amount_saved;
                $order->total_toll_amount    = $total_toll_amount;
                $order->total_service_fee    = $total_service_fee;
                $finalAmount                 = $delivery_fee + $payable_amount - $total_discount - $loyalty_amount_saved + $total_toll_amount + $total_service_fee;
                if ($user) {
                    $now = Carbon::now()->toDateTimeString();
                    $user_subscription = SubscriptionInvoicesUser::with('features')
                        ->select('id', 'user_id', 'subscription_id')
                        ->where('user_id', $user->id)
                        ->where('end_date', '>', $now)
                        ->orderBy('end_date', 'desc')->first();
                    if (!empty($user_subscription)) {
                        foreach ($user_subscription->features as $feature) {
                            if ($feature->feature_id == 2) {
                                $finalAmount = $finalAmount - ($feature->percent_value * $finalAmount / 100);
                            }
                        }
                    }
                }

                $order->payable_amount = $finalAmount + $request->tip_amount;

                if(!empty($request->subscription_payable_amount)){
                    $order->subscription_discount = $request->amount - $request->subscription_payable_amount;
                }

                $order->loyalty_points_earned = $loyalty_points_earned['per_order_points'];
                $order->loyalty_membership_id = $loyalty_points_earned['loyalty_card_id'];
                if (($request->has('transaction_id')) && (!empty($request->transaction_id))) {
                    $order->payment_status = 1;
                }

                $pickupAttributes = [];
                $dropoffAttributes = [];
                if(@$request->pickupAttributes){
                    $pickupAttributes = json_encode($request->pickupAttributes);
                }
                if(@$request->dropoffAttributes){
                    $dropoffAttributes = json_encode($request->dropoffAttributes);
                }
                $order->pickup_attribute = $pickupAttributes;
                $order->dropoff_attribute = $dropoffAttributes;
               
                $order->save();

                if (($request->payment_option_id != 1) && ($request->payment_option_id != 2) && ($request->has('transaction_id')) && (!empty($request->transaction_id))) {
                    $payment = new Payment();
                    $payment->date = date('Y-m-d');
                    $payment->order_id = $order->id;
                    $payment->transaction_id = $request->transaction_id;
                    $payment->balance_transaction = $order->payable_amount;
                    $payment->type = 'pickup/delivery';
                    $payment->save();
                }
            }
            $order['route'] = route('front.booking.details',$order->order_number);
            $data = [];
            $data['status'] = 200;
            $data['message'] =  'Order Placed';
            $data['data'] = $order;
            return $data;
        }
    }

    // place Request To Dispatch
    public function placeRequestToDispatch($request,$order,$vendor){
        try {
            $pickupAttributes = [];
            $dropoffAttributes = [];
            if(@$request->pickupAttributes){
                $pickupAttributes = json_encode($request->pickupAttributes);
            }
            if(@$request->pickupAttributes){
                $dropoffAttributes = json_encode($request->dropoffAttributes);
            }
         
            $meta_data = '';
            $tasks = array();
            $dispatch_domain = $this->checkIfPickupDeliveryOn();
            $customer = User::find($order->user_id);
            $wallet = $customer->wallet;

            if ($dispatch_domain && $dispatch_domain != false) {
                if ($request->payment_option_id == 1) {
                    $cash_to_be_collected = 'Yes';
                    $payable_amount = $order->payable_amount;
                } else {
                    $cash_to_be_collected = 'No';
                    $payable_amount = 0.00;

                }
            //   // Log::info($cash_to_be_collected);
                $unique = $customer->code;
                $team_tag = $unique."_".$vendor;
                $dynamic = uniqid($order->id.$vendor);
                $product = Product::find($request->product_id);
                $order_agent_tag = $product->tags??'';
                $client_do = Client::where('code',$unique)->first();
                $domain = '';
                if(!empty($client_do->custom_domain)){
                    $domain = $client_do->custom_domain;
                }else{
                    $domain = $client_do->sub_domain.env('SUBMAINDOMAIN');
                }
                $call_back_url = "https://".$domain."/dispatch-pickup-delivery/".$dynamic;

                $type=$request->type??0;
                $friendName=$request->friendName?? null;
                $friendPhoneNumber=$request->friendPhoneNumber?? null;
                if(empty($friendPhoneNumber)){
                    $type=0;
                }

                $task_type = 'now';
                if($request->has('task_type')){
                    $task_type = $request->task_type;
                }elseif(!empty($order->scheduled_date_time)){
                    $task_type = 'schedule';
                }

                if ($customer->dial_code == "971") {
                    // $customerno = '+' . $customer->dial_code . "0" . $customer->phone_number;
                    $customerno = "0" . $customer->phone_number;
                } else {
                    // $customerno = ($customer->phone_number) ? '+' . $customer->dial_code . $customer->phone_number : rand(111111, 11111) ;
                    $customerno = ($customer->phone_number) ? $customer->phone_number : rand(111111, 11111);
                }
                $order_vendor = OrderVendor::where(['order_id' => $order->id,'vendor_id' => $vendor])->first();
                $client = Client::orderBy('id', 'asc')->first();

                $user = Auth::user();
                if(empty($user->timezone))
                {
                    $client_timezone = DB::table('clients')->first('timezone');
                    $user->timezone = $client_timezone->timezone ?? $user->timezone;
                }
                $schedule_datetime_del = NULL;
                if (isset($request->schedule_time) && !empty($request->schedule_time)) {
                    $schedule_datetime_del = $request->schedule_time;//Carbon::parse($request->schedule_time, $user->timezone)->setTimezone('UTC')->format('Y-m-d H:i:s');
                }

                $client_preferences_addional = ClientPreferenceAdditional::pluck('key_value','key_name');

                if(isset($client_preferences_addional['pickup_notification_before']) && $client_preferences_addional['pickup_notification_before'] == 1)
                {
                    $notify_hour = $client_preferences_addional['pickup_notification_before_hours'] ?? 1;
                    $reminder_hour = $client_preferences_addional['pickup_notification_before2_hours'] ?? 1;
                }

                $postdata =  [
                    'order_number' =>  $order->order_number,
                    'barcode' => '',
                    'allocation_type' => $request->unique_id ? 'notify' : 'a',
                    'task' => $request->tasks,
                    'order_team_tag' => $team_tag,
                    'task_type' => $task_type,
                    'order_agent_tag' => $order_agent_tag,
                    'call_back_url' => $call_back_url??null,
                    'customer_email' => $customer->email ?? '',
                    'cash_to_be_collected' => $payable_amount??0.00,
                    'schedule_time' => $schedule_datetime_del ?? null,
                    'task_description' => null,
                    'order_time_zone' => $request->order_time_zone ??null,
                    'customer_name' => $customer->name ?? 'Dummy Customer',
                    'recipient_email' => $request->email ?? $customer->email,
                    'recipient_phone' => $request->phone_number ?? $customerno,
                    'customer_phone_number' => $customerno ?? rand(111111,11111),
                    'customer_dial_code' => $customer->dial_code ?? null,
                    'type'=>$type,
                    'friend_name'=>$friendName,
                    'friend_phone_number'=>$friendPhoneNumber,
                    'vendor_id' => $vendor,
                    'order_vendor_id' => $order_vendor->id,
                    'dbname' => $client->database_name,
                    'order_id' => $order->id,
                    'customer_id' => $order->user_id,
                    'user_icon' => $customer->image,
                    'toll_passes' => 'IN_FASTAG',
                    'VehicleEmissionType' => 'GASOLINE',
                    'travelMode' => 'TAXI',
                    'no_seats_for_pooling' => (isset($request->is_cab_pooling) && $request->is_cab_pooling== 1 && isset($request->no_seats_for_pooling))?$request->no_seats_for_pooling:0,
                    'is_cab_pooling' => isset($request->is_cab_pooling)?$request->is_cab_pooling:0,
                    'available_seats' => $product->seats_for_booking,
                    'driver_id' => $request->driver_id ?? null,
                    'driver_unique_id' => $request->unique_id ?? null,
                    'tip_amount' => $request->tip_amount ?? null,
                    'notify_hour' => $notify_hour ?? 0,
                    'reminder_hour' => $reminder_hour ?? 0,
                    'app_call' => 0,
                    'call_notification' => 0,
                    'pickupAttributes' => $pickupAttributes,
                    'dropoffAttributes' => $dropoffAttributes
                ];

                $client = new GClient(['headers' => ['personaltoken' => $dispatch_domain->pickup_delivery_service_key,'shortcode' => $dispatch_domain->pickup_delivery_service_key_code,'content-type' => 'application/json']]);
                $url = $dispatch_domain->pickup_delivery_service_key_url;
                $res = $client->post($url.'/api/task/create',['form_params' => ($postdata)]);
                $response = json_decode($res->getBody(), true);
                if ($response && isset($response['task_id']) && $response['task_id'] > 0) {
                    $dispatch_traking_url = $response['dispatch_traking_url']??'';
                    $up_web_hook_code = OrderVendor::where(['order_id' => $order->id,'vendor_id' => $vendor])
                                    ->update(['web_hook_code' => $dynamic,'dispatch_traking_url' => $dispatch_traking_url]);
                    $response['dispatch_traking_url'] = $dispatch_traking_url;
                    $or_ids = OrderVendor::where(['order_id' => $order->id,'vendor_id' => $vendor])->with(['vendor'])->first();

                    $update_vendor = VendorOrderStatus::updateOrCreate([
                        'order_id' =>  $order->id,
                        'order_status_option_id' => 2,
                        'vendor_id' =>  $vendor,
                        'order_vendor_id' =>  $or_ids->id]);

                    OrderVendor::where('vendor_id', $vendor)->where('order_id', $order->id)->update(['order_status_option_id' => 2,'dispatcher_status_option_id' => 1]);

                    $update = VendorOrderDispatcherStatus::updateOrCreate(['dispatcher_id' => null,
                    'order_id' =>  $order->id,
                    'dispatcher_status_option_id' =>  1,
                    'vendor_id' =>  $vendor]);

                    if ($request->payment_option_id == 2){
                        $wal =   $wallet->forceWithdrawFloat($order->payable_amount, ['Wallet has been <b>debited</b> for order number <b>' . $order->order_number . '</b>']);
                    }
                 return $response;
                }
                return $response;
            }
        }catch(\Exception $e){
                $data = [];
                $data['status'] = 400;
                $data['message'] =  $e->getMessage();
                return $data;
            }
    }




      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function postPromoCodeList(Request $request){
        try {
            $promo_codes = new \Illuminate\Database\Eloquent\Collection;
            $vendor_id = $request->vendor_id;
            $validator = $this->validatePromoCodeList();
            if($validator->fails()){
                return $this->errorResponse($validator->messages(), 422);
            }
            $vendor = Vendor::where('id', $request->vendor_id)->first();
            if(!$vendor){
                return response()->json(['error' => 'Invalid vendor id.'], 404);
            }
            $now = Carbon::now()->toDateTimeString();
            $product_ids = Product::where('vendor_id', $request->vendor_id)->where('id', $request->product_id)->pluck("id");
            $cart_products = Product::with(['variant' => function($q){
                            $q->select('sku', 'product_id', 'quantity', 'price', 'barcode');
                        }])->where('vendor_id', $request->vendor_id)->where('id', $request->product_id)->get();
            //$total_minimum_spend = 0;
            // foreach ($cart_products as $cart_product) {
            //     $total_minimum_spend += $cart_product->variant->first() ? $cart_product->variant->first()->price * 1 : 0;
            // }
            $total_minimum_spend = $request->amount??0;
            if($product_ids){
                $promo_code_details = PromoCodeDetail::whereIn('refrence_id', $product_ids->toArray())->pluck('promocode_id');
                if($promo_code_details->count() > 0){
                    $result1 = Promocode::whereIn('id', $promo_code_details->toArray())->whereDate('expiry_date', '>=', $now)->where('minimum_spend','<=',$total_minimum_spend)->where('maximum_spend','>=',$total_minimum_spend)->where('restriction_on', 0)->where('restriction_type', 0)->where('is_deleted', 0)->get();
                    $promo_codes = $promo_codes->merge($result1);
                }

                $vendor_promo_code_details = PromoCodeDetail::whereHas('promocode')->where('refrence_id', $vendor_id)->pluck('promocode_id');
                $result2 = Promocode::whereIn('id', $vendor_promo_code_details->toArray())->where('restriction_on', 1)->whereHas('details', function($q) use($vendor_id){
                    $q->where('refrence_id', $vendor_id);
                })->where('restriction_on', 1)->where('is_deleted', 0)->where('minimum_spend','<=',$total_minimum_spend)->where('maximum_spend','>=',$total_minimum_spend)->whereDate('expiry_date', '>=', $now)->get();
                $promo_codes = $promo_codes->merge($result2);


            }
            return $this->successResponse($promo_codes, '', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode());
        }
    }

    public function postVerifyPromoCode(Request $request){
        try {
            $validator = $this->validatePromoCode();
            if($validator->fails()){
                return $this->errorResponse($validator->messages(), 422);
            }
            $vendor = Vendor::where('id', $request->vendor_id)->first();
            if(!$vendor){
                return response()->json(['error' => 'Invalid vendor id.'], 404);
            }

            $cart_detail = Promocode::where('id', $request->coupon_id)->first();
            if(!$cart_detail){
                return $this->errorResponse('Invalid Promocode Id', 422);
            }

            if($cart_detail->promo_type_id == 2){
                $cart_detail['new_amount'] = $cart_detail->amount;
                if($cart_detail['new_amount'] < 0)
                $cart_detail['new_amount'] = 0.00;
                $cart_detail['currency_symbol'] = Session::get('currencySymbol');
            }
            if($cart_detail->promo_type_id == 1){
                $cart_detail['new_amount'] = ($request->amount * ($cart_detail->amount/100));
                if($cart_detail['new_amount'] < 0)
                $cart_detail['new_amount'] = 0.00;
                $cart_detail['currency_symbol'] = Session::get('currencySymbol');
            }
            return $this->successResponse($cart_detail, 'Promotion Code Used Successfully.', 201);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode());
        }
    }
    public function postRemovePromoCode(Request $request){
        try {
            $response = ['currency_symbol' => Session::get('currencySymbol')];
            return $this->successResponse($response, 'Promotion Code Removed Successfully.', 201);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode());
        }
    }

    public function validatePromoCodeList(){
        return Validator::make(request()->all(), [
            'vendor_id' => 'required',
        ]);
    }

    public function validatePromoCode(){
        return Validator::make(request()->all(), [
            'vendor_id' => 'required',
            'coupon_id' => 'required',
            'amount' => 'required'
        ]);
    }


    /**
     * ratings details
    */
    public function getProductOrderForm(Request $request){
        try {
            $langId = Auth::user()->language;
            if(empty($langId))
            $langId = ClientLanguage::orderBy('is_primary','desc')->value('language_id');

            $product_faqs = ProductFaq::where('product_id',$request->product_id)->with(['translations' => function ($qs) use($langId){
                $qs->where('language_id',$langId);
            }])->get();

            if(isset($product_faqs)){

                if ($request->ajax()) {
                 return \Response::json(\View::make('frontend.modals.product-order-form', array('product_faqs'=>  $product_faqs))->render());
                }

            }
            return \Response::json(\View::make('frontend.modals.product-order-form', array('product_faqs'=>  $product_faqs))->render());

            return $this->errorResponse('Invalid product form ', 404);

        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode());
        }
    }

    public function createBidRideRequest(Request $request)
    {
        {
            DB::beginTransaction();
            try 
            {
                $vendor = Vendor::where('id', $request->vendor_id)->first();
                $product = Product::where('id', $request->product_id)->first();

                if(!$vendor || !$product){
                    return response()->json(['status' => 201, 'message' => __('No record found.')], 404);
                }
    
                $getAdditionalPreference = getAdditionalPreference(['bid_expire_time_limit_seconds']);
                $expiryseconds = ($getAdditionalPreference['bid_expire_time_limit_seconds'] > 0) ? $getAdditionalPreference['bid_expire_time_limit_seconds'] : 30;
                
    
                $UserBidRideRequest                         = new UserBidRideRequest();
                $UserBidRideRequest->user_id                = Auth::user()->id;
                $UserBidRideRequest->product_id             = $request->product_id;
                $UserBidRideRequest->vendor_id              = $request->vendor_id;
                $UserBidRideRequest->tasks                  = json_encode($request->tasks);
                $UserBidRideRequest->requested_price        = $request->requested_price;
                $UserBidRideRequest->web_hook_code          = uniqid(Auth::user()->id.$request->vendor_id);
                $UserBidRideRequest->expired_at             = Carbon::now()->addSeconds($expiryseconds)->format('Y-m-d H:i:s');
                $UserBidRideRequest->save();
                
                $request_to_dispatch = $this->placeRequestForDriverBidsToDispatch($request, $product, $UserBidRideRequest);
                if($UserBidRideRequest){
                    DB::commit();
                    return response()->json(['status' => 200,'data' => $UserBidRideRequest, 'message' => "Request created, Please wait a while till someone respond to your request."], 200);
                }else{
                    DB::rollback();
                    return response()->json(['status' => 201,'message' => "Error, Something went wrong."], 400);
                }
            }
            catch(\Exception $e)
            {
                DB::rollback();
                return response()->json(['status' => 201,'message' => "Error, Something went wrong. ".$e->getMessage() ], 400);
            }
        }
    }

    public function placeRequestForDriverBidsToDispatch($request, $product, $UserBidRideRequest){
        try 
        {
            $getAdditionalPreference = getAdditionalPreference(['bid_expire_time_limit_seconds']);
            $expiryseconds = ($getAdditionalPreference['bid_expire_time_limit_seconds'] > 0) ? $getAdditionalPreference['bid_expire_time_limit_seconds'] : 30;

            $dispatch_domain = $this->checkIfPickupDeliveryOn();
            $customer = Auth::user();
            if($dispatch_domain && $dispatch_domain != false && !empty($UserBidRideRequest)) 
            {
                $unique = Auth::user()->code;
                $client_do = Client::orderBy('id', 'asc')->first();

                if(!empty($client_do->custom_domain)){
                    $domain = $client_do->custom_domain;
                }else{
                    $domain = $client_do->sub_domain.env('SUBMAINDOMAIN');
                }
                
                $call_back_url = "https://".$domain."/dispatch/driver/bids/update/".$UserBidRideRequest->web_hook_code;
                
                $postdata =  [
                            'tasks'                   => $request->tasks,
                            'call_back_url'           => $call_back_url??null,
                            'agent_tag'               => $product->tags ?? '',
                            'bid_id'                  => $UserBidRideRequest->id,
                            'db_name'                 => $client_do->database_name,
                            'client_code'             => $client_do->code,
                            'requested_price'         => $UserBidRideRequest->requested_price,
                            'expired_at'              => $UserBidRideRequest->expired_at,
                            'expire_seconds'          => $expiryseconds,
                            'customer_name'           => $customer->name,
                            'customer_image'          => $customer->image['proxy_url'].'100/100'.$customer->image['image_path'],
                            'minimum_requested_price' => $request->min_requested_price,
                            'maximum_requested_price' => $request->max_requested_price,
                        ];


                $client = new GClient(['headers' => ['personaltoken' => $dispatch_domain->pickup_delivery_service_key,
                                                    'shortcode' => $dispatch_domain->pickup_delivery_service_key_code,
                                                    'content-type' => 'application/json']
                                                        ]);
                $url = $dispatch_domain->pickup_delivery_service_key_url;
                $res = $client->post(
                    $url.'/api/bidriderequest/notifications',
                    ['form_params' => (
                            $postdata
                        )]
                );
                $response = json_decode($res->getBody(), true);
                return $response;
            }
        }
        catch(\Exception $e)
        {
            $data = [];
            $data['status'] = 400;
            $data['message'] =  $e->getMessage();
            return $data;
        }
    }

    public function getBidsRelatedToOrderRide(Request $request)
    {
        try
        {
            $getAdditionalPreference = getAdditionalPreference(['bid_expire_time_limit_seconds']);
            $order_bid_id = $request->order_id;
            $task_type    = $request->task_type;
            $biddata      = PickDropDriverBid::where('order_bid_id', $order_bid_id)->where(function($q) use ($task_type){
                if(isset($task_type)){
                    $q->where('task_type', $task_type);
                }
            })->where('expired_at', '>', now()->format('Y-m-d H:i:s'))->where('status', 0)->get();
            return $this->successResponse(['biddata' => $biddata, 'bid_expire_time_limit_seconds' => $getAdditionalPreference['bid_expire_time_limit_seconds']], 200);
        }
        catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $this->errorResponse(__('Something went wrong, Please try again.'), 400);
        }
    }

    public function acceptBidsRelatedToBidRideOrderRide(Request $request)
    {
        try
        {
            $bid_id       = $request->bid_id;
            $update       = PickDropDriverBid::where('id', $bid_id)->update(['status' => 1]);
            return $this->successResponse($update, "Request accepted successfully", 200);
        }
        catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $this->errorResponse(__('Something went wrong, Please try again.'), 400);
        }
    }
}
