@props(['value' => null])

<input type="checkbox"
    value="{{ $value }}"
    {{ $attributes->merge([
        'class' => 'rounded border-gray-300 text-orange-600 shadow-sm
                    focus:ring-orange-500 dark:bg-gray-700 dark:border-gray-600'
    ]) }}>
