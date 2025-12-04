<x-layout>
    <div>
        <!-- if viewing author -->
        @if (!empty($viewAuthor))
            <a href="/" class="text-secondary mb-3" style="font-size: 1.5em; text-decoration:none;">
                <i class="bi bi-arrow-left-circle" ></i> Back to all posts
            </a>
            <p class="fw-bold mt-3">Posts by {{ $viewAuthor->name }}:</p>
        @else
            <!-- normal page -->
            <h1 class="display-5">Welcome to the Bakery Blog</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras lacinia vitae nibh sed suscipit. Nunc metus lectus, pretium vitae felis rutrum, iaculis convallis ante. Maecenas nec accumsan dolor, vitae cursus magna.</p>
        @endif


        <!-- buttons -->
        @if (auth()->check() && empty($viewAuthor))
            <div class="mb-3 d-flex justify-content-end gap-2">
                <!-- create post ADMIN ONLY -->
                @can('create', App\Models\Post::class)
                    <a href="/posts/create" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-pencil"></i> Create New Post
                    </a>
                @endcan
                <!-- my favourites -->
                <form action="{{ $viewFavourites ? '/' : '/posts/favourites' }}" method="GET">
                    <button type="submit" class="btn fave-btn rounded-pill">
                        <i class="bi {{ $viewFavourites ? 'bi-heart-fill' : 'bi-heart'}}"></i> My Favourites
                    </button>
                </form>
            </div>
        @endif
    </div>
    <div class="container">
        @if ($posts->isEmpty())
            <!-- no posts avaliable -->
            @if (!empty($viewFavourites))
                <p class="mt-4"> You have no favourite posts.</p>
            @else
                <p class="mt-4">No posts available</p>
            @endif
        @else
            <!-- posts/card loop -->
            <div class="row">
                @foreach ($posts as $post)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <!-- post img -->
                            @if ($post->image)
                                <img src="{{ url('/posts/images/' . $post->id . '?t=' . strtotime($post->updated_at)) }}) }}" class="card-img-top" alt="{{ $post->title }}" style="object-fit: cover; height:200px;">
                            @endif
                            <!-- post content -->
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between">
                                    <!-- post title -->
                                    <h5 class="card-title">
                                        <a href="/posts/{{ $post->slug }}" class="text-dark text-decoration-none">{{ $post->title }}</a>
                                    </h5>
                                    <!-- author only buttons -->
                                    @if(auth()->check() && auth()->id() === $post->user_id)
                                        <div class="d-flex gap-1">
                                            {{-- EDIT POST --}}
                                            <a href="/posts/{{ $post->id }}/edit" class="btn btn-sm btn-outline-primary">Edit Post</a>
                                            {{-- DELETE POST --}}
                                            <form method="POST" action="/posts/{{ $post->id }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete Post</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                                <!-- author name -->
                                <p class="card-subtitle mb-2 text-muted">
                                    By <a class="text-muted" href="/authors/{{ $post->author->id }}">{{ $post->author->name }}</a>
                                </p>
                                <!-- excerpt -->
                                <p class="card-text">{{ $post->excerpt }}</p>
                            </div>
                            <!-- card footer -->
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <small class="text-muted">Last updated {{ $post->updated_at->diffForHumans() }}</small>
                                @if (auth()->check())
                                    <form method="POST" action="/posts/{{ $post->id }}/favourite">
                                        @csrf
                                        <button type="submit" class="btn fave-btn rounded-pill">
                                            @if (auth()->user()->favourites->contains($post->id))
                                                <i class="bi bi-heart-fill"></i> Added to favourites
                                            @else
                                                <i class="bi bi-heart"></i> Add to favourites
                                            @endif
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        
    </div>
</x-layout>
