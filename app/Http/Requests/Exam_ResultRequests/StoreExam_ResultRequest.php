<?php

namespace App\Http\Requests\Exam_ResultRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExam_ResultRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'grade'=>'required|integer|min:0|max:100',
           'exam_id'=>'required|exists:exams,id',
           'student_id'=>'required|exists:students,id'
        ];
    }
}
