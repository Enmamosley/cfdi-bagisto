<?php

namespace Webkul\Facturapi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaxInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->guard('customer')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'tax_id' => 'required|string|min:12|max:13|regex:/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/i',
            'legal_name' => 'required|string|max:255',
            'tax_system' => 'required|string|size:3',
            'zip' => 'required|string|size:5|regex:/^\d{5}$/',
            'cfdi_use' => 'required|string|max:4',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tax_id.required' => 'El RFC es obligatorio.',
            'tax_id.regex' => 'El RFC no tiene un formato válido.',
            'tax_id.min' => 'El RFC debe tener al menos 12 caracteres.',
            'tax_id.max' => 'El RFC no puede tener más de 13 caracteres.',
            'legal_name.required' => 'La razón social es obligatoria.',
            'tax_system.required' => 'El régimen fiscal es obligatorio.',
            'tax_system.size' => 'El régimen fiscal debe tener 3 caracteres.',
            'zip.required' => 'El código postal es obligatorio.',
            'zip.size' => 'El código postal debe tener 5 dígitos.',
            'zip.regex' => 'El código postal debe ser numérico de 5 dígitos.',
            'cfdi_use.required' => 'El uso del CFDI es obligatorio.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'tax_id' => strtoupper(trim($this->tax_id ?? '')),
        ]);
    }
}
