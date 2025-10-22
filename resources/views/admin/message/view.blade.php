@extends('admin.app')

@section('title', 'View Conversation')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <!-- Conversation Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">
                        Conversation:
                        <span class="text-primary">{{ $message->subject ?? 'No Subject' }}</span>
                    </h5>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-secondary">← Back to Inbox</a>
                </div>

                <!-- Messages Thread -->
                <div class="border rounded p-3 mb-3" style="height:450px; overflow-y:auto;">

                    <div class="mb-4">
                        <div class="">
                            <span class="fw-bold">{{ $message->name }} -> {{ $message->email }}</span><br>
                            <span class="d-inline-block px-3 py-2 rounded">
                            
                                <span class="badge bg-danger">{{$message->message_type}} </span>
                                <span class="text-muted">{{ $message->created_at->format('d M Y, h:i A') }}</span>
                                <div class="mt-2">
                                <p>Subject:</p> 
                                {{ $message->subject}} <br>
                                </div>
                                
                                <br>
                                <div class="mt-2">
                                <p>Message body:</p>
                                    {{ $message->message }}
                                </div>
                            </span>
                        </div>
                    </div>

                </div>



            </div>
        </div>
    </div>
@endsection
