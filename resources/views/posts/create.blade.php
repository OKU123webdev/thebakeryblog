<x-layout>
    <a href="/" class="text-secondary" style="font-size: 1.5em; text-decoration:none;">
        <i class="bi bi-arrow-left-circle" ></i> Back to all posts
    </a>

    <!-- container -->
    <div class="row justify-content-center mt-4 mb-4 pt-3 pb-3 rounded border bg-light">
        <div class="col-md-8">
            <!-- heading -->
            <h1 class="display-5 mb-4">Create New Post</h1>
            @if(session('success'))
                <div class="alert alert-sucess">
                    {{ session('success')}}
                </div>
            @endif

            <!-- validation errors -->
                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            <form method="POST" action="{{ url('posts') }}" enctype="multipart/form-data">
                @csrf
                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" 
                        value="{{ old('title') }}" required>
                </div>

                <!-- Excerpt -->
                <div class="mb-3">
                    <label for="excerpt" class="form-label">Excerpt</label>
                    <textarea name="excerpt" id="excerpt" class="form-control" rows="2" required>{{ old('excerpt') }}</textarea>
                </div>

                <!-- Body -->
                <div class="mb-3">
                    <label for="body" class="form-label">Body</label>
                    <textarea name="body" id="body" class="form-control" rows="5" required>{{ old('body') }}</textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" name="image" id="image" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-secondary rounded-pill">Create Post</button>

                
            </form>
        </div>
    </div>

</x-layout>