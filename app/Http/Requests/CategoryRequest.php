<?php

namespace App\Http\Requests;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category instanceof Category
            ? $this->user()->can('update', $category)
            : $this->user()->can('create', Category::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($this->route('category'))],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', $this->parentIsNotSelfOrDescendant(...)],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Prevent a category from being moved under itself or one of its children.
     */
    private function parentIsNotSelfOrDescendant(string $attribute, mixed $value, Closure $fail): void
    {
        $category = $this->route('category');

        if (! $category instanceof Category || ! $value) {
            return;
        }

        if ((int) $value === $category->id) {
            $fail('A category cannot be its own parent.');

            return;
        }

        $current = Category::find($value);

        while ($current?->parent_id) {
            if ($current->parent_id === $category->id) {
                $fail('Cannot set parent to a descendant category (would create circular reference).');

                return;
            }

            $current = Category::find($current->parent_id);
        }
    }
}
