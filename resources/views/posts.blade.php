<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <h1 class="text-xl">Ini adalah halaman home about</h1>

    @foreach ($posts as $post)
        <p class="my-4 font-light">{{ $post['title'] }}</p>
        <p class="text-sm text-gray-600">Author: {{ $post['author'] }}</p>
        <p class="mb-6">{{ $post['body'] }}</p>
        <hr>
    @endforeach

</x-layout>
