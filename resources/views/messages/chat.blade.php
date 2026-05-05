@extends('layouts.app4')

@section('content')
<style>
  body {
    background: linear-gradient(135deg, #e0f7fa 0%, #f1f8e9 100%);
  }

  .chat-container {
    max-width: 700px;
    margin: 0 auto;
    padding: 1rem;
    animation: fadeIn 0.6s ease;
  }

  .chat-header {
    font-weight: 600;
    font-size: 1.5rem;
    margin-bottom: 1rem;
    text-align: center;
    color: #333;
  }

  .chat-box {
    height: 420px;
    overflow-y: auto;
    background-color: white;
    border-radius: 1rem;
    padding: 1rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    display: flex;
    flex-direction: column;
    position: relative;
  }

  .message-wrapper {
    display: flex;
    margin-bottom: 0.75rem;
    opacity: 0;
    transform: translateY(10px);
    animation: slideUp 0.4s ease forwards;
  }

  .message {
    max-width: 75%;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    word-wrap: break-word;
    font-size: 0.95rem;
    position: relative;
  }

  .you {
    justify-content: flex-end;
  }

  .you .message {
    background-color: #d1e7dd;
    text-align: right;
    border-bottom-right-radius: 0;
  }

  .other {
    justify-content: flex-start;
  }

  .other .message {
    background-color: #e2e3e5;
    text-align: left;
    border-bottom-left-radius: 0;
  }

  .chat-form textarea {
    resize: none;
    border-radius: 0.75rem;
  }

  .btn-primary {
    border-radius: 1rem;
    padding-left: 2rem;
    padding-right: 2rem;
  }

  @keyframes slideUp {
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: scale(0.98);
    }
    to {
      opacity: 1;
      transform: scale(1);
    }
  }
</style>

<div class="container chat-container">
  <div class="chat-header">
    💬 Chat with {{ $user->name }}
  </div>

  <div class="chat-box mb-4">
    @forelse ($messages as $index => $message)
      <div class="message-wrapper {{ $message->sender_id == Auth::id() ? 'you' : 'other' }}" style="animation-delay: {{ $index * 0.05 }}s;">
        <div class="message">
          <div class="small text-muted mb-1">
            {{ $message->sender_id == Auth::id() ? 'You' : $user->name }}
            <span class="d-block small">{{ $message->created_at->format('d M Y H:i') }}</span>
          </div>
          {{ $message->content }}
        </div>
      </div>
    @empty
      <p class="text-muted text-center">No messages yet.</p>
    @endforelse
  </div>

  <form action="{{ route('messages.send') }}" method="POST" class="chat-form">
    @csrf
    <input type="hidden" name="receiver_id" value="{{ $user->id }}">
    <div class="mb-3">
      <textarea name="content" class="form-control" rows="3" placeholder="Type your message..." required></textarea>
    </div>
    <div class="text-end">
      <button type="submit" class="btn btn-primary">Send</button>
    </div>
  </form>
</div>

<script>
  // Scroll to bottom on load
  window.onload = function () {
    const chatBox = document.querySelector('.chat-box');
    if (chatBox) {
      chatBox.scrollTop = chatBox.scrollHeight;
    }
  };
</script>
@endsection