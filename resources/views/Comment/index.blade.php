<x-layout :title="$Pagetitle">
    <h1>Comment Exploring {Testing}</h1>

    @foreach ($comments as $comment)
    <h1 class = "text-2xl">{{ $comment->author }}</h1>
    <p>{{ $comment->about }}</p>
    <a href="/blog/{{ $comment->post->id }}">{{ $comment->post->title }}</a>
    @endforeach
</x-layout>