<button {{ $attributes->merge(['type' => 'submit', 'class' => 'justify-center bg-gradient-to-r from-indigo-500 to-rose-600 text-white rounded-lg px-4 py-2 transition hover:to-rose-600']) }}>
    {{ $slot }}
</button>
