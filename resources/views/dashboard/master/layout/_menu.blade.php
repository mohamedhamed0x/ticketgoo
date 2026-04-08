<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard') || Request::is('dashboard/home')) active @endif" href="{{route('dashboard.home')}}">
            <i data-feather="home"></i><span class="menu-title text-truncate" data-i18n="Home">{{__('Dashboard')}}</span>
        </a>
    </li>

    <li class="navigation-header">
        <span data-i18n="Commerce">{{ __('Commerce') }}</span><i data-feather="more-horizontal"></i>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/orders*')) active @endif" href="{{route('dashboard.orders.index')}}">
            <i data-feather='shopping-bag'></i>
            <span class="menu-title text-truncate" data-i18n="Orders">{{__('Orders')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\Order::count()}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/promo-codes*')) active @endif" href="{{route('dashboard.promo-codes.index')}}">
            <i data-feather='tag'></i>
            <span class="menu-title text-truncate" data-i18n="Promo Codes">{{__('Promo Codes')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\PromoCode::count()}}</span>
        </a>
    </li>

    <li class="navigation-header">
        <span data-i18n="Content">{{ __('Event Management') }}</span><i data-feather="more-horizontal"></i>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/events*')) active @endif" href="{{route('dashboard.events.index')}}">
            <i data-feather='calendar'></i>
            <span class="menu-title text-truncate" data-i18n="Events">{{__('Events')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\Event::count()}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/leagues*')) active @endif" href="{{route('dashboard.leagues.index')}}">
            <i data-feather='award'></i>
            <span class="menu-title text-truncate" data-i18n="Leagues">{{__('Leagues')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\League::count()}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/teams*')) active @endif" href="{{route('dashboard.teams.index')}}">
            <i data-feather='users'></i>
            <span class="menu-title text-truncate" data-i18n="Teams">{{__('Teams')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\Team::count()}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/stadiums*')) active @endif" href="{{route('dashboard.stadiums.index')}}">
            <i data-feather='map-pin'></i>
            <span class="menu-title text-truncate" data-i18n="Stadiums">{{__('Stadiums')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\Stadium::count()}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/game-types*')) active @endif" href="{{route('dashboard.game-types.index')}}">
            <i data-feather='package'></i>
            <span class="menu-title text-truncate" data-i18n="Game Types">{{__('Game Types')}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/api-sports*')) active @endif" href="{{ route('dashboard.api-sports.index') }}">
            <i data-feather='activity'></i>
            <span class="menu-title text-truncate" data-i18n="API-Sports">{{ __('API-Sports Sync') }}</span>
        </a>
    </li>

    <li class="navigation-header">
        <span data-i18n="Site">{{ __('Website CMS') }}</span><i data-feather="more-horizontal"></i>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/pages*')) active @endif" href="{{route('dashboard.pages.index')}}">
            <i data-feather='layout'></i>
            <span class="menu-title text-truncate" data-i18n="Pages">{{__('Pages')}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/news*')) active @endif" href="{{route('dashboard.news.index')}}">
            <i data-feather='file-text'></i>
            <span class="menu-title text-truncate" data-i18n="News">{{__('News / Blog')}}</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/faqs*')) active @endif" href="{{route('dashboard.faqs.index')}}">
            <i data-feather='help-circle'></i>
            <span class="menu-title text-truncate" data-i18n="Faqs">{{__('FAQs')}}</span>
        </a>
    </li>

    <li class="navigation-header">
        <span data-i18n="Users">{{ __('Access Control') }}</span><i data-feather="more-horizontal"></i>
    </li>

    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/users*')) active @endif" href="{{route('dashboard.users.index')}}">
            <i data-feather="user"></i>
            <span class="menu-title text-truncate" data-i18n="Clients">{{__('Customers')}}</span>
            <span class="badge badge-light-primary rounded-pill ms-auto me-1">{{\App\Models\User::count()}}</span>
        </a>
    </li>

    @can('show admins')
    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/admins*')) active @endif" href="{{route('dashboard.admins.index')}}">
            <i data-feather="shield"></i>
            <span class="menu-title text-truncate" data-i18n="Admins">{{__('Admins')}}</span>
        </a>
    </li>
    @endcan

    @can('show roles')
    <li class="nav-item">
        <a class="d-flex align-items-center @if(Request::is('dashboard/roles*')) active @endif" href="{{route('dashboard.roles.index')}}">
            <i data-feather="key"></i>
            <span class="menu-title text-truncate" data-i18n="Roles">{{__('Roles & Permissions')}}</span>
        </a>
    </li>
    @endcan

    <li class="navigation-header">
        <span data-i18n="Settings">{{ __('System') }}</span><i data-feather="more-horizontal"></i>
    </li>

    <li class="nav-item @if(Request::is('dashboard/messages*') || Request::is('dashboard/contacts')) open @endif">
        <a class="d-flex align-items-center">
            <i data-feather='message-square'></i>
            <span class="menu-title text-truncate" data-i18n="Support Messages">{{__('Inbox')}}</span>
        </a>
        <ul class="menu-content">
            <li>
                <a class="d-flex align-items-center @if(Request::is('dashboard/contacts')) active @endif" href="{{ route('dashboard.contacts.index') }}">
                    <i data-feather="circle"></i>
                    <span class="menu-item text-truncate">{{ __('Support Tickets') }}</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="nav-item @if( Request::is('dashboard/system-options') || Request::is('dashboard/site-settings*') || Request::is('dashboard/storefront-settings*')) open @endif">
        <a class="d-flex align-items-center">
            <i data-feather="settings"></i>
            <span class="menu-title text-truncate" data-i18n="Settings">{{__('Settings')}}</span>
        </a>
        <ul class="menu-content">
            <li>
                <a class="d-flex align-items-center @if(Request::is('dashboard/storefront-settings*')) active @endif" href="{{route('dashboard.storefront-settings.index')}}">
                    <i data-feather="circle"></i>
                    <span class="menu-item text-truncate">{{__('Storefront')}}</span>
                </a>
            </li>
            <li>
                <a class="d-flex align-items-center @if(Request::is('dashboard/site-settings*')) active @endif" href="{{route('dashboard.settings.index')}}">
                    <i data-feather="circle"></i>
                    <span class="menu-item text-truncate">{{__('Site Meta')}}</span>
                </a>
            </li>
            <li>
                <a class="d-flex align-items-center @if(Request::is('dashboard/system-options*')) active @endif" href="{{route('dashboard.system-options.index')}}">
                    <i data-feather="circle"></i>
                    <span class="menu-item text-truncate">{{__('System Options')}}</span>
                </a>
            </li>
        </ul>
    </li>
</ul>
