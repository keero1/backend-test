<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', Rule::in(Task::getStatuses())],
            'priority' => ['sometimes', Rule::in(Task::getPriorities())],
            'due_date' => ['nullable', 'date', 'after:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required',
            'title.max' => 'Task title cannot exceed 255 characters',
            'status.in' => 'Invalid task status',
            'priority.in' => 'Invalid task priority',
            'due_date.after' => 'Due date must be in the future',
            'description.max' => 'Description cannot exceed 1000 characters',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('status')) {
            $this->merge(['status' => Task::STATUS_PENDING]);
        }

        if (!$this->has('priority')) {
            $this->merge(['priority' => Task::PRIORITY_MEDIUM]);
        }
    }
}