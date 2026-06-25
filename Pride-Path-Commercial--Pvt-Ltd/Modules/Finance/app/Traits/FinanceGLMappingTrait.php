<?php

namespace Modules\Finance\app\Traits;

use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceModuleGlMapping;

trait FinanceGLMappingTrait
{
    /**
     * Get GL mappings based on module and type.
     *
     * @param string $module
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getGlMapping($module, $type)
    {
        try {
            $productModuleGls = FinanceModuleGlMapping::where('module', $module)->get();
            $productGlMapping = $productModuleGls->where('type', $type)->first();
    
            if ($productGlMapping) {
                return FinanceChartOfAccount::when($productGlMapping->main_category_ids, function ($query) use ($productGlMapping) {
                    return $query->whereIn('main_category_id', $productGlMapping->main_category_ids);
                })->when($productGlMapping->sub_category_ids, function ($query) use ($productGlMapping) {
                    return $query->whereIn('sub_category_id', $productGlMapping->sub_category_ids);
                })->when($productGlMapping->category_ids, function ($query) use ($productGlMapping) {
                    return $query->whereIn('category_id', $productGlMapping->category_ids);
                })->get();
    
            }
    
            return collect();
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
