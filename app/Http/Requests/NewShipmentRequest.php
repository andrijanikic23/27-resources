<?php

namespace App\Http\Requests;

use App\Rules\UserClient;
use Illuminate\Foundation\Http\FormRequest;

class NewShipmentRequest extends FormRequest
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
        return [
            'title'         => 'required|string|max:128',
            'from_city'     => 'required|string|max:64',
            'from_country'  => 'required|string|max:64',
            'to_city'       => 'required|string|max:64',
            'to_country'    => 'required|string|max:64',
            'price'         => 'required|integer|min:1',
            'status'        => 'required|in:in_progress,unassigned,completed,problem',
            'documents'     => 'required|array',
            'documents.*'   => 'file|mimes:jpg,jpeg,png,webp,pdf,doc,docx|max:10240',
            'details'       => 'required|string',
            'client_id'     => ['required', new UserClient()],
            'user_id'       => 'required'
        ];
    }

    public function messages()
    {
        return [
            'title.required'        => 'Polje naslov je obavezno.',
            'title.max'             => 'Naslov može imati maksimalno 128 karaktera.',
            'from_city.required'    => 'Polje grad polaska je obavezno.',
            'from_country.required' => 'Polje država polaska je obavezno.',
            'to_city.required'      => 'Polje grad destinacije je obavezno.',
            'to_country.required'   => 'Polje država destinacije je obavezno.',
            'price.required'        => 'Polje cena je obavezno.',
            'price.integer'         => 'Cena mora biti ceo broj.',
            'price.min'             => 'Cena mora biti najmanje 1.',
            'status.required'       => 'Polje status je obavezno.',
            'status.in'             => 'Status mora biti jedan od: pending, active, done, cancel.',
            'details.required'      => 'Polje detalji je obavezno.',
        ];
    }
}
