<?php

namespace App\Http\Requests;

use App\Models\ProductType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'product_type_id' => ['required', 'integer', Rule::exists(ProductType::class, 'id')],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'image_url' => ['nullable', 'string', 'max:2048', 'starts_with:/,http://,https://'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Get the Dutch error messages for the validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vul een naam in.',
            'name.max' => 'De naam mag maximaal :max tekens lang zijn.',
            'product_type_id.required' => 'Kies een producttype.',
            'product_type_id.integer' => 'Kies een bestaand producttype.',
            'product_type_id.exists' => 'Kies een bestaand producttype.',
            'amount.required' => 'Vul de inhoud in.',
            'amount.numeric' => 'De inhoud moet een getal zijn.',
            'amount.decimal' => 'De inhoud mag maximaal twee decimalen hebben.',
            'amount.min' => 'De inhoud moet groter dan 0 zijn.',
            'amount.max' => 'De inhoud mag maximaal :max zijn.',
            'price.required' => 'Vul een prijs in.',
            'price.numeric' => 'De prijs moet een bedrag zijn.',
            'price.decimal' => 'De prijs mag maximaal twee decimalen hebben.',
            'price.min' => 'De prijs mag niet negatief zijn.',
            'price.max' => 'De prijs mag maximaal :max zijn.',
            'image_url.max' => 'De afbeelding-url mag maximaal :max tekens lang zijn.',
            'image_url.starts_with' => 'De afbeelding-url moet beginnen met /, http:// of https://.',
            'description.max' => 'De beschrijving mag maximaal :max tekens lang zijn.',
        ];
    }

    /**
     * Accept a comma as decimal separator, as Dutch users are used to typing "1,50".
     */
    protected function prepareForValidation(): void
    {
        $this->merge(collect(['amount', 'price'])
            ->filter(fn (string $field): bool => is_string($this->input($field)))
            ->mapWithKeys(fn (string $field): array => [$field => str_replace(',', '.', trim($this->input($field)))])
            ->all());
    }
}
