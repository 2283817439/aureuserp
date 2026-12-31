<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 星河 ERP 主界面一期自有表：收货单 / 托盘 / 质检 / 移库 / 盘点 / 调拨。
 * 产品、仓库、库位读 AureusERP 真实表，不在此重复建。
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xinghe_receipts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('receipt_number')->unique();
            $table->string('idempotency_key', 80)->unique();
            $table->string('purchase_order_number', 64);
            $table->string('supplier_name', 160);
            $table->string('warehouse_code', 32);
            $table->string('warehouse_name');
            $table->string('location_code', 40);
            $table->string('product_code', 64);
            $table->string('product_name');
            $table->string('batch_number', 64);
            $table->date('production_date');
            $table->date('expiry_date');
            $table->unsignedInteger('bag_count');
            $table->decimal('bag_weight_kg', 12, 4);
            $table->timestamps();
        });

        Schema::create('xinghe_pallets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pallet_code', 48)->unique();
            $table->string('receipt_number', 64)->index();
            $table->string('product_code', 64)->index();
            $table->string('product_name');
            $table->string('product_class')->nullable();
            $table->string('batch_number', 64)->index();
            $table->date('production_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedInteger('bag_count');
            $table->unsignedInteger('capacity');
            $table->decimal('bag_weight_kg', 12, 4);
            $table->string('location_code', 40);
            $table->string('warehouse_code', 32);
            $table->string('warehouse_name');
            $table->string('temperature_zone')->nullable();
            $table->string('quality_status', 16)->default('PENDING');
            $table->string('status', 16)->default('IN_STOCK');
            $table->timestamps();
        });

        Schema::create('xinghe_quality_inspections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pallet_code', 48)->index();
            $table->string('idempotency_key', 80)->unique();
            $table->string('inspector_name', 120);
            $table->string('decision', 8);
            $table->string('quality_status', 16);
            $table->string('remarks', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('xinghe_location_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pallet_code', 48)->index();
            $table->string('idempotency_key', 80)->unique();
            $table->string('product_code', 64);
            $table->string('product_name');
            $table->string('batch_number', 64);
            $table->string('from_location_code', 40);
            $table->string('from_warehouse_name')->nullable();
            $table->string('to_location_code', 40);
            $table->string('to_warehouse_name')->nullable();
            $table->string('operator_name', 120);
            $table->timestamps();
        });

        Schema::create('xinghe_stock_counts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('pallet_code', 48)->index();
            $table->string('idempotency_key', 80)->unique();
            $table->string('product_code', 64);
            $table->string('product_name');
            $table->string('batch_number', 64);
            $table->string('location_code', 40);
            $table->unsignedInteger('system_bag_count');
            $table->unsignedInteger('counted_bag_count');
            $table->integer('quantity_delta');
            $table->string('pallet_status', 16);
            $table->string('operator_name', 120);
            $table->string('remarks', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('xinghe_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('transfer_number', 64)->unique();
            $table->string('idempotency_key', 80)->unique();
            $table->string('status', 16)->default('IN_TRANSIT');
            $table->string('source_warehouse_code', 32);
            $table->string('source_warehouse_name');
            $table->string('destination_warehouse_code', 32);
            $table->string('destination_warehouse_name');
            $table->string('dispatched_by', 120);
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('xinghe_transfer_lines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('transfer_number', 64)->index();
            $table->string('pallet_code', 48)->index();
            $table->string('product_code', 64);
            $table->string('product_name');
            $table->string('batch_number', 64);
            $table->unsignedInteger('bag_count_at_dispatch');
            $table->string('source_location_code', 40);
            $table->string('destination_location_code', 40)->nullable();
            $table->string('status', 16)->default('IN_TRANSIT');
            $table->string('receiver_name', 120)->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xinghe_transfer_lines');
        Schema::dropIfExists('xinghe_transfers');
        Schema::dropIfExists('xinghe_stock_counts');
        Schema::dropIfExists('xinghe_location_movements');
        Schema::dropIfExists('xinghe_quality_inspections');
        Schema::dropIfExists('xinghe_pallets');
        Schema::dropIfExists('xinghe_receipts');
    }
};
