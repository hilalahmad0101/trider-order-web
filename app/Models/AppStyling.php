<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppStyling extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type'];

    public function styleOption()
    {
        // Only the selected option, avoid null errors later
        return $this->hasOne(AppStylingOption::class)->where('is_selected', 1);
    }

    public static function getSelectedData()
    {
        $app_styles_array = [];

        // Eager-load selected option (limits columns to what we use)
        $app_styles = self::select('id', 'name')
            ->with(['styleOption' => function ($q) {
                $q->select('id', 'app_styling_id', 'name', 'template_id', 'is_selected');
            }])
            ->get();

        foreach ($app_styles as $app_style) {
            $key_name   = str_replace(' ', '_', strtolower($app_style->name));
            $isTemplate = in_array($app_style->name, ['Tab Bar Style', 'Home Page Style']);

            if ($isTemplate) {
                $value = optional($app_style->styleOption)->template_id ?? 3;     // sensible default
            } else {
                $value = optional($app_style->styleOption)->name ?? 'Default';    // sensible default
            }

            $app_styles_array[] = [
                'key'   => $key_name,
                'value' => $value,
            ];
        }

        return $app_styles_array;
    }
}

