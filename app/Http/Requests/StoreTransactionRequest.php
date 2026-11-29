<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string|max:255',
            'amount' => 'required|integer|min:0',
            'transaction_date' => 'required|date',
            'account_id' => [
                'nullable',
                Rule::exists('accounts', 'id')->where('user_id', $this->user()->id),
            ],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Judul transaksi wajib diisi.',
            'type.required' => 'Tipe transaksi wajib dipilih.',
            'type.in' => 'Tipe transaksi harus income atau expense.',
            'amount.required' => 'Jumlah wajib diisi.',
            'amount.integer' => 'Jumlah harus berupa angka bulat.',
            'amount.min' => 'Jumlah tidak boleh negatif.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'category_id.integer' => 'Kategori tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
        ];
    }
}
