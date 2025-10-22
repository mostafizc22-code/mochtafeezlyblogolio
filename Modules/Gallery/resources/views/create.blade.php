@extends('admin.app')
@section('content')
  <div class="container">
    <div class="row justify-content-md-center">
      <div class="">
        <h2 class="mb-4 display-5 text-center">Upload photos</h2>
        <p class="text-success mb-5 text-center">Good comments can help to make a post more informative and engaging, and they can also help to build community among readers.</p>
        <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark-subtle">
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row justify-content-lg-center">
      <div class="col-6 col-lg-9">
                @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="bg-white border rounded shadow-sm overflow-hidden">
          <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row gy-4 gy-xl-5 p-4 p-xl-5">
              <div class="col-12 col-md-4">
                <label for="fullname" class="form-label">Photo title <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text">
                    <i class="bi bi-card-heading"></i>
                  </span>
                  <input type="text" class="form-control" id="fullname" name="title" required>
                </div>
              </div>
              
              <div class="col-12 col-md-4">
                <label for="website" class="form-label">Description</label>
                <div class="input-group">
                  <span class="input-group-text">
                   <i class="bi bi-card-text"></i>
                  </span>
                  <input type="text" class="form-control" id="desc" name="desc">
                </div>
              </div>
              <div class="col-12">
                <label for="photo" class="form-label">Choose files <span class="text-danger">*</span></label>
                <i class="bi bi-card-image"></i><input type="file" id="photo" class="form-control" name="files[]" multiple>
             

              </div>
              
              <div class="col-12">
                <div class="d-grid">
                  <button class="btn btn-success btn-sm" type="submit">Upload</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

    
@endsection