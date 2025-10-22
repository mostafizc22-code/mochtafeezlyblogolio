  <!-- Sidebar -->
  <div class="col-lg-3">
      <div class="card mb-4">
          <div class="card-header bg-success text-white">Categories</div>
          <ul class="list-group list-group-flush">
              @foreach ($categories as $cat)
                  <li class="list-group-item">
                      <i class="fas fa-folder"></i> <a href="" class="text-decoration-none">{{ $cat->title }}</a>
                  </li>
              @endforeach
          </ul>
      </div>
  </div>
