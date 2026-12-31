<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * 星河 ERP 主界面接口（一期）。
 *
 * 产品 / 仓库 / 库位读 AureusERP 真实表（products_products、
 * inventories_warehouses、inventories_locations）；收货建托、质检、
 * 移库、盘点、调拨落在 xinghe_* 自有表（见同名迁移），尚未过账到
 * inventories_product_quantities，属二期。
 */
class XingheController extends Controller
{
    public function index()
    {
        return response()->file(public_path('xinghe/index.html'));
    }

    // ---------- 真实主数据 ----------

    public function products(): JsonResponse
    {
        if (! Schema::hasTable('products_products')) {
            return response()->json([]);
        }

        $rows = DB::table('products_products')
            ->leftJoin('products_categories', 'products_categories.id', '=', 'products_products.category_id')
            ->whereNull('products_products.deleted_at')
            ->orderBy('products_products.name')
            ->limit(500)
            ->get([
                'products_products.id',
                'products_products.name',
                'products_products.reference',
                'products_products.weight',
                'products_categories.name as category_name',
            ]);

        return response()->json($rows->map(fn ($p) => [
            'productCode' => $p->reference ?: 'P'.$p->id,
            'name' => $p->name,
            'classCode' => $p->category_name ?: '未分类',
            // 产品 weight 视为单袋净重 kg；未填时给 1，前端可改
            'bagWeightKg' => (float) ($p->weight ?: 1),
            'bagsPerBox' => 1,
            'defaultBagsPerPallet' => 64,
        ])->values());
    }

    public function locations(): JsonResponse
    {
        if (! Schema::hasTable('inventories_locations')) {
            return response()->json([]);
        }

        $rows = DB::table('inventories_locations')
            ->leftJoin('inventories_warehouses', 'inventories_warehouses.id', '=', 'inventories_locations.warehouse_id')
            ->whereNull('inventories_locations.deleted_at')
            ->orderBy('inventories_locations.full_name')
            ->limit(1000)
            ->get([
                'inventories_locations.id',
                'inventories_locations.name',
                'inventories_locations.full_name',
                'inventories_locations.barcode',
                'inventories_locations.description',
                'inventories_warehouses.id as warehouse_id',
                'inventories_warehouses.name as warehouse_name',
                'inventories_warehouses.code as warehouse_code',
            ]);

        return response()->json($rows->map(fn ($l) => [
            'locationCode' => $l->barcode ?: $l->name,
            'warehouseCode' => $l->warehouse_code ?: ($l->warehouse_id ? 'WH'.$l->warehouse_id : ''),
            'warehouseName' => $l->warehouse_name ?: '未分配仓库',
            'locationName' => $l->full_name ?: $l->name,
            'temperatureZone' => $l->description ?: '未设置温区',
        ])->values());
    }

    // ---------- 收货建托 ----------

    public function previewReceipt(Request $request): JsonResponse
    {
        $data = $this->validateReceipt($request);
        $calc = $this->calculate($data);

        return response()->json($calc + [
            'productCode' => $data['productCode'],
            'batchNumber' => $data['batchNumber'],
            'batchHistory' => $this->batchHistory($data['productCode'], $data['batchNumber']),
        ]);
    }

