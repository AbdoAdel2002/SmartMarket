<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryImportController extends Controller
{
    /** Show the inventory import form */
    public function showImportForm()
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        return view('admin.inventory_import');
    }

    /** Process uploaded inventory CSV import */
    public function import(Request $request)
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        $file = $request->file('file');
        if (! $file || ! in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'txt'])) {
            return response()->json(['error' => 'Invalid file type. Only CSV or TXT allowed.'], 422);
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            return response()->json(['error' => 'File too large. Max 2MB.'], 422);
        }

        // Normalize CSV content: handle literal \n and \r\n
        $contents = file_get_contents($file->getRealPath());
        $contents = str_replace('\\r\\n', "\n", $contents);
        $contents = str_replace('\\n', "\n", $contents);
        $contents = str_replace("\r\n", "\n", $contents);
        $contents = trim($contents);

        // Parse CSV from memory
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $contents);
        rewind($handle);

        // Read header
        $headers = fgetcsv($handle);
        if (! $headers) {
            fclose($handle);

            return response()->json(['error' => 'CSV file has no header.'], 422);
        }
        $headers = array_map(fn ($h) => strtolower(trim($h)), $headers ?: []);
        $idx = array_flip($headers);

        // Required: at least product_id or sku, and branch_id, quantity
        if (! isset($idx['branch_id']) || ! isset($idx['quantity'])) {
            fclose($handle);

            return response()->json(['error' => 'Missing required columns: branch_id and quantity.'], 422);
        }
        if (! isset($idx['product_id']) && ! isset($idx['sku'])) {
            fclose($handle);

            return response()->json(['error' => 'Missing required columns: product_id or sku.'], 422);
        }

        $errors = [];
        $imported = [];

        $rowNumber = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            // Combine headers and row safely
            $data = [];
            foreach ($headers as $i => $col) {
                $data[$col] = isset($row[$i]) ? trim($row[$i]) : null;
            }

            $productId = isset($data['product_id']) && $data['product_id'] !== '' ? (int) $data['product_id'] : null;
            $sku = isset($data['sku']) ? trim($data['sku']) : null;
            $branchId = isset($data['branch_id']) ? (int) $data['branch_id'] : null;
            $quantity = isset($data['quantity']) ? (int) $data['quantity'] : null;
            $lowStock = isset($data['low_stock_threshold']) && $data['low_stock_threshold'] !== '' ? (int) $data['low_stock_threshold'] : null;

            // Validate
            $valid = true;
            if ($productId && ! Product::where('id', $productId)->exists()) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid product_id'];
            }
            if ($sku && ! Product::where('sku', $sku)->exists()) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid sku'];
            }
            if (! $branchId || ! Branch::where('id', $branchId)->exists()) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid branch_id'];
            }
            if ($quantity === null || ! is_numeric($quantity) || $quantity < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid quantity'];
            }
            if ($lowStock !== null && $lowStock < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid low_stock_threshold'];
            }

            if (! $valid) {
                continue;
            }

            // Resolve product_id if only sku provided
            if (! $productId) {
                $p = Product::where('sku', $sku)->first();
                if ($p) {
                    $productId = $p->id;
                } else {
                    $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Product not found by SKU'];

                    continue;
                }
            }

            // Upsert inventory
            DB::beginTransaction();
            try {
                Inventory::updateOrCreate(
                    ['product_id' => $productId, 'branch_id' => $branchId],
                    ['quantity' => (int) $quantity, 'low_stock_threshold' => $lowStock ?? 0]
                );
                DB::commit();
                $imported[] = ['product_id' => $productId, 'branch_id' => $branchId, 'quantity' => $quantity];
            } catch (\Throwable $e) {
                DB::rollBack();
                $errors[] = ['row' => $rowNumber, 'product_id' => $productId, 'error' => $e->getMessage()];
            }
        }

        fclose($handle);

        return response()->json(['imported' => $imported, 'errors' => $errors]);
    }
}
