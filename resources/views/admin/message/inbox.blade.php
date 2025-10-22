@extends('admin.app')

@section('title', 'Messages Inbox')
@section('content')
<div class="container-fluid py-5">
    <div class="row">
        <!-- Conversations List -->
        <div class="col-md-8">
            <h5 class="mb-3">Inbox</h5>
            <ul class="list-group">
                <!-- Example Conversation Loop -->
                @foreach($messages as $message)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.messages.show', $message->id) }}" class="text-decoration-none">
                            <div>
                            <strong>{{ $message->name }}  </strong><p>{{ $message->email }}</p>

                                <p>{{ $message->subject ?? 'No Subject' }} </p>

                                <span class="badge bg-danger">{{$message->message_type}} </span>  

                            </div>
                        </a>
                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>

  
    </div>
</div>
@endsection
