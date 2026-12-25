<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1', 'max:9999'],
            'stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'cover' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png'],
        ];
    }
}
