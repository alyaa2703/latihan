<div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $title }}</h3>
    <p class="text-gray-600 mb-4">{{ $description }}</p>
    @if(isset($footer))
        <div class="text-sm text-gray-500 pt-4 border-t">
            {{ $footer }}
        </div>
    @endif
</div>
