<?php

namespace App\Traits;

use App\Models\Plant;
use Illuminate\Support\Facades\DB;

trait StorePlantsBulkTrait
{
    /**
     * Store plants in bulk based on count and starting plant code.
     *
     * @param  array  $data       // other plant details (name, type, state, remark)
     * @param  int    $count      // how many plants to create
     * @param  string $startCode  // starting code like PL001 or 1001
     * @return array              // list of created plants or success message
     */
    public function storePlantBulk(array $data, int $count, string $startCode)
    {
        DB::beginTransaction();

        try {
            // Extract numeric part from the starting code
            preg_match('/(\d+)$/', $startCode, $matches);
            $number = isset($matches[1]) ? (int)$matches[1] : 0;

            // Extract prefix (non-numeric part)
            $prefix = preg_replace('/\d+$/', '', $startCode);

            $plants = [];

            for ($i = 0; $i < $count; $i++) {
                $currentCode = $prefix . str_pad($number + $i, strlen($matches[1] ?? '0001'), '0', STR_PAD_LEFT);

                $plant = new Plant();
                $plant->name = $data['name'] . ' ' . ($i + 1);
                $plant->plant_code = $currentCode;
                $plant->plant_type_id = $data['plant_type_id'];
                $plant->plant_state_id = $data['plant_state_id'];
                $plant->remark = $data['remark'] ?? null;
                $plant->save();

                $plants[] = $plant;
            }

            DB::commit();

            return [
                'status' => true,
                'message' => "$count plants created successfully",
                'plants' => $plants,
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'status' => false,
                'message' => 'Failed to create plants: ' . $e->getMessage(),
            ];
        }
    }
}
