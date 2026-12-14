@php
    // highlight child link only
    function isChildActive1($route)
    {
        return request()->routeIs($route) ? 'active' : '';
    }

    function isChildActive($route)
    {
        return request()->routeIs($route) ? 'mm-active' : '';
    }

    // expand submenu
    function showSubmenu($routes)
{
    $routeName = request()->route()->getName();
    $segments  = explode('.', $routeName);

    foreach ((array) $routes as $route) {
        $key = trim(str_replace('*', '', $route));

        if (in_array($key, $segments, true)) {
            return 'mm-show';
        }
    }

    return '';
}

    function showSubmenu2($routes)
{
    $routeName = request()->route()->getName();

    foreach ((array) $routes as $route) {

        if (str_contains($route, '*')) {
            $key = str_replace(['*', '.'], '', $route);

            if (str_contains(str_replace('.', '', $routeName), $key)) {
                return 'mm-show';
            }
        }

        if (request()->routeIs($route)) {
            return 'mm-show';
        }
    }

    return '';
}

    function showSubmenu1($routes)
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) return 'mm-show';
        }
        return '';
    }

    // mark parent li active ONLY to open submenu (NOT highlight purple)
    function isParent1($routes)
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) return 'mm-active';
        }
        return '';
    }
function isParent($routes)
{
    $routeName = request()->route()->getName(); // e.g. verify-students.index
    $segments  = explode('.', $routeName);     // ['verify-students','index']

    foreach ((array) $routes as $route) {
        $key = trim(str_replace('*', '', $route));

        if (in_array($key, $segments, true)) {
            return 'mm-active';
        }
    }

    return '';
}

    function isParent2($routes)
{
    $routeName = request()->route()->getName();

    foreach ((array) $routes as $route) {

        // If wildcard is used → strip it and do contains
        if (str_contains($route, '*')) {
            $key = str_replace(['*', '.'], '', $route);

            if (str_contains(str_replace('.', '', $routeName), $key)) {
                return 'mm-active';
            }
        }

        // Normal Laravel routeIs
        if (request()->routeIs($route)) {
            return 'mm-active';
        }
    }

    return '';
}
 

@endphp
