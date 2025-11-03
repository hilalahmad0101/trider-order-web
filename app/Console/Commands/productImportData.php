<?php

namespace App\Console\Commands;

use DB;
use Log;
use Config;
use App\Models\Product;
use App\Models\Category;
use App\Models\CategoryHistory;
use App\Models\CsvProductImport;
use Illuminate\Support\Str;
use App\Models\VendorMedia;
use App\Models\Client;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ClientLanguage;
use App\Models\ProductCategory;
use Illuminate\Console\Command;
use App\Models\ProductTranslation;
use App\Models\Category_translation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class productImportData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    private $folderName = 'prods';
    protected $signature = 'command:productImportData';



    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        // Only set a default value here
        $this->folderName = 'prods';
    }

    public function handle()
    {
        try {
            $this->info('Chat Cron Starting...');

            // ✅ Safe to query here, migrations are done
            $code = Client::orderBy('id', 'asc')->value('code');
            if ($code) {
                $this->folderName = '/' . $code . '/prods';
            }

            $clients = Client::orderBy('id', 'ASC')->get();
            foreach ($clients as $client) {
                try {
                    $database_name = 'royo_' . $client->database_name;
                    $query = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME =  ?";
                    $db = DB::select($query, [$database_name]);

                    if ($db) {
                        $default = [
                            'driver' => env('DB_CONNECTION', 'mysql'),
                            'host' => env('DB_HOST'),
                            'port' => env('DB_PORT'),
                            'database' => $database_name,
                            'username' => env('DB_USERNAME'),
                            'password' => env('DB_PASSWORD'),
                            'charset' => 'utf8mb4',
                            'collation' => 'utf8mb4_unicode_ci',
                            'prefix' => '',
                            'prefix_indexes' => true,
                            'strict' => false,
                            'engine' => null
                        ];

                        Config::set("database.connections.$database_name", $default);
                        Config::set("client_id", $client->id);
                        Config::set("client_connected", true);
                        Config::set("client_data", $client);

                        DB::setDefaultConnection($database_name);
                        DB::purge($database_name);

                        $this->info("client requests $client->domain_name");

                        \App\Models\CsvProductImport::where('type', 1)
                            ->chunk(10, function ($requests) use ($client) {
                                foreach ($requests as  $request_data) {
                                    // your existing logic...
                                }
                            });
                    }
                } catch (\Exception $ex) {
                    $this->info($ex->getMessage());
                    continue;
                }
            }
        } catch (\Exception $e) {
            $this->error('Main error: ' . $e->getMessage());
        }
    }

    private function generateBarcodeNumber()
    {
        $random_string = substr(md5(microtime()), 0, 14);
        while (ProductVariant::where('barcode', $random_string)->exists()) {
            $random_string = substr(md5(microtime()), 0, 14);
        }
        return $random_string;
    }
}
