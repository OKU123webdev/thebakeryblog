<x-layout>
    <!-- Back button -->
    <a href="/" class="text-secondary" style="font-size: 1.5em; text-decoration:none;">
        <i class="bi bi-arrow-left-circle" ></i> Back to all posts
    </a>

    <!-- container -->
    <div class="row justify-content-center mt-4 mb-4 pt-3 pb-3 rounded border bg-light">
        <div class="col-md-8">
            <!-- heading -->
            <h1 class="display-5 mb-4">Edit Post</h1>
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

            <form method="POST" action="/posts/{{ $id }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" 
                        value="{{ old('title', $title) }}" required>
                </div>

                <!-- Excerpt -->
                <div class="mb-3">
                    <label for="excerpt" class="form-label">Excerpt</label>
                    <textarea name="excerpt" id="excerpt" class="form-control" rows="2" required>{{ old('excerpt', $excerpt) }}</textarea>
                </div>

                <!-- Body -->
                <div class="mb-3">
                    <label for="body" class="form-label">Body</label>
                    <textarea name="body" id="body" class="form-control" rows="5" required>{{ old('body', $body) }}</textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    
                    <!-- show current image -->
                    @if ($image)
                        <div id="currentImg">
                            <p>Current image:<p>
                            <img src="{{ url('/posts/images/' . $id )}}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary mb-2" id="changeImage">Change Image</button>
                        <div id="newImg" style="display:none;">
                            <input type="file" name="image" id="newImageUpload" class="form-control">
                        </div>
                    @else
                        <input type="file" name="image" id="image" class="form-control" required>
                    @endif
                
                </div>

                <button type="submit" class="btn btn-secondary rounded-pill">Update Post</button>

                
            </form>
        </div>
    </div>

    <script>
        let changeBtn = document.getElementById('changeImage');
        let newImage = document.getElementById('newImg');
        let showImg = document.getElementById('currentImg');

        if(changeBtn) {
            changeBtn.addEventListener('click', function(){
                newImage.style.display = 'block';
                changeBtn.style.display = 'none';
                showImg.style.display = 'none';
            });
        }
    </script>
</x-layout>