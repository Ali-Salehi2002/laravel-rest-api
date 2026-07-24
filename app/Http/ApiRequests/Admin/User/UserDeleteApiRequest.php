<?php

namespace App\Http\ApiRequests\Admin\User;

use App\RestfulApi\ApiFormRequest;
use Gate;
use Illuminate\Contracts\Validation\ValidationRule;

class UserDeleteApiRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('delete_user');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

        ];
    }
}
