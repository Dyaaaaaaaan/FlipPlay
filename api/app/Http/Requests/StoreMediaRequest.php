<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        // Saat update, judul milik media itu sendiri dikecualikan dari cek unique
        $unique = Rule::unique('media', 'title')->ignore($this->route('media'));

        return [
            'title'    => [$presence, 'string', 'max:255', $unique],
            'type'     => [$presence, Rule::in(['anime', 'drama', 'manga', 'light_novel'])],
            'year'     => [$presence, 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'genres'   => [$presence, 'array', 'min:1'],
            'genres.*' => ['string', 'max:50'],
            'rating'   => ['sometimes', 'numeric', 'min:0', 'max:10'],
            'units'    => ['sometimes', 'integer', 'min:0'],
            'file'     => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'  => 'A title is required',
            'title.unique'    => 'This title is already registered',
            'type.required'   => 'A media type is required',
            'type.in'         => 'Type must be one of: anime, drama, manga, light_novel',
            'year.required'   => 'Release year is required',
            'genres.required' => 'Enter at least one genre',
            'rating.max'      => 'Rating must not exceed 10',
            'rating.min'      => 'Rating cannot be below 0',
        ];
    }
}
