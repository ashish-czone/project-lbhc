@php
$menues = \Czone\Theme\Menus\Models\Menu::with(['menuItems' => function($query){
    $query->orderBy('position', 'ASC');
    $query->with(['children' => function($query){
        $query->orderBy('position', 'ASC');
        $query->with(['children' => function($query){
            $query->orderBy('position', 'ASC');
        }]);
    }]);
}])
->get();
//dd($menues[0]->menuItems->toArray(),$menues[1]->menuItems->toArray(), $menues->toArray());
@endphp
<ul class="navbar-nav ml-xl-auto">

    @foreach($menues as $menu)
    <li class="nav-item dropdown">
        <a href="{!! Route::has($menu->route)?route($menu->route, \Czone\Theme\Menus\MenuHelper::getRouteParamsForType($menu)):(strpos($menu->route, 'http')?$menu->route:url('/'.$menu->route)) !!}" class="nav-link @if(!$menu->menuItems->isEmpty()) dropdown-toggle @endif" id="fifth-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{$menu->title}}</a>
        @if(!$menu->menuItems->isEmpty())
        <ul class="dropdown-menu" aria-labelledby="fifth-dropdown">
            @foreach($menu->menuItems as $menuItem)
                <li class="dropdown">
                    <a href="{!! Route::has($menuItem->route)?route($menuItem->route, \Czone\Theme\Menus\MenuHelper::getRouteParamsForType($menuItem)):(strpos($menuItem->route, 'http')?$item->child:url('/'.$menuItem->route)) !!}" @if(!$menuItem->children->isEmpty())class="dropdown-toggle" data-toggle="dropdown"@endif>{{$menuItem->title}}</a>
                    @if(!$menuItem->children->isEmpty())
                    <ul class="dropdown-menu">
                        @foreach($menuItem->children as $innerChild)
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


    <!--<li class="nav-item dropdown ">
        <a href="portfolio-grid-2-3-col.html" class="nav-link dropdown-toggle" id="fifth-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">menu</a>
        <ul class="dropdown-menu" aria-labelledby="fifth-dropdown">
            <li class="dropdown ">
                <a  class="dropdown-toggle" data-toggle="dropdown" href="#">Submenu1</a>
                <ul class="dropdown-menu">
                    <li ><a href="portfolio-list-1.html">Submenu1.1</a></li>
                    <li ><a href="portfolio-list-2.html">Submenu1.2</a></li>
                </ul>
            </li>
            <li ><a href="portfolio-item-2.html">Submenu2</a></li>
            <li ><a href="portfolio-item-3.html">Submenu3</a></li>
        </ul>
    </li>-->

</ul>