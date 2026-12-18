<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->boolean('is_seen_by_admin')->default(false)->after('status');
            $table->string('delivery_method', 40)->default('standard')->after('payment_status');
            $table->string('payment_reference', 120)->nullable()->after('payment_method');
            $table->string('razorpay_order_id', 100)->nullable()->after('payment_reference');
            $table->string('razorpay_payment_id', 100)->nullable()->after('razorpay_order_id');
            $table->string('razorpay_signature', 200)->nullable()->after('razorpay_payment_id');
            $table->string('courier_provider', 60)->nullable()->after('delivery_method');
            $table->string('shiprocket_order_id', 80)->nullable()->after('courier_provider');
            $table->string('shiprocket_shipment_id', 80)->nullable()->after('shiprocket_order_id');
            $table->string('awb_code', 80)->nullable()->after('shiprocket_shipment_id');
            $table->string('tracking_url', 400)->nullable()->after('awb_code');

            $table->index(['is_seen_by_admin', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['is_seen_by_admin', 'created_at']);
            $table->dropColumn([
                'is_seen_by_admin',
                'delivery_method',
                'payment_reference',
                'razorpay_order_id',
                'razorpay_payment_id',
                'razorpay_signature',
                'courier_provider',
                'shiprocket_order_id',
                'shiprocket_shipment_id',
                'awb_code',
                'tracking_url',
            ]);
        });
    }
};
