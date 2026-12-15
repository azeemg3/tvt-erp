<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Toggle menu"><span class="dt-icon-btn"><i class="fas fa-bars"></i></span></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('modules.index') }}" class="nav-link" title="Switch module">
                <span class="dt-module-chip">
                    <i class="fas fa-th-large"></i> Modules
                    @isset($activeModule)
                        @if($activeModule)
                            <span class="badge ml-1">{{ $activeModule['label'] }}</span>
                        @endif
                    @endisset
                </span>
            </a>
        </li>
    </ul>

    <!-- SEARCH FORM -->
    {{--<form class="form-inline ml-3">--}}
        {{--<div class="input-group input-group-sm">--}}
            {{--<input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">--}}
            {{--<div class="input-group-append">--}}
                {{--<button class="btn btn-navbar" type="submit">--}}
                    {{--<i class="fas fa-search"></i>--}}
                {{--</button>--}}
            {{--</div>--}}
        {{--</div>--}}
    {{--</form>--}}

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Messages Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" title="Messages">
                <span class="dt-icon-btn">
                    <i class="far fa-comments"></i>
                    <span class="badge badge-danger navbar-badge">0</span>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <a href="#" class="dropdown-item">
                    <!-- Message Start -->
                    <div class="media">
                        <img src="{{ URL::asset('public/dist/img/user1-128x128.jpg') }}" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                Brad Diesel
                                <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                            </h3>
                            <p class="text-sm">Call me whenever you can...</p>
                            <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                        </div>
                    </div>
                    <!-- Message End -->
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <!-- Message Start -->
                    <div class="media">
                        <img src="{{ URL::asset('public/dist/img/user8-128x128.jpg') }}" alt="User Avatar" class="img-size-50 img-circle mr-3">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                John Pierce
                                <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                            </h3>
                            <p class="text-sm">I got your message bro</p>
                            <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                        </div>
                    </div>
                    <!-- Message End -->
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <!-- Message Start -->
                    <div class="media">
                        <img src="{{ URL::asset('public/dist/img/user3-128x128.jpg') }}" alt="User Avatar" class="img-size-50 img-circle mr-3">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                Nora Silvester
                                <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                            </h3>
                            <p class="text-sm">The subject goes here</p>
                            <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                        </div>
                    </div>
                    <!-- Message End -->
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
            </div>
        </li>
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" title="Notifications">
                <span class="dt-icon-btn">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge">{{ auth()->user()->unreadNotifications()->count() }}</span>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">{{ auth()->user()->unreadNotifications()->count() }} Notifications</span>
                <div class="dropdown-divider"></div>
                @foreach(auth()->user()->unreadNotifications as $notification)
                <a href="#" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> {{ $notification->data['name'] }}
                    <span class="float-right text-muted text-sm">{{ \App\Helpers\CommonHelper::count_minutes($notification->created_at) }}</span>
                </a>
                <div class="dropdown-divider"></div>
                @endforeach
                {{--<a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>--}}
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button" title="Panel">
                <span class="dt-icon-btn"><i class="fas fa-th-large"></i></span>
            </a>
        </li>
        <!-- User menu (logout moved here; same route) -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" title="{{ auth()->user()->name }}">
                <span class="dt-user-toggle">
                    <span class="dt-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="dt-user-name d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <i class="fas fa-angle-down text-muted d-none d-md-inline"></i>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right dt-user-menu" style="min-width: 220px;">
                <div class="dt-user-head">
                    <span class="dt-avatar dt-avatar-lg">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <div class="min-width-0">
                        <strong class="text-truncate">{{ auth()->user()->name }}</strong>
                        <small class="d-block text-truncate">{{ auth()->user()->email }}</small>
                    </div>
                </div>
                <a href="{{ route('modules.index') }}" class="dropdown-item mt-1">
                    <i class="fas fa-th-large mr-2"></i> Switch Module
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item text-danger">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->