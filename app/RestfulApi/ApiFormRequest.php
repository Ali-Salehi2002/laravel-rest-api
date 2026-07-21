<?php  

namespace App\RestfulApi;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Override;

class ApiFormRequest extends FormRequest
{
    #[Override]
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'errors' => $validator->errors()    
            ], 422
        ));
    }

    #[Override]
    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Access denied'    
            ], 403
        ));
    }
}
