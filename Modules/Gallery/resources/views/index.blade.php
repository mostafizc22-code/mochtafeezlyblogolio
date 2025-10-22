@extends('admin.app')
@section('content')
<div class="container">
      @foreach($photos as $file)
    <p>
        📂 {{ $file->filename }}  
        <a href="{{ asset('storage/'.$file->path) }}" target="_blank">Download</a>
    </p>
@endforeach
</div>
@endsection

