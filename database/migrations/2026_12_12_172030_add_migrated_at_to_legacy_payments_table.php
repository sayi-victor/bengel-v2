<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = "legacy";

    public function up(): void
    {
        Schema::connection("legacy")->table("payments", function (Blueprint $table) {
            $table->timestamp("migrated_at")->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::connection("legacy")->table("payments", function (Blueprint $table) {
            $table->dropIndex(["migrated_at"]);
            $table->dropColumn("migrated_at");
        });
    }
};
