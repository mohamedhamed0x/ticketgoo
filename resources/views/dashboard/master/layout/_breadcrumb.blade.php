<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">{{__('Home')}}</a>
    </li>
    @isset($levelOneName)
        <li class="breadcrumb-item"><a href="{{$levelOneRoute ?? '#'}}">{{$levelOneName}}</a>
        </li>
    @endisset
    @isset($levelTwoName)
    <li class="breadcrumb-item active">{{$levelTwoName}}
    </li>
    @endisset
</ol>
