<?php
namespace App\Services;

use App\Models\MasterDataType;
use App\Models\MasterDataValue;

class MasterDataValueService
{
    /**
     * Get values by type code.
     *
     * @param string $typeCode
     * @return array
     */
    public static function getValuesByCode($typeCode=100): array
    {
        // Find type by code
        $type = MasterDataType::where('code', $typeCode)->first();

        if (!$type) {
            return [];
        }

        // Fetch related values
        $values = MasterDataValue::where('type_code', $type->code)
            ->where('status', 1)
            ->orderBy('order', 'asc')
            ->get(['code', 'value']);

        // Convert to key => value array
        return $values->pluck('value', 'code')->toArray();
    }
}

