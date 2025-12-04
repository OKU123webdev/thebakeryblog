<div class="my-4">
    <h3 class="display-5 mb-3">Comments</h3>

    <!-- Show comments -->
    @if ($post->comments->count())
        @foreach ($post->comments as $comment)
            <div class="card rounded-3 mb-3">
                <div class="card-body">
                    <p class="fw-bold mb-0">{{ $comment->author->name }} </p>
                    <small class="text-muted d-block mb-2">
                        {{ $comment->created_at->format('d M Y, H:i')}}
                    </small>
                    <p>{{ $comment->body }}</p>

                    <!-- delete comment -->
                    @if (auth()->check() && auth()->id() === $comment->user_id)
                        <form method="POST" action="/comments/{{ $comment->id}}/delete">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger mt-2"
                                onclick="return confirm('Are you sure you want to delete this comment?')">Remove comment
                            </button>
                        </form>
                    @endif 
                </div>

                     

            </div>
        @endforeach
    @else
        <p class="text-muted">No comments yet.</p>
    @endif

    <!-- Comment form -->
    @auth
        <div class="card mb-4 bg-body-secondary">
            <div class="card-body">
                <form method="POST" action="/posts/{{ $post->slug }}/comments">
                    @csrf
                    <div class="mb-3 ">
                        <label for="userComment" class="form-label fw-semibold">Share your thoughts</label>
                        <textarea class="form-control" name="userComment" id="userComment" rows="4" placeholder="Leave your comment here..." required></textarea>
                        @error('userComment')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-secondary rounded-pill px-4">Post</button>
                </form>
            </div>
        </div>
    @endauth

    

</div>