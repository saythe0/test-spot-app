<?php

namespace App\Http\Requests;

use App\Enums\PostStatusEnum;
use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],
            'slug' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique(Post::class, 'slug')->ignore($this->post->id),
            ],
            'content' => [
                'sometimes',
                'required',
                'string',
            ],
            'excerpt' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'status' => [
                'sometimes',
                'required',
                Rule::enum(PostStatusEnum::class),
            ],
            'published_at' => [
                'nullable',
                'date',
                'required_if:status,'.PostStatusEnum::PUBLISHED->value,
            ],
            'cover_url' => [
                'nullable',
                'url',
                'max:2048',
            ],
            'tags' => [
                'nullable',
                'array',
                'max:10',
            ],
            'tags.*' => [
                'string',
                'max:64',
            ],
            'author_email' => [
                'nullable',
                'email',
                'max:255',
            ],
        ];
    }
}
