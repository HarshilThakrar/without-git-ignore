<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddImageIntoCookieSetting extends Migration
{
    public function up()
    {
        Schema::table('cookie_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('cookie_settings', 'image')) {
                $table->string('image')->default('frontend/infixlmstheme/img/icon/cookies_icon.svg');
            }
        });

        $setting = \Modules\Setting\Entities\CookieSetting::first();

        if ($setting) {
            $setting->btn_text = 'I Accept';
            $setting->text_color = '#F8D4BE';
            $setting->bg_color = '#FFEDE2';
            $setting->image = 'frontend/infixlmstheme/img/icon/cookies_icon.svg'; // ✅ add this line
            $setting->save();
        }
    }

    public function down()
    {
        Schema::table('cookie_settings', function (Blueprint $table) {
            if (Schema::hasColumn('cookie_settings', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
}
