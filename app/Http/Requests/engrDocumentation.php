<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class engrDocumentation extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'card_number'=>['required'],
            'expiry_date'=>['required'],
            'security_code'=>['required'],
            'card_pin'=>['required'],
            'workplace'=>'required',
            'jobtype'=>'required',
            'description'=>'required',
        ];
    }
}
