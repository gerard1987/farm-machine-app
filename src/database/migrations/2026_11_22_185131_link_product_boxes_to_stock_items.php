<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Link product boxes to a stock item instead of a product, and track when stock items are sold.
     *
     * Boxes that held a product keep it: they are linked to a stock item of that product,
     * which is created when the product has no free stock item.
     */
    public function up(): void
    {
        $productIdPerBox = DB::table('product_boxes')->whereNotNull('product_id')->pluck('product_id', 'id');

        Schema::table('stocks', function (Blueprint $table) {
            $table->timestamp('sold_at')->nullable()->after('product_id');
        });

        Schema::table('product_boxes', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropUnique(['product_id']);
            $table->dropColumn('product_id');
        });

        Schema::table('product_boxes', function (Blueprint $table) {
            $table->foreignId('stock_id')->nullable()->unique()->after('product_type_id')->constrained()->nullOnDelete();
        });

        foreach ($productIdPerBox as $productBoxId => $productId) {
            $stockId = DB::table('stocks')
                ->where('product_id', $productId)
                ->whereNull('sold_at')
                ->whereNotIn('id', DB::table('product_boxes')->whereNotNull('stock_id')->select('stock_id'))
                ->orderBy('id')
                ->value('id')
                ?? DB::table('stocks')->insertGetId([
                    'product_id' => $productId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::table('product_boxes')->where('id', $productBoxId)->update(['stock_id' => $stockId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $productIdPerBox = DB::table('product_boxes')
            ->join('stocks', 'stocks.id', '=', 'product_boxes.stock_id')
            ->pluck('stocks.product_id', 'product_boxes.id');

        Schema::table('product_boxes', function (Blueprint $table) {
            $table->dropForeign(['stock_id']);
            $table->dropUnique(['stock_id']);
            $table->dropColumn('stock_id');
        });

        Schema::table('product_boxes', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->unique()->after('product_type_id')->constrained()->nullOnDelete();
        });

        foreach ($productIdPerBox->unique() as $productBoxId => $productId) {
            DB::table('product_boxes')->where('id', $productBoxId)->update(['product_id' => $productId]);
        }

        Schema::table('stocks', function (Blueprint $table) {
            $table->dropColumn('sold_at');
        });
    }
};
