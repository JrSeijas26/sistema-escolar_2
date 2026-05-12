<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title & Logo
    |--------------------------------------------------------------------------
    */

    'title' => 'Gestión Escolar',
    'title_prefix' => '',
    'title_postfix' => '| Dashboard',

    'logo' => '<b>SGE</b> <small>Pro</small>',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image img-circle elevation-2',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Logo',

    /*
    |--------------------------------------------------------------------------
    | Preloader (Efecto de carga elegante)
    |--------------------------------------------------------------------------
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'Iniciando Sistema...',
            'effect' => 'animation__wobble',
            'width' => 80,
            'height' => 80,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu & Layout
    |--------------------------------------------------------------------------
    */

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-gradient-info', // Degradado moderno
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null, 

    /*
    |--------------------------------------------------------------------------
    | Estilos Visuales (Colores del tema)
    |--------------------------------------------------------------------------
    */

    'classes_auth_card' => 'card-outline card-info',
    'classes_auth_header' => 'bg-light',
    'classes_auth_body' => '',
    'classes_auth_footer' => 'text-center',
    'classes_auth_icon' => 'fa-lg text-info',
    'classes_auth_btn' => 'btn-flat btn-info',

    'classes_sidebar' => 'sidebar-dark-info elevation-4', // Azul cian profesional
    'classes_sidebar_nav' => 'nav-child-indent nav-compact', // Más ordenado
    'classes_topnav' => 'navbar-white navbar-light border-bottom-0', 
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 400,

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',

    /*
    |--------------------------------------------------------------------------
    | MENU (Organización de Alto Nivel)
    |--------------------------------------------------------------------------
    */

    'menu' => [
        // Navbar Search
        [
            'type'         => 'navbar-search',
            'text'         => 'Buscar...',
            'topnav_right' => true,
        ],
        [
            'type'         => 'fullscreen-widget',
            'topnav_right' => true,
        ],

        // Sidebar Header
        [
            'text' => 'MONITOREO',
            'type' => 'header',
        ],
        [
            'text' => 'Dashboard General',
            'url'  => '/',
            'icon' => 'fas fa-fw fa-chart-line',
            'label' => 'HOT',
            'label_color' => 'danger',
        ],

        [
            'text' => 'ACADÉMICO',
            'type' => 'header',
        ],
        [
            'text'    => 'Plan de Estudios',
            'icon'    => 'fas fa-fw fa-book-open',
            'submenu' => [
                [
                    'text' => 'Materias',
                    'url'  => 'admin/materias',
                    'icon' => 'far fa-fw fa-bookmark',
                ],
                [
                    'text' => 'Gestiones',
                    'url'  => 'admin/gestiones',
                    'icon' => 'far fa-fw fa-copy',
                ],
                [
                    'text' => 'Periodos',
                    'url'  => 'admin/periodos',
                    'icon' => 'far fa-fw fa-calendar-check',
                ],
            ],
        ],
        [
            'text'    => 'Estructura Escolar',
            'icon'    => 'fas fa-fw fa-sitemap',
            'submenu' => [
                [
                    'text' => 'Niveles',
                    'url'  => 'admin/niveles',
                ],
                [
                    'text' => 'Grados',
                    'url'  => 'admin/grados',
                ],
                [
                    'text' => 'Paralelos',
                    'url'  => 'admin/paralelos',
                ],
                [
                    'text' => 'Turnos',
                    'url'  => 'admin/turnos',
                    'icon' => 'far fa-fw fa-clock',
                ],
            ],
        ],

        [
            'text' => 'RECURSOS HUMANOS',
            'type' => 'header',
        ],
        [
            'text'    => 'Gestión de Personal',
            'icon'    => 'fas fa-fw fa-id-card-alt',
            'submenu' => [
                [
                    'text' => 'Administrativo',
                    'url'  => 'admin/personal/administrativo',
                    'icon' => 'fas fa-fw fa-user-tie',
                ],
                [
                    'text' => 'Cuerpo Docente',
                    'url'  => 'admin/personal/docente',
                    'icon' => 'fas fa-fw fa-chalkboard-teacher',
                ],
            ],
        ],

        [
            'text' => 'SEGURIDAD',
            'type' => 'header',
        ],
        [
            'text' => 'Roles y Permisos',
            'url'  => 'admin/roles',
            'icon' => 'fas fa-fw fa-shield-alt',
        ],
        [
            'text' => 'Configuración',
            'url'  => 'admin/configuracion',
            'icon' => 'fas fa-fw fa-user-cog',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Filters & Plugins
    |--------------------------------------------------------------------------
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11',
                ],
            ],
        ],
    ],

    'livewire' => false,
];