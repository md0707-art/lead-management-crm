<?php
namespace App\Services;

use App\Models\DocumentSequence;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    /**
     * Generate next number for $code and return raw number + formatted string.
     *
     * @param string $code
     * @param int|null $padLength optional override pad length
     * @return array ['number' => int, 'formatted' => string]
     *
     * Throws ModelNotFoundException if the code does not exist.
     */
    public static function generate(string $code, ?int $padLength = null): array
    {
        return DB::transaction(function () use ($code, $padLength) {
            // Lock the row for update to avoid race conditions
            $sequence = DocumentSequence::where('code', $code)->lockForUpdate()->firstOrFail();
            // optional: reset per year/month logic can go here
            // e.g. if ($sequence->reset_yearly && $sequence->last_reset_year !== now()->year) { $sequence->current_number = 0; $sequence->last_reset_year = now()->year; }
            // atomic increment in DB
            $sequence->increment('current_number'); // this runs an UPDATE ... SET current_number = current_number + 1
            $sequence->refresh(); // get the latest value
            $rawNumber = (int) $sequence->current_number;
            $pad = $padLength ?? ($sequence->pad_length ?? 5); // default pad length 5
            $padded = $rawNumber;//str_pad($rawNumber, $pad, '0', STR_PAD_LEFT);
            $now = Carbon::now();
            $replacements = [
                '{PREFIX}'     => $sequence->prefix ?? $sequence->code,
                '{YEAR}'       => $now->format('Y'),
                '{YY}'         => $now->format('y'),
                '{MONTH}'      => $now->format('m'),
                '{DAY}'        => $now->format('d'),
                '{NUMBER}'     => $padded,
                '{RAW_NUMBER}' => (string) $rawNumber,
            ];
            $format = $sequence->format ?: '{PREFIX}-{YEAR}-{NUMBER}';
            // ensure format includes braces like {NUMBER}
            $formatted = strtr($format, $replacements);
            return array('number'    => $rawNumber,'formatted' => $formatted);
        });
    }
//End
}
