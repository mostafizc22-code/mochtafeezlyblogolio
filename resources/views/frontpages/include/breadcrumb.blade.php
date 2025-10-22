<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
            {{ $title ?? 'Chroot Web' }}
        </h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ route('frontpage.welcome') }}">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ request()->url() }}">{{ $title }}</a></li>

        </ol>
    </div>
</div>
<!-- Header End -->
