<x-layout>
            <!-- Back button -->
            <a href="/" class="text-secondary" style="font-size: 1.5em; text-decoration:none;">
                <i class="bi bi-arrow-left-circle" ></i> Back to all posts
            </a>
            <!-- container (body/image) -->
            <div class="container my-4">
                <div class="card bg-light p-4">
                    <!-- Title/author/excerpt -->
                    <div class="my-2">
                        <h1 class="display-1">{{ $post->title }}</h1>
                        <p class="lead">{{ $post->excerpt }}</p>
                        <footer class="blockquote-footer">By {{ $post->author->name ?? 'Unknown Author'}}</footer>
                    </div>
                    <!-- fave button -->
                    {{-- <div class="d-flex justify-content-end mb-3">
                        <form method="POST" action="/posts/{{ $post->id }}/favourite">
                            @csrf
                            <button type="submit" class="btn fave-btn rounded-pill" id="fave-btn">
                                <i class="bi bi-heart" id="heart"></i> Add to favourites
                            </button>
                        </form>
                    </div>  --}}  
                    <div class="d-flex justify-content-end mb-3">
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
                    <div class="row align-items-center bg-light-subtle py-3">
                        <!-- body -->
                        <div class="col-md-8">
                            <div>{{ $post->body }}</div>
                            
                        </div>

                        <!-- image -->
                        <div class="col-md-4">
                            <img src="{{ url('/posts/images/' . $post->id) }}" alt="{ $post->title }" class="img-fluid" style="object-fit:cover; width: 100%; height: 100%";>
                            <div class="d-flex justify-content-end mt-3">
                                <small class="text-muted">Last updated {{ $post->updated_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        
                    </div>  
                    
                </div>
                <!-- comment section -->
                <x-post-comment :post="$post"/>
            </div>  
</x-layout>