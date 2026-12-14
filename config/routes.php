<?php

// Marşrutlar: ünvanın (URL) hansı controller və action-a getdiyini təyin edir
// Qayda: yuxarıdakı marşrut birinci yoxlanılır, uyğun gələn ilk marşrut işləyir

use core\Router;

// /admin — admin panelin əsas səhifəsi
Router::add('^admin/?$', ['controller' => 'Main', 'action' => 'index', 'admin_prefix' => 'admin']);
// /admin/controller/action — admin paneldəki digər səhifələr
Router::add('^admin/(?P<controller>[a-z-]+)/?(?P<action>[a-z-]+)?$', ['admin_prefix' => 'admin']);

// Boş ünvan — saytın əsas səhifəsi
Router::add('^$', ['controller' => 'Main', 'action' => 'index']);
Router::add('^campground/(?P<slug>[a-z0-9-]+)/?$', ['controller' => 'Main', 'action' => 'show']);

// /controller/action — saytın digər səhifələri
Router::add('^(?P<controller>[a-z-]+)/(?P<action>[a-z-]+)/?$');
