<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Task $task */
        $task = $this->route('task');

        return $this->user()->can('update', $task);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->user()->role === 'admin') {
            return [
                'user_id' => [
                    'required',
                    'integer',
                    Rule::exists('users', 'id')->whereIn('role', ['manager', 'employee']),
                ],
                'title' => 'required|string|max:255',
                'description' => 'required|string|min:20',
                'due_date' => 'required|date',
                'status' => ['nullable', Rule::in(['pending', 'in_progress', 'complete', 'overdue'])],
            ];
        }

        return [
            'status' => ['required', Rule::in(['pending', 'in_progress', 'complete'])],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        if ($this->user()->role === 'admin') {
            return;
        }

        $validator->after(function (Validator $validator): void {
            /** @var Task $task */
            $task = $this->route('task');

            if ($task->status === 'complete') {
                $validator->errors()->add('status', 'This task is already complete.');
            }
        });
    }
}
