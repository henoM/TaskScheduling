<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'required|date|after:now',
            'assigned_to' => 'required|exists:users,id',
            'status_id' => 'required|exists:task_statuses,id',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['due_date'] = 'required|date';
            $rules['assigned_to'] = 'required|exists:users,id,is_available,1';
        }

        return $rules;
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'title.max' => 'Task title cannot exceed 255 characters.',
            'description.max' => 'Task description cannot exceed 1000 characters.',
            'due_date.required' => 'Due date is required.',
            'due_date.date' => 'Please enter a valid date.',
            'due_date.after' => 'Due date must be in the future.',
            'assigned_to.required' => 'Please select an assignee.',
            'assigned_to.exists' => 'The selected assignee does not exist.',
            'status_id.required' => 'Please select a status.',
            'status_id.exists' => 'The selected status does not exist.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->isMethod('POST')) {
                $assignedUser = \App\Models\User::find($this->assigned_to);
                if ($assignedUser && !$assignedUser->is_available) {
                    $validator->errors()->add('assigned_to', 'The selected user is not available for task assignment.');
                }
            }
        });
    }
}
