<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'required', Rule::in(Task::getStatuses())],
            'priority' => ['sometimes', 'required', Rule::in(Task::getPriorities())],
            'due_date' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required',
            'title.max' => 'Task title cannot exceed 255 characters',
            'status.required' => 'Task status is required',
            'status.in' => 'Invalid task status',
            'priority.required' => 'Task priority is required',
            'priority.in' => 'Invalid task priority',
            'description.max' => 'Description cannot exceed 1000 characters',
        ];
    }
}