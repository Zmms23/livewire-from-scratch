<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('greetings', function (Blueprint $table) {
            if (! Schema::hasColumn('greetings', 'greeting')) {
                $table->string('greeting')->nullable()->after('id');
            }
        });

        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasColumn('articles', 'title')) {
                $table->string('title')->nullable()->after('id');
            }

            if (! Schema::hasColumn('articles', 'body')) {
                $table->text('body')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('greetings', function (Blueprint $table) {
            if (Schema::hasColumn('greetings', 'greeting')) {
                $table->dropColumn('greeting');
            }
        });

        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasColumn('articles', 'body')) {
                $table->dropColumn('body');
            }

            if (Schema::hasColumn('articles', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};
