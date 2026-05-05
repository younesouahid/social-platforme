@extends('layouts.app')

@section('content')
  <div class="sticky-create bg-white pb-3">
  <button class="btn btn-success px-4 d-block mx-auto my-3 text-center" data-bs-toggle="modal" data-bs-target="#createPostModal">
    ➕ Create Post
  </button>
</div>

<div class="modal fade" id="createPostModal" tabindex="-1" aria-labelledby="createPostModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{route('post.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="createPostModalLabel">Create New Post</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
      
          <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" class="form-control" id="content" rows="4" required></textarea>
          </div>
          <div class="mb-3">
  <label for="media_url" class="form-label">Upload Media</label>
  <input type="file" name="media_url" id="media_url" class="form-control" >
</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Post</button>
        </div>
      </form>
    </div>
  </div>
</div>
<div id="cards-container" >
  <!-- Card 1 -->
    
    @foreach ($posts as $post)
    <div class="card my-3">
@if ($post->media_url)
      <img src="{{ asset('storage/' . $post->media_url) }}" class="card-img-top" alt="Post Media">
    @endif     
     <div class="card-body">
          
          <div class="d-flex align-items-center mb-2">
    <img src="{{ $post->user->profile_picture }}" alt="Profile Picture" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
    <h5 class="mb-0">{{ $post->user->name }}</h5>
  </div>
        <p class="card-text">{{ $post->content}}</p>
      </div>

      <div class="card-footer bg-white border-top-0 d-flex justify-content-between">
<form action="{{ route('posts.like', $post['id']) }}" method="POST">
    @csrf
   <button class="btn btn-outline-primary btn-sm px-3 py-1">
  👍 Like ({{ $post->likes()->count() }})
</button>
</form>
       <!-- Comment Modal -->
<button class="btn btn-outline-secondary btn-sm px-3 py-1" data-bs-toggle="modal" data-bs-target="#commentModal{{ $post->id }}">
  💬 Comment
</button>
@if (Auth::id() === $post->user_id)

  <!-- Delete Button to open modal -->
  <button type="button" class="btn btn-outline-danger btn-sm px-3 py-1" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $post->id }}">
  🗑️ Delete
</button>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteModal{{ $post->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $post->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
          @csrf
          @method('DELETE')

          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel{{ $post->id }}">Confirm Deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            Are you sure you want to delete this post? This action cannot be undone.
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endif

<!-- Comment Modal for This Post -->
<div class="modal fade" id="commentModal{{ $post->id }}" tabindex="-1" aria-labelledby="commentModalLabel{{ $post->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('comments.store') }}" method="POST">
      @csrf
      <input type="hidden" name="post_id" value="{{ $post->id }}">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Comments for {{ $post->user->name }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <!-- Show Existing Comments -->
          <div class="mb-3" style="max-height: 200px; overflow-y: auto;">
            @forelse ($post->comments as $comment)
  <div class="border rounded p-2 mb-2">
    <div class="d-flex align-items-center mb-1">
      <img src="{{ $comment->user->profile_picture }}" alt="Profile Picture" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
      <strong class="mb-0">{{ $comment->user->name }}</strong>
    </div>
    <div>{{ $comment->content }}</div>
  </div>
@empty
  <p>No comments yet.</p>
@endforelse

          </div>

          <!-- Add New Comment -->
          <textarea name="content" class="form-control" rows="3" placeholder="Write your comment..." required></textarea>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Post Comment</button>
        </div>
      </div>
    </form>
  </div>
</div>
      </div>
      </div>
    @endforeach
  

</div>
  
@endsection
<script>
  function setPostId(postId) {
    document.getElementById('modal_post_id').value = postId;
  }
</script>