<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating a task's dependencies.
 *
 * Used by POST /api/tasks/{task}/dependencies.
 */
class UpdateTaskDependenciesRequest extends FormRequest
{
    /**
     * Determine if the authenticated user is authorized to make this request.
     *
     * Authorization is handled by TaskPolicy::manageDependencies()
     * in the controller, so this method returns true.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the "sync dependencies" request.
     *
     * - dependencies   : required, must be an array of task IDs
     * - dependencies.* : each element must be an integer and refer to
     *                    an existing task id in the tasks table.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'dependencies'   => ['required', 'array', 'min:1'],
            'dependencies.*' => ['integer', 'exists:tasks,id'],
        ];
    }
}
