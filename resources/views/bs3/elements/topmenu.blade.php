<?php
$menues = \Czone\Theme\Menus\Models\Menu::with('menuItems')->get();
    //var_dump($menues[0]->menuItems->toArray(), $menues->toArray());exit;
?>
<ul class="navbar-nav ml-xl-auto">

    @foreach($menues as $menue)
    <li class="nav-item dropdown ">
        <a href="portfolio-grid-2-3-col.html" class="nav-link dropdown-toggle" id="fifth-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{$menue->title}}</a>
        <ul class="dropdown-menu" aria-labelledby="fifth-dropdown">
            @foreach($menue->menuItems as $menuItem)
            <li class="dropdown ">
                <a  class="dropdown-toggle" data-toggle="dropdown" href="#">{{$menuItem->title}}</a>
                <ul class="dropdown-menu">
                    <li ><a href="portfolio-list-1.html">Submenu1.1</a></li>
                    <li ><a href="portfolio-list-2.html">Submenu1.2</a></li>
                </ul>
            </li>
            @endforeach
            <li ><a href="portfolio-item-2.html">Submenu2</a></li>
            <li ><a href="portfolio-item-3.html">Submenu3</a></li>
        </ul>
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