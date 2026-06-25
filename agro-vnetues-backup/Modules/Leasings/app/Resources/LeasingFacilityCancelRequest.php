<?php

namespace Modules\Leasings\app\Resources;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Resources\Json\JsonResource;

class LeasingFacilityCancelRequest extends FormRequest
{
    /**
     * Transform the resource into an array.
     */
    public function rules(): array
    {
        return [
            'request_user_remark' => ['required', 'string'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
