<?php
namespace App\Http\Requests\ExamRequest;

use App\Enums\ExamTypes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateExamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type'=>['sometimes', new Enum(ExamTypes::class)],
            'date_time' => 'sometimes|date_format:Y-m-d H:i:s',
            'course_id'=>'sometimes|exists:courses,id'
        ];
    }
}
