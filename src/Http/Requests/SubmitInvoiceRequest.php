<?php

namespace Webkul\Facturapi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitInvoiceRequest extends FormRequest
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
            'cfdi_use' => 'required|string|max:5',
            'payment_form' => 'required|string|max:2',
            'tax_id' => 'required_without:use_stored_tax_info|string|min:12|max:13',
            'legal_name' => 'required_without:use_stored_tax_info|string|max:255',
            'tax_system' => 'required_without:use_stored_tax_info|string|size:3',
            'zip' => 'required_without:use_stored_tax_info|string|size:5|regex:/^\d{5}$/',
            'use_stored_tax_info' => 'nullable|boolean',
            'save_tax_info' => 'nullable|boolean',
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
            'cfdi_use.required' => 'El uso del CFDI es obligatorio.',
            'payment_form.required' => 'La forma de pago es obligatoria.',
            'tax_id.required_without' => 'El RFC es obligatorio si no usas datos fiscales guardados.',
            'legal_name.required_without' => 'La razón social es obligatoria si no usas datos fiscales guardados.',
            'tax_system.required_without' => 'El régimen fiscal es obligatorio si no usas datos fiscales guardados.',
            'zip.required_without' => 'El código postal es obligatorio si no usas datos fiscales guardados.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->tax_id) {
            $this->merge([
                'tax_id' => strtoupper(trim($this->tax_id)),
            ]);
        }
    }
}
