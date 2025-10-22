<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="description" content="Admin Dashboard">
    <meta name="author" content="Mochtafeez">
    <meta name="keywords" content="admin, dashboard, management">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />

    <style>
        body {
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 56px;
            /* below navbar */
            left: 0;
            width: 250px;
            height: 100%;
            background: #f8f9fa;
            padding-top: 1rem;
            transition: transform 0.3s ease;
            z-index: 1050;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        @media (min-width: 768px) {
            .sidebar {
                transform: none !important;
                /* always visible on desktop */
            }
        }

        .content {
            margin-top: 56px;
            margin-left: 0;
            padding: 1rem;
            transition: margin-left 0.3s ease;
        }

        @media (min-width: 768px) {
            .content {
                margin-left: 250px;
            }
        }
    </style>
</head>

<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top text-success">
        <div class="container-fluid">
            <button class="btn btn-outline-success d-md-none me-2" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand p-0">
                <p class="text-success mb-0 p-1 border border-success rounded-1">
                    <i class="fas fa-globe-europe text-success"></i> ChrootWeb
                </p>
            </a>

            <div class="dropdown ms-auto me-3">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fas fa-user-circle fa-lg"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <nav class="sidebar collapsed d-md-block text-success" id="sidebarMenu">
        <ul class="nav flex-column text-success">

            {{-- Dashboard --}}
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active text-dark' : 'text-success' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            {{-- User Management --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#userManagementSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.users.*') ? 'true' : 'false' }}">
                    <i class="fas fa-cogs me-2"></i> User Management
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="userManagementSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.users.create') }}">
                                Create New User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.users.index') }}">
                                View All Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">User Permission</a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Pages Management --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link text-success {{ request()->routeIs('admin.pages.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#pagesManagementSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.pages.*') ? 'true' : 'false' }}">
                    <i class="fas fa-file-alt me-2"></i> Pages Management
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.pages.*') ? 'show' : '' }}" id="pagesManagementSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.pages.create') }}">
                                Create New Page
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.index') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.pages.index') }}">
                                View All Pages
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Posts Management --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link text-success {{ request()->routeIs('admin.posts.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#postsManagementSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.posts.*') ? 'true' : 'false' }}">
                    <i class="fas fa-pen me-2"></i> Posts Management
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.posts.*') ? 'show' : '' }}" id="postsManagementSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.posts.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.posts.create') }}">
                                Create New Post
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.posts.index') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.posts.index') }}">
                                View All Posts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.categories.create') }}">
                                Manage Categories
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Messages --}}
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active text-dark' : 'text-success' }}"
                    href="{{ route('admin.messages.index') }}">
                    <i class="fas fa-envelope me-2"></i> Messages
                </a>
            </li>

            {{-- Settings --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#settingsSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.settings.*') ? 'true' : 'false' }}">
                    <i class="fas fa-cogs me-2"></i> Settings
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.settings.*') ? 'show' : '' }}" id="settingsSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.header') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.settings.header') }}">
                                Header Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.hero') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.settings.hero') }}">
                                Hero Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.social_media') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.settings.social_media') }}">
                                Social Media Links
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Translations --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link {{ request()->routeIs('admin.translations.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#translationsSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.translations.*') ? 'true' : 'false' }}">
                    <i class="fas fa-language me-2"></i> Translations
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.translations.*') ? 'show' : '' }}"
                    id="translationsSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.translations.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.translations.create') }}">
                                Create Translations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.translations.index') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.translations.index') }}">
                                View Translations
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Portfolio --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link {{ request()->routeIs('admin.portfolio.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#portfolioSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.portfolio.*') ? 'true' : 'false' }}">
                    <i class="fas fa-briefcase me-2"></i> Portfolio
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.portfolio.*') ? 'show' : '' }}"
                    id="portfolioSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.portfolio.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.portfolio.create') }}">
                                Create Portfolio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.portfolio.index') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.portfolio.index') }}">
                                View Portfolio
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Videos --}}
            <li class="nav-item text-success mb-2">
                <a class="nav-link {{ request()->routeIs('admin.videos.*') ? 'text-dark' : 'collapsed text-success' }}"
                    href="#videosSubmenu" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->routeIs('admin.videos.*') ? 'true' : 'false' }}">
                    <i class="fas fa-briefcase me-2"></i> Videos
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.videos.*') ? 'show' : '' }}"
                    id="videosSubmenu">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.videos.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.videos.create') }}">
                                Create videos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.videos.index') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.videos.index') }}">
                                View videos
                            </a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.vcategories.create') ? 'active text-dark' : 'text-success' }}"
                                href="{{ route('admin.vcategories.create') }}">
                                Categories
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
                   

            {{-- Reports --}}
            <li class="nav-item mb-2">
                <a class="nav-link" href="#"><i class="fas fa-file-alt me-2"></i> Reports</a>
            </li>

            {{-- Logout --}}
            <li class="nav-item mb-2">
                <a class="nav-link" href="#"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </li>
        </ul>

        <div class="position-absolute bottom-10 w-100 p-3">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-success w-100">Go to Website</a>
        </div>
    </nav>


