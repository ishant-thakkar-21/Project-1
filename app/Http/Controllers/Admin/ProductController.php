<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\DeviceMaster;
use App\Models\InventoryEntry;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function deviceMaster()
    {
        $deviceMaster = DeviceMaster::all();
        return view('admin.content.inventory.device-master', compact('deviceMaster'));
    }

    public function store(Request $request)
    {
        $type = $request->type;
        // MODEL TYPE
        if ($type === 'model') {
            // dd($request->all());
            foreach ($request->company_name as $index => $company) {
                DeviceMaster::create([
                    'type' => $request->type,
                    'company_name' => $company,
                    'value' => $request->model_name[$index] ?? null, // match model_name by index
                ]);
            }
        }
        // OTHER TYPES
        else {
            foreach ($request->values ?? [] as $value) {
                if (!$value) continue;

                DeviceMaster::create([
                    'type' => $type,
                    'value' => $value,
                    'company_id' => null,
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Device Master saved successfully'
        ]);
    }

    public function addDevices()
    {
        return view('admin.content.inventory.add-devices');
    }

    public function inventoryCreate()
    {
        return view('admin.content.inventory.create', [
            'companies'      => DeviceMaster::where('type', 'company')->get(),
            'models'         => DeviceMaster::where('type', 'model')->get(),
            'storages'       => DeviceMaster::where('type', 'storage')->get(),
            'colors'         => DeviceMaster::where('type', 'color')->get(),
            'conditions'     => DeviceMaster::where('type', 'condition')->get(),
            'suppliers'      => DeviceMaster::where('type', 'supplier')->get(),
            'product_codes'  => DeviceMaster::where('type', 'product_code')->get(),
            'part_codes'     => DeviceMaster::where('type', 'part_code')->get(),
        ]);
    }

    public function inventoryStore(Request $request)
    {
        Log::info('Inventory AJAX Request', $request->all());

        $validator = Validator::make($request->all(), [
            'purchase_date' => 'required|date',

            'items' => 'required|array|min:1',
            'items.*.category' => 'required|in:product,part,device',

            // Product / Part
            'items.*.invoice_no'  => 'nullable|string|max:50',
            'items.*.supplier_id' => 'nullable|exists:device_masters,id',
            'items.*.code_id'     => 'nullable|exists:device_masters,id',
            'items.*.item_name'   => 'nullable|string|max:255',

            // Device
            'items.*.customer_name' => 'nullable|string|max:255',
            'items.*.mobile'        => 'nullable|digits_between:8,15',
            'items.*.model_id'      => 'nullable|exists:device_masters,id',
            'items.*.imei'          => 'nullable|unique:inventory_entries,imei',
            'items.*.storage_id'    => 'nullable|exists:device_masters,id',
            'items.*.color_id'      => 'nullable|exists:device_masters,id',
            'items.*.condition_id'  => 'nullable|exists:device_masters,id',

            // Common
            'items.*.qty'   => 'nullable|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {

            foreach ($request->items as $item) {

                $qty   = $item['category'] === 'device' ? 1 : ($item['qty'] ?? 1);
                $price = $item['price'] ?? 0;

                InventoryEntry::create([
                    'purchase_date' => $request->purchase_date,
                    'category'      => $item['category'],

                    'invoice_no'    => $item['invoice_no'] ?? null,
                    'supplier_id'   => $item['supplier_id'] ?? null,

                    'code_id'       => $item['code_id'] ?? null,
                    'item_name'     => $item['item_name'] ?? null,

                    'customer_name' => $item['customer_name'] ?? null,
                    'mobile'        => $item['mobile'] ?? null,

                    'model_id'      => $item['model_id'] ?? null,
                    'imei'          => $item['imei'] ?? null,
                    'storage_id'    => $item['storage_id'] ?? null,
                    'color_id'      => $item['color_id'] ?? null,
                    'condition_id'  => $item['condition_id'] ?? null,

                    'qty'           => $qty,
                    'price'         => $price,
                    'total'         => $qty * $price,
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Inventory saved successfully',
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Inventory Store Error', [
                'msg' => $e->getMessage(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
            ], 500);
        }
    }

    public function inventoryIndex()
    {
        return view('admin.content.inventory.index');
    }

    public function inventoryData(Request $request)
    {
        if ($request->ajax()) {

            $query = InventoryEntry::with(['supplier', 'model'])
                ->latest();

            return DataTables::of($query)
                ->addIndexColumn()

                ->editColumn('category', function ($row) {
                    return ucfirst($row->category);
                })

                ->editColumn('purchase_date', function ($row) {
                    return date('d-m-Y', strtotime($row->purchase_date));
                })

                ->editColumn('total', function ($row) {
                    return number_format($row->total, 2);
                })

                ->addColumn('item', function ($row) {
                    return $row->item_name
                        ?? optional($row->model)->value
                        ?? '-';
                })

                ->rawColumns([])
                ->make(true);
        }
    }

    public function sales()
    {
        return view('admin.content.sales.create');
    }

    public function salesStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date'          => 'required|date',
            'customer_name' => 'required|string|max:255',
            'mobile'        => 'nullable|digits_between:8,15',
            'items'         => 'required|array|min:1',
            'items.*.category' => 'required|in:product,part,device',
            'items.*.price'    => 'required|numeric|min:0',
            'items.*.qty'      => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {

            $totalQty = 0;
            $totalAmount = 0;

            foreach ($request->items as $item) {
                $qty = $item['category'] === 'device' ? 1 : ($item['qty'] ?? 1);
                $totalQty += $qty;
                $totalAmount += ($qty * $item['price']);
            }

            // 🔥 SALE HEADER
            $sale = Sale::create([
                'date'          => $request->date,
                'customer_name' => $request->customer_name,
                'mobile'        => $request->mobile,
                'total_qty'     => $totalQty,
                'total_amount'  => $totalAmount,
            ]);

            // 🔥 SALE ITEMS
            foreach ($request->items as $item) {

                $qty = $item['category'] === 'device' ? 1 : ($item['qty'] ?? 1);
                $total = $qty * $item['price'];

                SaleItem::create([
                    'sale_id'     => $sale->id,
                    'category'    => $item['category'],
                    'code_id'     => $item['product_code'] ?? $item['part_code'] ?? null,
                    'product_name' => $item['product_name'] ?? null,
                    'part_name'   => $item['part_name'] ?? null,
                    'description' => $item['description'] ?? null,
                    'model_id'    => $item['model'] ?? null,
                    'imei'        => $item['imei'] ?? null,
                    'qty'         => $qty,
                    'price'       => $item['price'],
                    'total'       => $total,
                ]);

                // 🔥 inventory update
                if ($item['category'] === 'device' && !empty($item['imei'])) {
                    InventoryEntry::where('imei', $item['imei'])
                        ->update(['sold_at' => now()]);
                }

                if (in_array($item['category'], ['product', 'part'])) {
                    InventoryEntry::where('category', $item['category'])
                        ->where('item_name', $item['product_name'] ?? $item['part_name'])
                        ->decrement('qty', $qty);
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Sale saved successfully'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error($e);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function getProducts()
    {
        return InventoryEntry::where('category', 'product')
            ->select('code_id', 'item_name')
            ->groupBy('code_id', 'item_name')
            ->get();
    }

    public function getParts()
    {
        return InventoryEntry::where('category', 'part')
            ->select('code_id', 'item_name')
            ->groupBy('code_id', 'item_name')
            ->get();
    }

    public function getDeviceModels()
    {
        return InventoryEntry::where('category', 'device')
            ->select('model_id')
            ->groupBy('model_id')
            ->with('model')
            ->get();
    }

    public function getDeviceImeis($modelId)
    {
        return InventoryEntry::where('category', 'device')
            ->where('model_id', $modelId)
            ->whereNull('sold_at') // 🔥 important
            ->with(['model', 'storage', 'color', 'condition'])
            ->get();
    }

    public function salesIndex()
    {
        return view('admin.content.sales.index');
    }

    public function salesData(Request $request)
    {
        if ($request->ajax()) {

            $query = Sale::latest();

            return DataTables::of($query)
                ->addIndexColumn()

                ->editColumn('date', fn($row) => date('d-m-Y', strtotime($row->date)))

                ->editColumn('total_amount', fn($row) => number_format($row->total_amount, 2))

                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('admin.sales.show', $row->id) . '" class="btn btn-sm btn-icon btn-outline-primary me-1" title="View">
                            <i class="ti ti-eye"></i>
                        </a>
                    ';
                })

                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function salesShow($id)
    {
        $sale = Sale::with(['items'])->findOrFail($id);

        return view('admin.content.sales.show', compact('sale'));
    }
}
