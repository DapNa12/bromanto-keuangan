<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexesToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->index(['user_id', 'transaction_date'], 'transactions_user_date_idx');
            $table->index(['user_id', 'type', 'transaction_date'], 'transactions_user_type_date_idx');
            $table->index(['user_id', 'category_id', 'transaction_date'], 'transactions_user_cat_date_idx');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_user_date_idx');
            $table->dropIndex('transactions_user_type_date_idx');
            $table->dropIndex('transactions_user_cat_date_idx');
        });
    }
}
