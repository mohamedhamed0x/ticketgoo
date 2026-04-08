<!-- BEGIN: Header-->
<nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
            </ul>
            <ul class="nav navbar-nav">
                <img style="width: 20px;height: 20px;margin-top: 4px; margin-right: 4px;" src="{{url('favicon.ico')}}">
                <h2 class="content-header-title float-start mb-0">  @yield('title')</h2>
            </ul>
        </div>
        <ul class="nav navbar-nav align-items-center ms-auto">


            <li class="nav-item dropdown dropdown-language"><a class="dropdown-toggle nav-link" id="dropdown-flag" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="flag-icon
                        @if(App::isLocale('ar')) flag-icon-sa @else flag-icon-us @endif"></i><span class="selected-language">@if(App::isLocale('ar')) عربى @else English @endif</span></a>
                <div class="dropdown-menu" aria-labelledby="dropdown-flag">
                    <a class="dropdown-item" href="{{route('dashboard.lang-en')}}" data-language="en">
                        <i class="flag-icon flag-icon-us"></i> English
                    </a>
                    <a class="dropdown-item" href="{{route('dashboard.lang-ar')}}" data-language="ar">
                        <i class="flag-icon flag-icon-sa"></i> عربى
                    </a>

                </div>
            </li>

            <li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="user-nav d-sm-flex d-none"><span class="user-name fw-bolder">{{auth()->user()->name ?? ''}}</span><span class="user-status">{{auth()->user()->role ?? 'Admin'}}</span></div><span class="avatar"><img class="round" src="@if(auth()->user()->image != null){{auth()->user()->image}}@else{{url('favicon.ico')}}@endif" alt="avatar" height="40" width="40"><span class="avatar-status-online"></span></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="#"><i class="me-50" data-feather="user"></i> Profile</a>
                    <a class="dropdown-item" href="#"><i class="me-50" data-feather="settings"></i> Settings</a>
                    <div class="dropdown-divider"></div>

                    <form method="post" action="{{route('dashboard.logout')}}">
                        {{ csrf_field() }}
                        <button type=submit class="dropdown-item" style="width: 100%"><i class="me-50" data-feather="power"></i>
                            {!! __('Log out') !!}
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- END: Header-->
