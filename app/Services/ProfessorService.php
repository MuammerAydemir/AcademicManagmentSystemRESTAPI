<?php

namespace App\Services;

use App\Enums\AcademicTitles;
use App\Models\Professor;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\ProfessorServiceInterface;
use Illuminate\Validation\ValidationException;

class ProfessorService extends BaseService implements ProfessorServiceInterface
{

    protected string $model = Professor::class;

    public function createObj(array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages(['data' => 'The data sent cannot be empty.']);
        }
        $professor = Professor::create([
            'title' => AcademicTitles::from($data['title']),
            'user_id' => $data['user_id']
        ]);
        return $professor;
    }
    public function updateObj(string $id, array $data)
    {
        if (empty($data)) {
            throw ValidationException::withMessages(['data' => 'The data sent cannot be empty.']);
        }
        $professor = Professor::findOrFail($id);
        
        $updateData = [];

        if (array_key_exists('title', $data)) {
            $updateData['title'] = AcademicTitles::from($data['title']);
        }

        $professor->update($updateData);
        return $updateData;
    }
}
