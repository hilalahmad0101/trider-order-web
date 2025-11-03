<?php

namespace App\Http\Middleware;

use Cache;
use Config;
use Closure;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use App\Models\{Client, ClientPreference, Language, ClientLanguage, Currency, ClientCurrency, Product, Country};


class CustomDomain
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle($request, Closure $next)
{
    try {
        $path = $request->path();
        $domain = $request->getHost();
        $domain = str_replace(array('http://', '.test.com/login'), '', $domain);
        $subDomain = explode('.', $domain);
        $existRedis = Redis::get($domain);
        
        if (!$existRedis) {
            try {
                $client = Client::select('name', 'email', 'phone_number', 'is_deleted', 'is_blocked', 'logo', 'company_name', 'company_address', 'status', 'code', 'database_name', 'database_host', 'database_port', 'database_username', 'database_password', 'custom_domain', 'sub_domain')
                    ->where(function ($q) use ($domain, $subDomain) {
                        $q->where('custom_domain', $domain)
                            ->orWhere('sub_domain', $subDomain[0]);
                    })->first();

                    if($client){

                      
                      Redis::set($domain, json_encode($client->toArray()), 'EX', 36000);
                      $existRedis = Redis::get($domain);
                    }
            } catch (ModelNotFoundException $e) {
                // Client not found for this domain
                Log::warning('Client not found for domain: ' . $domain);
                // return redirect()->route('error_404');
            }
        }
        
        $callback = '';
        $redisData = json_decode($existRedis);
        
        if ($redisData) {
            $database_name = 'royo_' . $redisData->database_name;
            $database_host = !empty($redisData->database_host) ? $redisData->database_host : env('DB_HOST', '127.0.0.1');
            $database_port = !empty($redisData->database_port) ? $redisData->database_port : env('DB_PORT', '3306');
            $database_username = !empty($redisData->database_username) ? $redisData->database_username : env('DB_USERNAME', 'royoorders');
            $database_password = !empty($redisData->database_password) ? $redisData->database_password : env('DB_PASSWORD', '');
            
            $default = [
                'driver' => env('DB_CONNECTION', 'mysql'),
                'host' => $database_host,
                'port' => $database_port,
                'database' => $database_name,
                'username' => $database_username,
                'password' => $database_password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'prefix_indexes' => true,
                'strict' => false,
                'engine' => null
            ];
            
            try {
                Config::set("database.connections.$database_name", $default);
                Config::set("client_id", 1);
                Config::set("client_connected", true);
                Config::set("client_data", $redisData);
                DB::setDefaultConnection($database_name);
                DB::purge($database_name);
            } catch (Exception $e) {
                Log::error('Database connection error: ' . $e->getMessage());
                // return redirect()->route('error_404');
            }
            
            if (!empty($redisData->custom_domain)) {
                $domain = rtrim($redisData->custom_domain, "/");
                $domain = ltrim($domain, "https://");
                $callback = "https://" . $domain . '/auth/facebook/callback';
            } else {
                $sub_domain = rtrim($redisData->sub_domain, "/");
                $sub_domain = ltrim($sub_domain, "https://");
                $callback = "https://" . $sub_domain . ".royoorders.com/auth/facebook/callback";
            }
            
            try {
                $clientPreference = ClientPreference::where('client_code', $redisData->code)->first();
                if ($clientPreference) {
                    Config::set('FACEBOOK_CLIENT_ID', $clientPreference->fb_client_id);
                    Config::set('FACEBOOK_CLIENT_SECRET', $clientPreference->fb_client_secret);
                    Config::set('FACEBOOK_CALLBACK_URL', $callback);
                }
            } catch (Exception $e) {
                Log::warning('Error fetching client preferences: ' . $e->getMessage());
                // Continue without Facebook config
            }
            
            Session::put('client_config', $redisData);
            Session::put('login_user_type', 'client');

            // Set language
            try {
                $primeLang = ClientLanguage::select('language_id', 'is_primary')->where('is_primary', 1)->first();
                if (!Session::has('customerLanguage') || empty(Session::get('customerLanguage'))) {
                    if ($primeLang) {
                        Session::put('customerLanguage', $primeLang->language_id);
                    }
                }
                if (!Session::has('customerLanguage') || empty(Session::get('customerLanguage'))) {
                    $primeLang = Language::where('id', 1)->first();
                    Session::put('customerLanguage', 1);
                }
                $lang_detail = Language::where('id', Session::get('customerLanguage'))->first();
                if ($lang_detail) {
                    App::setLocale($lang_detail->sort_code);
                    Session::put('applocale', $lang_detail->sort_code);
                }
            } catch (Exception $e) {
                Log::warning('Error setting language: ' . $e->getMessage());
                // Set default language
                Session::put('customerLanguage', 1);
                Session::put('applocale', 'en');
            }

            // Set Currency
            try {
                $primeCurcy = ClientCurrency::join('currencies as cu', 'cu.id', 'client_currencies.currency_id')->where('client_currencies.is_primary', 1)->first();
                if ($primeCurcy) {
                    Session::put('client_primary_currency', $primeCurcy->iso_code);
                }
                
                if (!Session::has('customerCurrency') || empty(Session::get('customerCurrency'))) {
                    if ($primeCurcy) {
                        Session::put('customerCurrency', $primeCurcy->currency_id);
                        Session::put('currencySymbol', $primeCurcy->symbol);
                        Session::put('currencyMultiplier', $primeCurcy->doller_compare);
                    }
                }
                if (!Session::has('customerCurrency') || empty(Session::get('customerCurrency'))) {
                    $primeCurcy = Currency::where('id', 147)->first();
                    if ($primeCurcy) {
                        Session::put('customerCurrency', 147);
                        Session::put('currencySymbol', $primeCurcy->symbol);
                        Session::put('currencyMultiplier', 1);
                    }
                }
                $currency_detail = Currency::where('id', Session::get('customerCurrency'))->first();
                if ($currency_detail) {
                    Session::put('iso_code', $currency_detail->iso_code);
                }
            } catch (Exception $e) {
                Log::warning('Error setting currency: ' . $e->getMessage());
                // Set default currency
                Session::put('customerCurrency', 147);
                Session::put('currencySymbol', '$');
                Session::put('currencyMultiplier', 1);
            }

            // Client preferences
            $preferData = array();
            if (isset($clientPreference)) {
                $preferData = $clientPreference;
            }

            try {
                $cl = Client::first();
                $getAdminCurrentCountry = null;
                if ($cl && $cl->country_id) {
                    $getAdminCurrentCountry = Country::where('id', '=', $cl->country_id)->first();
                }
                
                if (!empty($getAdminCurrentCountry)) {
                    $countryCode = $getAdminCurrentCountry->code;
                    $phoneCode = $getAdminCurrentCountry->phonecode;
                } else {
                    $countryCode = '';
                    $phoneCode = '';
                }
            } catch (Exception $e) {
                Log::warning('Error fetching country data: ' . $e->getMessage());
                $countryCode = '';
                $phoneCode = '';
            }

            $vendor_mode_count = 0;
            $single_vendor_type = "delivery";
            $enabled_vendor_types = [];

            if ($clientPreference) {
                foreach (config('constants.VendorTypes') as $vendor_typ_key => $vendor_typ_value) {
                    $clientVendorTypes = $vendor_typ_key . '_check';

                    if (isset($clientPreference->$clientVendorTypes) && $clientPreference->$clientVendorTypes == 1) {
                        if ($vendor_mode_count == 0) {
                            $single_vendor_type = $vendor_typ_key == "dinein" ? 'dine_in' : $vendor_typ_key;
                        }
                        $enabled_vendor_types[] = $vendor_typ_key == "dinein" ? 'dine_in' : $vendor_typ_key;
                        $vendor_mode_count++;
                    }
                }
            }

            if (empty(Session::get('vendorType'))) {
                Session::put('vendorType', $single_vendor_type);
            }
            if (!in_array(Session::get('vendorType'), $enabled_vendor_types)) {
                Session::put('vendorType', $single_vendor_type);
            }
            if (empty(Session::get('selectedAddress'))) {
                Session::put('selectedAddress', @$clientPreference->Default_location_name);
            }

            if ($vendor_mode_count == 1) {
                Session::forget('vendorType');
                Session::put('vendorType', $single_vendor_type);
            }

            Session::put('default_country_code', $countryCode);
            Session::put('default_country_phonecode', $phoneCode);
            Session::put('preferences', $preferData);
            
            if ($cl) {
                $cl->logo_image_url = $cl ? $cl->logo['original'] : ' ';
                Session::put('clientdata', $cl);
            }
        } else {
            // return redirect()->route('error_404');
        }
        
        return $next($request);
        
    } catch (Exception $e) {
        // Log the general error and redirect to 404
        Log::error('Middleware error: ' . $e->getMessage());
        // return redirect()->route('error_404');
    }
}
}
