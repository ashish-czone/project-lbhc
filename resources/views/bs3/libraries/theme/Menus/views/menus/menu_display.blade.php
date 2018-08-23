@php $options = $widget->options;
//dd($menu->menuItems);
@endphp
@if($menu)
<ul class="navbar-nav ml-xl-auto">
    @foreach($menu->menuItems as $item)
        <li class="nav-item dropdown">
            <a href="{!! Route::has($item->route)?route($item->route, \Czone\Theme\Menus\MenuHelper::getRouteParamsForType($item)):(strpos($item->route, 'http')?$item->route:url('/'.$item->route)) !!}" class="nav-link @if(!$item->children->isEmpty()) dropdown-toggle @endif" id="fifth-dropdown" @if($item->children->isNotEmpty()) data-toggle="dropdown" @endif aria-haspopup="true" aria-expanded="false">{{$item->title}}</a>
            @if(!$item->children->isEmpty())
                <ul class="dropdown-menu" aria-labelledby="fifth-dropdown">
                    @foreach($item->children as $child)
                        <li class="dropdown">
                            <a href="{!! Route::has($child->route)?route($child->route, \Czone\Theme\Menus\MenuHelper::getRouteParamsForType($child)):(strpos($child->route, 'http')?$item->child:url('/'.$child->route)) !!}" @if(!$child->children->isEmpty())class="dropdown-toggle" data-toggle="dropdown"@endif>{{$child->title}}</a>
                            @if(!$child->children->isEmpty())
                                <ul class="dropdown-menu">
                                    @foreach($child->children as $innerChild)
                                        <li ><a href="{!! Route::has($innerChild->route)?route($innerChild->route, \Czone\Theme\Menus\MenuHelper::getRouteParamsForType($innerChild)):(strpos($innerChild->route, 'http')?$innerChild->route:url('/'.$innerChild->route)) !!}">{{$innerChild->title}}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
@endif