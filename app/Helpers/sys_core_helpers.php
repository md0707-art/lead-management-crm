<?php
/*Don't change in this file*/

use App\Services\ImageService;
use Carbon\Carbon;
if (!function_exists('get_date_format_to_display')) {
    function get_date_format_to_display($date, $format = 'd-m-Y'): string
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('cloudinary_url')) {
    /**
     * Get Cloudinary image URL with optional width/height.
     *
     * @param string $publicId
     * @param int|null $width
     * @param int|null $height
     * @param string $fit
     * @return string
     */
    function cloudinary_url(string $publicId, ?int $width = null, ?int $height = null, string $fit = 'fill'): string
    {
        /** @var ImageService $imageService */
        $imageService = app(ImageService::class);
        return $imageService->url($publicId, $width, $height, $fit);
    }
}

if (!function_exists('get_status_value')) {
    function get_status_value($id): string
    {
        if($id === 1){
            return 'Active';
        }elseif($id === 0){
            return 'Inactive';
        }else{
            return 'NA';
        }
    }
}

if (!function_exists('get_status')) {
    function get_status(): array
    {
        return array(
            array('id'=>1,'name'=>'Active'),
            array('id'=>0,'name'=>'InActive'),
        );
    }
}
