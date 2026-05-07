<x-layout>
    @auth
    @php
        $user = auth()->user()
    @endphp

    Dashboard - {{$user->name}}

    <section class="grid gap-y-3">
        <div class="grid gap-y-3">
            <h1 class="text-3xl font-bold">My posts</h1>

            <form action="">
                <div class="flex justify-between">
                    <select name="" id="" class="border border-gray-200 p-2 outline-none">
                        <option disabled selected>Выберите категорию</option>
                    </select>

                    <button class="bg-gray-600 text-gray-50 hover:bg-gray-700 py-2 px-10 rounded">Search</button>
                </div>
            </form>

            @if (count($user->posts)==0)
                <p class="text-gray-700">No posts</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($user->posts as $post)
                        <article class="border border-gray-300 rounded grid grid-rows-[300px_1fr] gap-y-4">
                            <img src="{{ asset('404-3.jpg') }}" alt="" class="rounded-t h-full w-full object-cover">

                            <div class="p-4 flex flex-col gap-y-2 h-full">
                                <div class="flex-grow">
                                    <p class="text-gray-400 uppercase">{{$post->category->name}}</p>

                                    <h2 class="text-2xl font-bold">{{$post->title}}</h2>

                                    <p class="text-gray-700">{{str()->substr($post->content, 0, 150)}}...</p>
                                </div>

                                <div class="flex justify-between">
                                    <a href="{{ route('post.show', $post) }}" class="text-blue-500">Learn more</a>

                                    <span class="text-gray-400">Messages: {{ count($post->comments) }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid gap-y-3">
            <h1 class="text-3xl font-bold">My comments</h1>

            @if (count($user->comments)==0)
                    <p class="text-gray-700">No comments</p>
            @else
                    <div class="grid gap-y-2">
                        @foreach ($user->comments as $comment)
                                <div class="p-4 flex flex-col gap-y-2 h-full border border-gray-300">
                                    <p class="text-gray-700">{{$comment->message}}</p>

                                    <span><a href="{{ route('post.show', $comment->post_id) }}" class="text-blue-500">To post</a></span>
                                </div>
                        @endforeach
                    </div>
            @endif
        </div>
    </section>
    @endauth
</x-layout>
