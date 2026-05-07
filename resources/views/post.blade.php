<x-layout>
    Home

    @auth
        - {{auth()->user()->name}}
    @endauth

    <section class="grid gap-y-3">
        <h1 class="text-3xl font-bold">#{{ $post->id }} {{$post->title}}</h1>

        <article class="border border-gray-300 rounded grid gap-y-4">
            <img src="{{ asset('404-3.jpg') }}" alt="" class="rounded-t h-full w-full object-cover">

            <div class="p-4 flex flex-col gap-y-2 h-full">
                <div class="flex-grow">
                    <p class="text-gray-400 uppercase">{{$post->category->name}}</p>

                    <p class="text-gray-400 uppercase">{{$post->user->email}}</p>

                    <p class="text-gray-700">{{$post->content}}</p>
                </div>

                <span class="text-gray-400">Messages: {{ count($post->comments) }}</span>

            </div>
        </article>

        <div class="grid gap-y-3">
            <h2 class="text-2xl font-bold">Comments</h2>

            @if (count($post->comments)==0)
                <p class="text-gray-700">No comments</p>
            @else
                <div class="grid gap-y-2">
                    @foreach ($post->comments as $comment)
                            <div class="p-4 flex flex-col gap-y-2 h-full border border-gray-300">
                                <h3 class="text-gray-400 uppercase">{{$comment->user->email}}</h3>

                                <p class="text-gray-700">{{$comment->message}}</p>
                            </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layout>
