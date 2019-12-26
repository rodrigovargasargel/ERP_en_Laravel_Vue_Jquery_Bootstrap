<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">
            <li class="nav-header">
                <div class="dropdown profile-element">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="clear">
                            <span class="block m-t-xs">
                                <strong class="font-bold"><i class="fa fa-user-circle-o"></i> {{@Auth::user()->nombre}}</strong>
                            </span> <span class="text-muted text-xs block"><i class="fa fa-arrow-circle-o-down"></i> <b class="caret"></b></span>
                        </span>
                    </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <li> <a href="{{ route('logout') }}"> <i class="fa fa-sign-out"></i> Log out</a>
                        </li>
                    </ul>
                </div>
                <div class="logo-element">
                    <img src="{!! asset('img/logo_blanco.png') !!}"></img>
                </div>
           <!-- <li>

                <a href="{{ url('/') }}"><i class="fa fa-th-large"></i> <span class="nav-label">Main view</span></a>
            </li>
            <li>

                <a href="{{ url('/minor') }}"><i class="fa fa-th-large"></i> <span class="nav-label">Minor view</span> </a>
            </li>-->
            <li>
                <a href="#"><i class="fa fa-group"></i> <span class="nav-label">CLIENTES (mimin)</span> <span class="fa arrow"></span></a>
                 <ul class="nav nav-second-level collapse">
                    <li>
                        <a href="{{ url('/cliente') }}"><i class="fa fa-eye"></i> <span class="nav-label"> Ver Clientes</span> </a>
                    </li>
                    <li>
                        <a href="{{ url('/cliente_nuevo') }}"><i class="fa fa-group"></i> <span class="nav-label">Crear Cliente</span> </a>
                    </li>
                    <li>
                        <a href="{{ url('/servicio_nuevo') }}"><i class="fa fa-share"></i> <span class="nav-label">Crear Servicio</span> </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#"><i class="fa fa-gears"></i> <span class="nav-label">MANTENEDORES</span> <span class="fa arrow"></span></a>
                <ul class="nav nav-second-level collapse">
                    <li>
                        <a href="{{ url('/mantenedores/bodegas') }}"><i class="fa fa-archive"></i> <span class="nav-label"> Bodegas/Ubicaciones</span> </a>
                    </li>
                    <li>
                        <a href="{{ url('/mantenedores/costos') }}"><i class="fa fa-dollar"></i> <span class="nav-label">Costos</span> </a>
                    </li>
                    <li>
                        <a href="{{ url('/mantenedores/sites') }}"><i class="fa fa-map-marker"></i> <span class="nav-label">Estaciones R. Planning</span> </a>
                    </li>

                    <li>
                        <a href="{{ url('/mantenedores/marcas') }}"><i class="fa fa-th-list"></i> <span class="nav-label">Marcas</span> </a>
                    </li>
                    <li>
                        <a href="{{ url('/mantenedores/modelos') }}"><i class="fa fa-share-alt"></i> <span class="nav-label">Modelos</span> </a>
                    </li>
                    <li>
                        <a href="{{ url('/mantenedores/proveedores') }}"><i class="fa fa-dropbox"></i> <span class="nav-label">Proveedores</span> </a>
                    </li>

                    <li>
                        <a href="{{ url('/mantenedores/productos') }}"><i class="fa fa-shopping-bag"></i> <span class="nav-label">Productos/Insumos</span> </a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="#"><i class="fa fa-barcode"></i> <span class="nav-label">INVENTARIOS</span> <span class="fa arrow"></span></a>
                <ul class="nav nav-second-level collapse">
                    <li>
                        <a href="{{ url('/inventarios/compras') }}"><i class="fa fa-shopping-cart"></i> <span class="nav-label"> Compras</span> </a>
                    <li>
                    <li>
                        <a href="{{ url('/inventarios/existencias') }}"><i class="fa fa-binoculars"></i> <span class="nav-label"> STOCK</span> </a>
                    <li>
                    <li>
                        <a href="{{ url('/inventarios/traslados') }}"><i class="fa fa-exchange"></i> <span class="nav-label"> Traslados</span> </a>
                    <li>
                    <li>
                        <a href="{{ url('/inventarios/rma') }}"><i class="fa fa-retweet"></i> <span class="nav-label"> RMA</span> </a>
                    <li>

                    <li>
                        <a href="{{ url('/inventarios/entrega_equipo') }}"><i class="fa fa-drivers-license"></i> <span class="nav-label"> Entrega de Equipos</span> </a>
                    <li>
                </ul>
            </li>


        </ul>

    </div>
</nav>
