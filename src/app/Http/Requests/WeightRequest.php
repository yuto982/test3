<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WeightRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
{
    return [
        'date' => ['required', 'date'],
        'weight' => ['required', 'regex:/^\d{1,4}(\.\d)?$/'],
        'calories' => ['required', 'numeric'],
        'exercise_time' => ['required', 'numeric'],
        'exercise_content' => ['nullable', 'string', 'max:120'],
        'target_weight' => ['required', 'regex:/^\d{1,4}(\.\d)?$/'],
    ];
}

    public function messages()
{
    return [
        'date.required' => '日付を入力してください。',
        'date.date' => '正しい日付形式で入力してください。',

        'weight.required' => '体重を入力してください。',
        'weight.regex' => '4桁までの数字で、小数点は1桁で入力してください。',

        'calories.required' => '摂取カロリーを入力してください。',
        'calories.numeric' => '数字で入力してください。',

        'exercise_time.required' => '運動時間を入力してください。',
        'exercise_time.numeric' => '数字で入力してください。',

        'exercise_content.max' => '120文字以内で入力してください。',

        'target_weight.required' => '目標の体重を入力してください。',
        'target_weight.regex' => '4桁までの数字で、小数点は1桁で入力してください。',
    ];
}

}
