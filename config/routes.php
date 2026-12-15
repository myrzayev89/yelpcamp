<?php

// Marşrutlar: ünvanın (URL) hansı controller və action-a getdiyini təyin edir
// Qayda: yuxarıdakı marşrut birinci yoxlanılır, uyğun gələn ilk marşrut işləyir

use core\Router;

// /admin — admin panelin əsas səhifəsi
Router::add('^admin/?$', ['controller' => 'Main', 'action' => 'index', 'admin_prefix' => 'admin']);
// /admin/controller/action — admin paneldəki digər səhifələr (məs. /admin/review/approve)
Router::add('^admin/(?P<controller>[a-z-]+)/?(?P<action>[a-z-]+)?$', ['admin_prefix' => 'admin']);

// Boş ünvan — saytın əsas səhifəsi (axtarış, çeşidləmə, səhifə GET parametrləri ilə: ?q=&sort=&page=)
Router::add('^$', ['controller' => 'Main', 'action' => 'index']);
// Kampın səhifəsi: /campground/goytepe-mesesi
Router::add('^campground/(?P<slug>[a-z0-9-]+)/?$', ['controller' => 'Main', 'action' => 'show']);
// Haqqımızda
Router::add('^about/?$', ['controller' => 'Page', 'action' => 'about']);

// /controller/action — saytın digər səhifələri (məs. /user/login, /user/cabinet, /review/add)
Router::add('^(?P<controller>[a-z-]+)/(?P<action>[a-z-]+)/?$');
