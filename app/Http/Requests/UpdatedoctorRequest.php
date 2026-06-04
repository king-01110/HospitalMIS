<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatedoctorRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'firstname'     =>               'required|min:3',
            'lastname'      =>               'required',
            'c_address'     =>               'required',
            'p_address'     =>               'required',
            'phone'         =>               'required|',
            'email'         =>               'required|email',
            'n_id'          =>               'required',
            'specification' =>               'required',
            'bio'           =>               'required',
            'date_of_birth' =>               'required',
            'blood_group'   =>               'required',
            'gender'        =>               'required',
            'status'        =>               'required',
            'department_id' =>               'required',
            'image'         =>               'sometimes|file|image|max:2000',
            'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ];
    }
}
