<x-layout :title="$Pagetitle">
    <h1>Tag Exploring {Testing}</h1>

    @foreach ($tags as $tag)
    <h1 class = "text-2xl">{{ $tag->title }}</h1>
    @endforeach
</x-layout>