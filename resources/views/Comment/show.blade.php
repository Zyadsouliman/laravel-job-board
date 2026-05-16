<x-layout :title="$Pagetitle">
    <h1> {{ $post->title }} </h1>
    <p> {{ $post->content }} </p>
    <p> {{ $post->author }} </p>
    <p> {{ $post->published }} </p>
</x-layout>