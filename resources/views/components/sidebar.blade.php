  <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">Recent Posts</div>
                    <ul class="list-group list-group-flush">
                        @foreach ($newpost as $postsrecent)
                            <li class="list-group-item">
                                <a href="{{ route('post.show', $postsrecent->slug) }}" class="text-decoration-none">
                                    <i class="fas fa-blog"></i> {{ Str::limit($postsrecent->title, 30, '...') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-success text-white">Categories</div>
                    <ul class="list-group list-group-flush">
                        @foreach ($categories as $cat)
                            <li class="list-group-item">
                                <i class="fas fa-folder"></i> <a href="{{ route('post.category', $cat->slug) }}"
                                    class="text-decoration-none">{{ $cat->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">Archives</div>
                    <ul class="list-group list-group-flush">
                        @foreach ($archives as $archive)
                            <li class="list-group-item">
                                <i class="fas fa-archive"></i>
                                <a href="{{ route('post.archive', ['month' => $archive->month, 'year' => $archive->year]) }}"
                                    class="text-decoration-none">
                                    {{ \Carbon\Carbon::create()->month($archive->month)->format('F') }}
                                    {{ $archive->year }} ({{ $archive->post_count }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>