    public function createReceipt(Request $request): JsonResponse
    {
        $data = $this->validateReceipt($request);

        $existing = DB::table('xinghe_receipts')->where('idempotency_key', $data['idempotencyKey'])->first();
        if ($existing) {
            return response()->json($this->receiptConfirmation($existing));
        }

        $product = $this->findProduct($data['productCode']);
        if (! $product) {
            return $this->error('产品不存在，请先在 AureusERP 产品里建好并填内部参考', 422);
        }
        $location = $this->findLocation($data['locationCode']);
        if (! $location) {
            return $this->error('库位不存在，请先在 AureusERP 库存里建好库位', 422);
        }

        $calc = $this->calculate($data);

        return DB::transaction(function () use ($data, $product, $location, $calc) {
            $receiptNumber = 'GRN-'.now()->format('Ymd').'-'.str_pad((string) (DB::table('xinghe_receipts')->count() + 1), 4, '0', STR_PAD_LEFT);
            $receiptId = (string) Str::uuid();

            DB::table('xinghe_receipts')->insert([
                'id' => $receiptId,
                'receipt_number' => $receiptNumber,
                'idempotency_key' => $data['idempotencyKey'],
                'purchase_order_number' => $data['purchaseOrderNumber'],
                'supplier_name' => $data['supplierName'],
                'warehouse_code' => $location['warehouseCode'],
                'warehouse_name' => $location['warehouseName'],
                'location_code' => $location['locationCode'],
                'product_code' => $data['productCode'],
                'product_name' => $product['name'],
                'batch_number' => $data['batchNumber'],
                'production_date' => $data['productionDate'],
                'expiry_date' => $data['expiryDate'],
                'bag_count' => $calc['bagCount'],
                'bag_weight_kg' => $calc['bagWeightKg'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $mergedPalletCode = null;
            $remaining = $calc['bagCount'];

            if ($data['palletStrategy'] === 'MERGE_PARTIAL' && $calc['bagsMergedToExistingPallet'] > 0) {
                $partial = $this->partialPallet($data['productCode'], $data['batchNumber'], (int) $data['bagsPerPallet']);
                if ($partial) {
                    DB::table('xinghe_pallets')->where('id', $partial->id)->update([
                        'bag_count' => $partial->bag_count + $calc['bagsMergedToExistingPallet'],
                        'updated_at' => now(),
                    ]);
                    $mergedPalletCode = $partial->pallet_code;
                    $remaining -= $calc['bagsMergedToExistingPallet'];
                }
            }

            $created = [];
            $seq = DB::table('xinghe_pallets')->count();
            while ($remaining > 0) {
                $bags = min($remaining, (int) $data['bagsPerPallet']);
                $seq++;
                $code = 'PLT-'.now()->format('ymd').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
                DB::table('xinghe_pallets')->insert([
                    'id' => (string) Str::uuid(),
                    'pallet_code' => $code,
                    'receipt_number' => $receiptNumber,
                    'product_code' => $data['productCode'],
                    'product_name' => $product['name'],
                    'product_class' => $product['classCode'],
                    'batch_number' => $data['batchNumber'],
                    'production_date' => $data['productionDate'],
                    'expiry_date' => $data['expiryDate'],
                    'bag_count' => $bags,
                    'capacity' => (int) $data['bagsPerPallet'],
                    'bag_weight_kg' => $calc['bagWeightKg'],
                    'location_code' => $location['locationCode'],
                    'warehouse_code' => $location['warehouseCode'],
                    'warehouse_name' => $location['warehouseName'],
                    'temperature_zone' => $location['temperatureZone'],
                    'quality_status' => 'PENDING',
                    'status' => 'IN_STOCK',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created[] = $code;
                $remaining -= $bags;
            }

            return response()->json([
                'receiptId' => $receiptId,
                'receiptNumber' => $receiptNumber,
                'batchNumber' => $data['batchNumber'],
                'bagCount' => $calc['bagCount'],
                'fullPallets' => $calc['fullPallets'],
                'remainderBags' => $calc['remainderBags'],
                'newPalletCount' => count($created),
                'mergedPalletCode' => $mergedPalletCode,
                'createdPalletCodes' => $created,
                'confirmedAt' => now()->toIso8601String(),
            ]);
        });
    }

    public function palletLabel(string $code): JsonResponse
    {
        $pallet = $this->findPallet($code);
        if (! $pallet) {
            return $this->error('托盘不存在：'.$code, 404);
        }

        return response()->json($this->labelPayload($pallet));
    }

    public function batchLookup(string $productCode, string $batchNumber): JsonResponse
    {
        $history = $this->batchHistory($productCode, $batchNumber);

        return response()->json([
            'productCode' => $productCode,
            'batchNumber' => $batchNumber,
            'previouslyReceived' => $history['previousPalletCount'] > 0,
            'history' => $history,
        ]);
    }

    // ---------- 质量检验 ----------

    public function pendingInspections(): JsonResponse
    {
        $rows = DB::table('xinghe_pallets')
            ->where('quality_status', 'PENDING')
            ->where('status', 'IN_STOCK')
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        return response()->json($rows->map(fn ($p) => [
            'palletCode' => $p->pallet_code,
            'productCode' => $p->product_code,
            'productName' => $p->product_name,
            'batchNumber' => $p->batch_number,
            'productionDate' => $p->production_date,
            'expiryDate' => $p->expiry_date,
            'bagCount' => (int) $p->bag_count,
            'capacity' => (int) $p->capacity,
            'locationCode' => $p->location_code,
            'warehouseName' => $p->warehouse_name,
            'temperatureZone' => $p->temperature_zone,
            'receivedAt' => $p->created_at,
        ])->values());
    }

    public function inspections(): JsonResponse
    {
        $rows = DB::table('xinghe_quality_inspections')
            ->join('xinghe_pallets', 'xinghe_pallets.pallet_code', '=', 'xinghe_quality_inspections.pallet_code')
            ->orderByDesc('xinghe_quality_inspections.created_at')
            ->limit(100)
            ->get([
                'xinghe_quality_inspections.*',
                'xinghe_pallets.product_code',
                'xinghe_pallets.product_name',
                'xinghe_pallets.batch_number',
            ]);

        return response()->json($rows->map(fn ($r) => $this->inspectionPayload($r))->values());
    }

    public function inspectPallet(Request $request, string $code): JsonResponse
    {
        $data = $request->validate([
            'idempotencyKey' => 'required|string|max:80',
            'inspectorName' => 'required|string|max:120',
            'decision' => 'required|in:PASS,REJECT',
            'remarks' => 'nullable|string|max:500',
        ]);

        $pallet = $this->findPallet($code);
        if (! $pallet) {
            return $this->error('托盘不存在：'.$code, 404);
        }

        $qualityStatus = $data['decision'] === 'PASS' ? 'PASSED' : 'REJECTED';
        $id = (string) Str::uuid();

        DB::transaction(function () use ($data, $code, $qualityStatus, $id) {
            DB::table('xinghe_quality_inspections')->insertOrIgnore([
                'id' => $id,
                'pallet_code' => $code,
                'idempotency_key' => $data['idempotencyKey'],
                'inspector_name' => $data['inspectorName'],
                'decision' => $data['decision'],
                'quality_status' => $qualityStatus,
                'remarks' => $data['remarks'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('xinghe_pallets')->where('pallet_code', $code)->update([
                'quality_status' => $qualityStatus,
                'updated_at' => now(),
            ]);
        });

        return response()->json([
            'inspectionId' => $id,
            'palletCode' => $code,
            'productCode' => $pallet->product_code,
            'productName' => $pallet->product_name,
            'batchNumber' => $pallet->batch_number,
            'decision' => $data['decision'],
            'qualityStatus' => $qualityStatus,
            'inspectorName' => $data['inspectorName'],
            'remarks' => $data['remarks'] ?? null,
            'inspectedAt' => now()->toIso8601String(),
        ]);
    }

    // ---------- 移库 ----------

    public function locationMovements(string $code): JsonResponse
    {
        $rows = DB::table('xinghe_location_movements')
            ->where('pallet_code', $code)
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        return response()->json($rows->map(fn ($r) => $this->movementPayload($r))->values());
    }

    public function movePallet(Request $request, string $code): JsonResponse
    {
        $data = $request->validate([
            'idempotencyKey' => 'required|string|max:80',
            'operatorName' => 'required|string|max:120',
            'fromLocationCode' => 'required|string',
            'toLocationCode' => 'required|string',
        ]);

        $pallet = $this->findPallet($code);
        if (! $pallet) {
            return $this->error('托盘不存在：'.$code, 404);
        }
        if ($pallet->quality_status === 'REJECTED') {
            return $this->error('拒收托盘不能移库', 422);
        }
        $target = $this->findLocation($data['toLocationCode']);
        if (! $target) {
            return $this->error('目标库位不存在：'.$data['toLocationCode'], 422);
        }

        $row = [
            'id' => (string) Str::uuid(),
            'pallet_code' => $code,
            'idempotency_key' => $data['idempotencyKey'],
            'product_code' => $pallet->product_code,
            'product_name' => $pallet->product_name,
            'batch_number' => $pallet->batch_number,
            'from_location_code' => $pallet->location_code,
            'from_warehouse_name' => $pallet->warehouse_name,
            'to_location_code' => $target['locationCode'],
            'to_warehouse_name' => $target['warehouseName'],
            'operator_name' => $data['operatorName'],
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::transaction(function () use ($row, $code, $target) {
            DB::table('xinghe_location_movements')->insertOrIgnore($row);
            DB::table('xinghe_pallets')->where('pallet_code', $code)->update([
                'location_code' => $target['locationCode'],
                'warehouse_code' => $target['warehouseCode'],
                'warehouse_name' => $target['warehouseName'],
                'temperature_zone' => $target['temperatureZone'],
                'updated_at' => now(),
            ]);
        });

        return response()->json($this->movementPayload((object) $row));
    }

    // ---------- 盘点 ----------

    public function countContext(string $code): JsonResponse
    {
        $pallet = $this->findPallet($code);
        if (! $pallet) {
            return $this->error('托盘不存在：'.$code, 404);
        }

        return response()->json([
            'palletCode' => $pallet->pallet_code,
            'productCode' => $pallet->product_code,
            'productName' => $pallet->product_name,
            'batchNumber' => $pallet->batch_number,
            'locationCode' => $pallet->location_code,
            'warehouseName' => $pallet->warehouse_name,
            'capacity' => (int) $pallet->capacity,
            'qualityStatus' => $pallet->quality_status,
        ]);
    }

    public function stockCounts(string $code): JsonResponse
    {
        $rows = DB::table('xinghe_stock_counts')
            ->where('pallet_code', $code)
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        return response()->json($rows->map(fn ($r) => $this->countPayload($r))->values());
    }

    public function createStockCount(Request $request, string $code): JsonResponse
    {
        $data = $request->validate([
            'idempotencyKey' => 'required|string|max:80',
            'operatorName' => 'required|string|max:120',
            'countedBagCount' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        $pallet = $this->findPallet($code);
        if (! $pallet) {
            return $this->error('托盘不存在：'.$code, 404);
        }

        $system = (int) $pallet->bag_count;
        $counted = (int) $data['countedBagCount'];
        $status = $counted === 0 ? 'EMPTY' : 'IN_STOCK';
        $row = [
            'id' => (string) Str::uuid(),
            'pallet_code' => $code,
            'idempotency_key' => $data['idempotencyKey'],
            'product_code' => $pallet->product_code,
            'product_name' => $pallet->product_name,
            'batch_number' => $pallet->batch_number,
            'location_code' => $pallet->location_code,
            'system_bag_count' => $system,
            'counted_bag_count' => $counted,
            'quantity_delta' => $counted - $system,
            'pallet_status' => $status,
            'operator_name' => $data['operatorName'],
            'remarks' => $data['remarks'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::transaction(function () use ($row, $code, $counted, $status) {
            DB::table('xinghe_stock_counts')->insertOrIgnore($row);
            DB::table('xinghe_pallets')->where('pallet_code', $code)->update([
                'bag_count' => $counted,
                'status' => $status,
                'updated_at' => now(),
            ]);
        });

        return response()->json($this->countPayload((object) $row));
    }

    // ---------- 跨仓调拨 ----------

    public function createTransfer(Request $request): JsonResponse
    {
        $data = $request->validate([
            'idempotencyKey' => 'required|string|max:80',
            'sourceWarehouseCode' => 'required|string|max:32',
            'destinationWarehouseCode' => 'required|string|max:32',
            'operatorName' => 'required|string|max:120',
            'palletCodes' => 'required|array|min:1|max:100',
            'palletCodes.*' => 'string|max:48',
        ]);

        $existing = DB::table('xinghe_transfers')->where('idempotency_key', $data['idempotencyKey'])->first();
        if ($existing) {
            return response()->json($this->transferPayload($existing));
        }

        $pallets = DB::table('xinghe_pallets')->whereIn('pallet_code', $data['palletCodes'])->get();
        if ($pallets->count() !== count($data['palletCodes'])) {
            return $this->error('有托盘不存在，请重新扫描', 422);
        }
        foreach ($pallets as $pallet) {
            if ($pallet->status !== 'IN_STOCK' || $pallet->quality_status === 'REJECTED') {
                return $this->error('托盘 '.$pallet->pallet_code.' 状态不允许调拨', 422);
            }
            if ($pallet->warehouse_code !== $data['sourceWarehouseCode']) {
                return $this->error('托盘 '.$pallet->pallet_code.' 不属于源仓库', 422);
            }
        }

        $sourceName = $pallets->first()->warehouse_name;
        $destName = $this->warehouseName($data['destinationWarehouseCode']);
        $transferNumber = 'TRF-'.now()->format('Ymd').'-'.str_pad((string) (DB::table('xinghe_transfers')->count() + 1), 4, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($data, $pallets, $sourceName, $destName, $transferNumber) {
            DB::table('xinghe_transfers')->insert([
                'id' => (string) Str::uuid(),
                'transfer_number' => $transferNumber,
                'idempotency_key' => $data['idempotencyKey'],
                'status' => 'IN_TRANSIT',
                'source_warehouse_code' => $data['sourceWarehouseCode'],
                'source_warehouse_name' => $sourceName,
                'destination_warehouse_code' => $data['destinationWarehouseCode'],
                'destination_warehouse_name' => $destName,
                'dispatched_by' => $data['operatorName'],
                'dispatched_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($pallets as $pallet) {
                DB::table('xinghe_transfer_lines')->insert([
                    'id' => (string) Str::uuid(),
                    'transfer_number' => $transferNumber,
                    'pallet_code' => $pallet->pallet_code,
                    'product_code' => $pallet->product_code,
                    'product_name' => $pallet->product_name,
                    'batch_number' => $pallet->batch_number,
                    'bag_count_at_dispatch' => $pallet->bag_count,
                    'source_location_code' => $pallet->location_code,
                    'status' => 'IN_TRANSIT',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('xinghe_pallets')->where('pallet_code', $pallet->pallet_code)->update([
                    'status' => 'IN_TRANSIT',
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json($this->transferPayload(
            DB::table('xinghe_transfers')->where('transfer_number', $transferNumber)->first()
        ));
    }

    public function inTransitTransfers(Request $request): JsonResponse
    {
        $rows = DB::table('xinghe_transfers')
            ->where('status', 'IN_TRANSIT')
            ->when($request->query('destinationWarehouseCode'), fn ($q, $code) => $q->where('destination_warehouse_code', $code))
            ->orderByDesc('dispatched_at')
            ->limit(100)
            ->get();

        return response()->json($rows->map(fn ($r) => $this->transferPayload($r))->values());
    }

    public function receiveTransferPallet(Request $request, string $transferNumber, string $code): JsonResponse
    {
        $data = $request->validate([
            'idempotencyKey' => 'required|string|max:80',
            'receiverName' => 'required|string|max:120',
            'destinationLocationCode' => 'required|string|max:40',
        ]);

        $transfer = DB::table('xinghe_transfers')->where('transfer_number', $transferNumber)->first();
        if (! $transfer) {
            return $this->error('调拨单不存在：'.$transferNumber, 404);
        }
        $line = DB::table('xinghe_transfer_lines')
            ->where('transfer_number', $transferNumber)
            ->where('pallet_code', $code)
            ->first();
        if (! $line) {
            return $this->error('该托盘不在调拨单内', 422);
        }
        $target = $this->findLocation($data['destinationLocationCode']);
        if (! $target) {
            return $this->error('目标库位不存在：'.$data['destinationLocationCode'], 422);
        }

        DB::transaction(function () use ($data, $transferNumber, $code, $target) {
            DB::table('xinghe_transfer_lines')
                ->where('transfer_number', $transferNumber)
                ->where('pallet_code', $code)
                ->update([
                    'destination_location_code' => $target['locationCode'],
                    'status' => 'RECEIVED',
                    'receiver_name' => $data['receiverName'],
                    'received_at' => now(),
                    'updated_at' => now(),
                ]);
            DB::table('xinghe_pallets')->where('pallet_code', $code)->update([
                'location_code' => $target['locationCode'],
                'warehouse_code' => $target['warehouseCode'],
                'warehouse_name' => $target['warehouseName'],
                'temperature_zone' => $target['temperatureZone'],
                'status' => 'IN_STOCK',
                'updated_at' => now(),
            ]);
            $remaining = DB::table('xinghe_transfer_lines')
                ->where('transfer_number', $transferNumber)
                ->where('status', 'IN_TRANSIT')
                ->count();
            if ($remaining === 0) {
                DB::table('xinghe_transfers')->where('transfer_number', $transferNumber)->update([
                    'status' => 'COMPLETED',
                    'completed_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json($this->transferPayload(
            DB::table('xinghe_transfers')->where('transfer_number', $transferNumber)->first()
        ));
    }

    // ---------- 内部 ----------

    private function validateReceipt(Request $request): array
    {
        return $request->validate([
            'idempotencyKey' => 'required|string|max:80',
            'purchaseOrderNumber' => 'required|string|max:64',
            'supplierName' => 'required|string|max:160',
            'warehouseCode' => 'required|string|max:32',
            'locationCode' => 'required|string|max:40',
            'productCode' => 'required|string|max:64',
            'batchNumber' => 'required|string|max:64',
            'productionDate' => 'required|date',
            'expiryDate' => 'required|date',
            'arrivalWeight' => 'required|numeric|gt:0',
            'weightUnit' => 'required|in:KG,TON',
            'boxCount' => 'nullable|integer|min:0',
            'bagsPerBox' => 'required|integer|min:1',
            'bagsPerPallet' => 'required|integer|min:1',
            'palletStrategy' => 'required|in:MERGE_PARTIAL,NEW_PALLETS',
        ]);
    }

    private function calculate(array $data): array
    {
        $product = $this->findProduct($data['productCode']);
        $bagWeightKg = (float) ($product['bagWeightKg'] ?? 1);
        $totalWeightKg = $data['weightUnit'] === 'TON'
            ? (float) $data['arrivalWeight'] * 1000
            : (float) $data['arrivalWeight'];
        $bagCount = (int) round($totalWeightKg / max($bagWeightKg, 0.0001));
        $capacity = (int) $data['bagsPerPallet'];
        $fullPallets = intdiv($bagCount, $capacity);
        $remainder = $bagCount % $capacity;

        $merged = 0;
        $remainderAfterMerge = $remainder;
        $mergeAvailable = false;
        if ($data['palletStrategy'] === 'MERGE_PARTIAL') {
            $partial = $this->partialPallet($data['productCode'], $data['batchNumber'], $capacity);
            if ($partial && $remainder > 0) {
                $mergeAvailable = true;
                $merged = min($remainder, $capacity - (int) $partial->bag_count);
                $remainderAfterMerge = $remainder - $merged;
            }
        }

        return [
            'totalWeightKg' => $totalWeightKg,
            'bagWeightKg' => $bagWeightKg,
            'bagCount' => $bagCount,
            'fullPallets' => $fullPallets,
            'remainderBags' => $remainder,
            'bagsMergedToExistingPallet' => $merged,
            'remainderAfterMerge' => $remainderAfterMerge,
            'newPalletCount' => $fullPallets + ($remainderAfterMerge > 0 ? 1 : 0),
            'batchAlreadyReceived' => DB::table('xinghe_pallets')
                ->where('product_code', $data['productCode'])
                ->where('batch_number', $data['batchNumber'])
                ->exists(),
            'mergeAvailable' => $mergeAvailable,
        ];
    }

    private function batchHistory(string $productCode, string $batchNumber): array
    {
        $pallets = DB::table('xinghe_pallets')
            ->where('product_code', $productCode)
            ->where('batch_number', $batchNumber)
            ->get();
        $partial = $pallets->first(fn ($p) => $p->bag_count < $p->capacity && $p->status === 'IN_STOCK');

        return [
            'previousBagCount' => (int) $pallets->sum('bag_count'),
            'previousPalletCount' => $pallets->count(),
            'fullPalletCount' => $pallets->filter(fn ($p) => $p->bag_count >= $p->capacity)->count(),
            'partialPalletCount' => $pallets->filter(fn ($p) => $p->bag_count < $p->capacity)->count(),
            'locationCodes' => $pallets->pluck('location_code')->unique()->values()->all(),
            'partialPallet' => $partial ? [
                'palletCode' => $partial->pallet_code,
                'bagCount' => (int) $partial->bag_count,
                'capacity' => (int) $partial->capacity,
                'locationCode' => $partial->location_code,
            ] : null,
        ];
    }

    private function partialPallet(string $productCode, string $batchNumber, int $capacity)
    {
        return DB::table('xinghe_pallets')
            ->where('product_code', $productCode)
            ->where('batch_number', $batchNumber)
            ->where('capacity', $capacity)
            ->where('status', 'IN_STOCK')
            ->whereColumn('bag_count', '<', 'capacity')
            ->orderByDesc('created_at')
            ->first();
    }

    private function findProduct(string $code): ?array
    {
        if (! Schema::hasTable('products_products')) {
            return null;
        }
        $row = DB::table('products_products')
            ->leftJoin('products_categories', 'products_categories.id', '=', 'products_products.category_id')
            ->whereNull('products_products.deleted_at')
            ->where(function ($q) use ($code) {
                $q->where('products_products.reference', $code);
                if (str_starts_with($code, 'P') && is_numeric(substr($code, 1))) {
                    $q->orWhere('products_products.id', (int) substr($code, 1));
                }
            })
            ->first(['products_products.id', 'products_products.name', 'products_products.weight', 'products_categories.name as category_name']);

        return $row ? [
            'name' => $row->name,
            'classCode' => $row->category_name ?: '未分类',
            'bagWeightKg' => (float) ($row->weight ?: 1),
        ] : null;
    }

    private function findLocation(string $code): ?array
    {
        foreach ($this->locations()->getData(true) as $location) {
            if ($location['locationCode'] === $code) {
                return $location;
            }
        }

        return null;
    }

    private function warehouseName(string $code): string
    {
        if (! Schema::hasTable('inventories_warehouses')) {
            return $code;
        }
        $row = DB::table('inventories_warehouses')
            ->where('code', $code)
            ->orWhere('id', str_starts_with($code, 'WH') ? (int) substr($code, 2) : 0)
            ->first();

        return $row->name ?? $code;
    }

    private function findPallet(string $code)
    {
        return DB::table('xinghe_pallets')->where('pallet_code', $code)->first();
    }

    private function labelPayload($p): array
    {
        return [
            'palletCode' => $p->pallet_code,
            'productCode' => $p->product_code,
            'productName' => $p->product_name,
            'productClass' => $p->product_class,
            'batchNumber' => $p->batch_number,
            'productionDate' => $p->production_date,
            'expiryDate' => $p->expiry_date,
            'bagCount' => (int) $p->bag_count,
            'bagWeightKg' => (float) $p->bag_weight_kg,
            'totalNetWeightKg' => (float) $p->bag_count * (float) $p->bag_weight_kg,
            'capacity' => (int) $p->capacity,
            'locationCode' => $p->location_code,
            'warehouseCode' => $p->warehouse_code,
            'warehouseName' => $p->warehouse_name,
            'temperatureZone' => $p->temperature_zone,
            'qualityStatus' => $p->quality_status,
            'status' => $p->status,
            'receiptNumber' => $p->receipt_number,
            'createdAt' => $p->created_at,
        ];
    }

    private function inspectionPayload($r): array
    {
        return [
            'inspectionId' => $r->id,
            'palletCode' => $r->pallet_code,
            'productCode' => $r->product_code ?? '',
            'productName' => $r->product_name ?? '',
            'batchNumber' => $r->batch_number ?? '',
            'decision' => $r->decision,
            'qualityStatus' => $r->quality_status,
            'inspectorName' => $r->inspector_name,
            'remarks' => $r->remarks,
            'inspectedAt' => $r->created_at,
        ];
    }

    private function movementPayload($r): array
    {
        return [
            'palletCode' => $r->pallet_code,
            'productCode' => $r->product_code,
            'productName' => $r->product_name,
            'batchNumber' => $r->batch_number,
            'fromLocationCode' => $r->from_location_code,
            'fromWarehouseName' => $r->from_warehouse_name,
            'toLocationCode' => $r->to_location_code,
            'toWarehouseName' => $r->to_warehouse_name,
            'operatorName' => $r->operator_name,
            'movedAt' => $r->created_at,
        ];
    }

    private function countPayload($r): array
    {
        return [
            'countId' => $r->id,
            'palletCode' => $r->pallet_code,
            'productCode' => $r->product_code,
            'productName' => $r->product_name,
            'batchNumber' => $r->batch_number,
            'locationCode' => $r->location_code,
            'systemBagCount' => (int) $r->system_bag_count,
            'countedBagCount' => (int) $r->counted_bag_count,
            'quantityDelta' => (int) $r->quantity_delta,
            'palletStatus' => $r->pallet_status,
            'operatorName' => $r->operator_name,
            'remarks' => $r->remarks,
            'countedAt' => $r->created_at,
        ];
    }

    private function transferPayload($t): array
    {
        $lines = DB::table('xinghe_transfer_lines')
            ->where('transfer_number', $t->transfer_number)
            ->get();

        return [
            'transferNumber' => $t->transfer_number,
            'status' => $t->status,
            'sourceWarehouseCode' => $t->source_warehouse_code,
            'sourceWarehouseName' => $t->source_warehouse_name,
            'destinationWarehouseCode' => $t->destination_warehouse_code,
            'destinationWarehouseName' => $t->destination_warehouse_name,
            'dispatchedBy' => $t->dispatched_by,
            'dispatchedAt' => $t->dispatched_at,
            'completedAt' => $t->completed_at,
            'pallets' => $lines->map(fn ($l) => [
                'palletCode' => $l->pallet_code,
                'productCode' => $l->product_code,
                'productName' => $l->product_name,
                'batchNumber' => $l->batch_number,
                'bagCountAtDispatch' => (int) $l->bag_count_at_dispatch,
                'sourceLocationCode' => $l->source_location_code,
                'destinationLocationCode' => $l->destination_location_code,
                'status' => $l->status,
                'receiverName' => $l->receiver_name,
                'receivedAt' => $l->received_at,
            ])->values()->all(),
        ];
    }

    private function receiptConfirmation($r): array
    {
        $codes = DB::table('xinghe_pallets')
            ->where('receipt_number', $r->receipt_number)
            ->pluck('pallet_code')
            ->all();

        return [
            'receiptId' => $r->id,
            'receiptNumber' => $r->receipt_number,
            'batchNumber' => $r->batch_number,
            'bagCount' => (int) $r->bag_count,
            'fullPallets' => 0,
            'remainderBags' => 0,
            'newPalletCount' => count($codes),
            'mergedPalletCode' => null,
            'createdPalletCodes' => $codes,
            'confirmedAt' => $r->created_at,
        ];
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json(['message' => $message], $status);
    }
}
