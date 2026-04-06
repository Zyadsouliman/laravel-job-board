<x-layout :title="$Pagetitle">
    <h1>Blog</h1>

    @foreach ($posts as $post)
    <h1 class = "text-2xl">{{ $post->title }}</h1>
    <h1 class = "text-1xl">{{ $post->author }}</h1>
    <p> {{ $post->content }} </p>
    @endforeach

    {{ $posts->links() }}
</x-layout>