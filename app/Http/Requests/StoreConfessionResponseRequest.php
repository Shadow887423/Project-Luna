<?php

namespace App\Http\Requests;

use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreConfessionResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $optionalMessage = $this->input('optional_message');

        if (is_string($optionalMessage) && trim($optionalMessage) === '') {
            $this->merge(['optional_message' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'confession_id' => [
                'required',
                'integer',
                Rule::exists('confessions', 'id')->where(static function ($query): void {
                    $query->where('is_published', true);
                }),
            ],
            'response' => [
                'required',
                'string',
                Rule::in(ConfessionResponse::allowedValues()),
            ],
            'optional_message' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    /**
     * @return list<callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('confession_id')) {
                    return;
                }

                $confession = Confession::query()->find($this->integer('confession_id'));
                if ($confession === null || ! $confession->isCurrentlyPublished()) {
                    $validator->errors()->add('confession_id', 'This confession is not currently available.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'confession_id.required' => 'Unable to identify the confession.',
            'confession_id.exists' => 'This confession is not currently available.',
            'response.required' => 'Please select one of the three response choices.',
            'response.in' => 'Please select a valid response choice.',
            'optional_message.max' => 'Your optional message may not exceed 2,000 characters.',
        ];
    }
}
