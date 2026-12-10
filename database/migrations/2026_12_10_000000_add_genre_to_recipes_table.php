<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            // 値の定義は App\Enums\Genre。DB の enum 型にはせず、文字列で持つ(追加時にマイグレーション不要)
            $table->string('genre')->nullable()->index()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropIndex(['genre']);
            $table->dropColumn('genre');
        });
    }
};
