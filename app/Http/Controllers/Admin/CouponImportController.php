<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CouponImportController extends Controller
{
    /** Show the coupon import form */
    public function showImportForm()
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }

        return view('admin.coupon_import');
    }

    /** Process uploaded coupon CSV import */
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

        $path = $file->getRealPath();
        // Normalize potential literal "\\n" sequences to actual newlines for robustness
        if (is_string($path) && file_exists($path)) {
            $contents = file_get_contents($path);
            if (strpos($contents, '\\n') !== false) {
                $contents = str_replace('\\n', PHP_EOL, $contents);
                file_put_contents($path, $contents);
            }
        }
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return response()->json(['error' => 'Unable to read uploaded file.'], 422);
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);

            return response()->json(['error' => 'CSV file has no header.'], 422);
        }
        $header = array_map(function ($h) {
            return strtolower(trim((string) $h));
        }, $header);
        $idx = array_flip($header);

        // Required columns
        if (! isset($idx['code']) || ! isset($idx['type']) || ! isset($idx['value'])) {
            fclose($handle);

            return response()->json(['error' => 'Missing required columns: code, type, value.'], 422);
        }

        $errors = [];
        $imported = [];

        $rowNumber = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            $data = [];
            foreach ($header as $col) {
                $data[$col] = $row[$idx[$col]] ?? null;
            }

            $code = isset($data['code']) ? trim((string) $data['code']) : null;
            $type = isset($data['type']) ? strtolower(trim((string) $data['type'])) : null;
            $value = isset($data['value']) ? (float) $data['value'] : null;
            $branchId = isset($data['branch_id']) && $data['branch_id'] !== '' ? (int) $data['branch_id'] : null;
            $minCart = isset($data['min_cart_amount']) ? (float) $data['min_cart_amount'] : null;
            $maxDiscount = isset($data['max_discount']) ? (float) $data['max_discount'] : null;
            $maxUses = isset($data['max_uses']) ? (int) $data['max_uses'] : null;
            $perUserLimit = isset($data['per_user_limit']) ? (int) $data['per_user_limit'] : null;
            $startsAt = isset($data['starts_at']) && $data['starts_at'] !== '' ? Carbon::parse($data['starts_at']) : null;
            $endsAt = isset($data['ends_at']) && $data['ends_at'] !== '' ? Carbon::parse($data['ends_at']) : null;
            $isActive = isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN, ['options' => ['default' => true, 'values' => [true, '1', 1, 'true', 'on']]]) : null;
            $flashSale = isset($data['flash_sale']) ? filter_var($data['flash_sale'], FILTER_VALIDATE_BOOLEAN, ['options' => ['default' => false, 'values' => [true, '1', 1, 'true', 'on']]]) : null;
            $flashType = isset($data['flash_type']) ? strtolower(trim((string) $data['flash_type'])) : null;
            $flashValue = isset($data['flash_value']) ? (float) $data['flash_value'] : null;

            // Validation rules
            $valid = true;
            if (! $code || ! is_string($code)) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Missing or invalid code'];
            }
            if (! $type || ! in_array($type, ['fixed', 'percent'], true)) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid type'];
            }
            if ($value === null || $value < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid value'];
            }
            if ($branchId !== null && ! Branch::where('id', $branchId)->exists()) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid branch_id'];
            }
            if ($minCart !== null && $minCart < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid min_cart_amount'];
            }
            if ($maxDiscount !== null && $maxDiscount < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid max_discount'];
            }
            if ($maxUses !== null && $maxUses < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid max_uses'];
            }
            if ($perUserLimit !== null && $perUserLimit < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid per_user_limit'];
            }
            if ($startsAt && $endsAt && $endsAt < $startsAt) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'ends_at must be after starts_at'];
            }
            if ($isActive !== null && ! in_array($isActive, [true, false], true)) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid is_active'];
            }
            if ($flashSale !== null && ! in_array($flashSale, [true, false], true)) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid flash_sale'];
            }
            if ($flashType !== null && ! in_array($flashType, ['fixed', 'percent'], true)) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid flash_type'];
            }
            if ($flashValue !== null && $flashValue < 0) {
                $valid = false;
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => 'Invalid flash_value'];
            }

            if (! $valid) {
                continue;
            }

            // Upsert coupon
            DB::beginTransaction();
            try {
                $payload = [
                    'type' => $type,
                    'value' => $value,
                    'branch_id' => $branchId,
                    'min_cart_amount' => $minCart,
                    'max_discount' => $maxDiscount,
                    'max_uses' => $maxUses,
                    'per_user_limit' => $perUserLimit,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'is_active' => $isActive,
                    'flash_sale' => $flashSale,
                    'flash_type' => $flashType,
                    'flash_value' => $flashValue,
                ];
                // Ensure branch_id is preserved as null when global coupon is intended
                $updateData = $payload;
                if (is_null($branchId)) {
                    $updateData['branch_id'] = null;
                }
                // Update all non-null fields; keep branch_id even if null
                $updateData = array_filter($updateData, function ($v, $k) {
                    if ($k === 'branch_id') {
                        return true;
                    }

                    return ! is_null($v);
                }, ARRAY_FILTER_USE_BOTH);
                Coupon::updateOrCreate(['code' => $code], $updateData);
                DB::commit();
                $imported[] = ['code' => $code];
            } catch (\Throwable $e) {
                DB::rollBack();
                $errors[] = ['row' => $rowNumber, 'code' => $code, 'error' => $e->getMessage()];
            }
        }
        fclose($handle);

        return response()->json(['imported' => $imported, 'errors' => $errors]);
    }
}
