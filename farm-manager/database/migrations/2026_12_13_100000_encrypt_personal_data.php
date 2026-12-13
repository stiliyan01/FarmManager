<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Личните данни (име, имейл, телефон) се пазят криптирани чрез encrypted cast.
 * Криптираният текст е дълъг, затова колоните стават text. Уникалността и
 * търсенето по имейл минават през email_hash.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->text('name')->change();
            $table->text('email')->change();
            $table->text('phone')->nullable()->change();
            $table->string('email_hash', 64)->nullable()->unique()->after('email');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->text('email')->change();
            $table->string('email_hash', 64)->nullable()->index()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropIndex(['email_hash']);
            $table->dropColumn('email_hash');
            $table->string('email')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email_hash']);
            $table->dropColumn('email_hash');
            $table->string('name')->change();
            $table->string('email')->change();
            $table->string('phone')->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('email');
        });
    }
};
