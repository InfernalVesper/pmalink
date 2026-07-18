<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Pterodactyl\BlueprintFramework\Libraries\ExtensionLibrary\Admin\BlueprintAdminLibrary as BlueprintExtensionLibrary;

return new class extends Migration
{
    public function up(): void
    {
        $blueprint = app(BlueprintExtensionLibrary::class);

        // Empty by default - the dashboard component treats an empty URL as
        // "not configured yet" and renders nothing, so installing this
        // extension is a no-op until the admin fills in the settings page.
        $blueprint->dbSetMany('{identifier}', [
            'phpmyadmin_url' => '',
        ]);
    }

    public function down(): void
    {
        DB::table('settings')->where('key', 'like', '{identifier}::%')->delete();
    }
};
