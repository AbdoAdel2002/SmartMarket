<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportController extends Controller
{
    /** Show the product import form */
    public function showImportForm()
    {
        // Admin middleware protects access; extra guard for safety
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        return view('admin.import');
    }

    /** Process uploaded product CSV import */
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

        // Required columns
        $required = ['name', 'sku', 'price', 'branch_id'];
        foreach ($required as $r) {
            if (! isset($idx[$r])) {
                fclose($handle);

                return response()->json(['error' => 'Missing required column: '.$r], 422);
            }
        }

        $imported = [];
        $errors = [];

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

            // Extract and validate fields
            $name = isset($data['name']) ? trim($data['name']) : null;
            $sku = isset($data['sku']) ? trim($data['sku']) : null;
            $priceRaw = $data['price'] ?? null;
            $branchId = isset($data['branch_id']) && $data['branch_id'] !== '' ? (int) $data['branch_id'] : null;
            $categoryId = isset($data['category_id']) && $data['category_id'] !== '' ? (int) $data['category_id'] : null;
            $stock = isset($data['stock']) && $data['stock'] !== '' ? (int) $data['stock'] : null;

            // Default description to "Imported product" if missing or empty
            $description = isset($data['description']) ? trim($data['description']) : null;
            if (! $description) {
                $description = 'Imported product';
            }

            // Default status to 'active' if missing or empty
            $status = isset($data['status']) ? strtolower(trim($data['status'])) : null;
            if (! $status) {
                $status = 'active';
            }

            // Validate required fields
            $valid = true;
            if (! $name) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Missing name'];
            }
            if (! $sku) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'name' => $name, 'error' => 'Missing sku'];
            }
            $price = is_numeric($priceRaw) ? (float) $priceRaw : null;
            if ($price === null || $price < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid price'];
            }
            if (! $branchId) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Missing branch_id'];
            }
            if ($branchId && ! Branch::where('id', $branchId)->exists()) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid branch_id'];
            }
            if ($categoryId !== null && ! Category::where('id', $categoryId)->exists()) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid category_id'];
            }
            if ($stock !== null && $stock < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid stock'];
            }
            if ($status && ! in_array($status, ['active', 'inactive'], true)) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => 'Invalid status'];
            }

            if (! $valid) {
                continue;
            }

            // Upsert product
            DB::beginTransaction();
            try {
                $payload = [
                    'name' => $name,
                    'sku' => $sku,
                    'price' => $price,
                    'branch_id' => $branchId,
                    'description' => $description,
                    'category_id' => $categoryId,
                    'stock_quantity' => $stock,
                    'status' => $status,
                ];

                $product = Product::where('sku', $sku)->first();

                if ($product) {
                    $product->update($payload);
                } else {
                    // New product: add ownership
                    $userId = $user ? $user->id : null;
                    if ($userId) {
                        $payload['admin_id'] = $userId;
                        $payload['user_id'] = $userId;
                    }
                    $product = Product::create($payload);
                }

                // Update inventory
                if ($stock !== null) {
                    Inventory::updateOrCreate(
                        ['product_id' => $product->id, 'branch_id' => $branchId],
                        ['quantity' => (int) $stock]
                    );
                }

                DB::commit();
                $imported[] = ['sku' => $sku, 'name' => $name];
            } catch (\Throwable $e) {
                DB::rollBack();
                $errors[] = ['row' => $rowNumber, 'sku' => $sku, 'error' => $e->getMessage()];
            }
        }

        fclose($handle);

        return response()->json(['imported' => $imported, 'errors' => $errors]);
    }
}
