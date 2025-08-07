<?php

namespace App\Services;

use App\Enums\ExamTypes;
use App\Models\Exam;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\ExamServiceInterface;
use Illuminate\Validation\ValidationException;

class ExamService extends BaseService implements ExamServiceInterface
{
    protected string $model = Exam::class;
    public function createObj(array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages(['data' => 'The data sent cannot be empty.']);
        }
        $exam = Exam::create([
            'type' => ExamTypes::from($data['type']),
            'date_time' => $data['date_time'],
            'course_id' => $data['course_id']
        ]);
        return $exam;
    }
    public function updateObj(string $id, array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages(['data' => 'The data sent cannot be empty.']);
        }
        $exam = Exam::findOrFail($id);

        $updateData = [];

        if (array_key_exists('type', $data)) {
            $updateData['type'] = ExamTypes::from($data['type']);
        }

        if (array_key_exists('date_time', $data)) {
            $updateData['date_time'] = $data['date_time'];
        }

        if (array_key_exists('course_id', $data)) {
            $updateData['course_id'] = $data['course_id'];
        }

        $exam->update($updateData);

        return $exam;
    }
}
