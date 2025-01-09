@php
    use Symfony\Component\HttpFoundation\Session\Session;

    $session = new Session();
    $sidebarMenu = $session->get('sidebar_menu', []);

    function sortMenuByOrderNumber(&$menu) {
        usort($menu, function($a, $b) {
            return $a['order_number'] <=> $b['order_number'];
        });

        foreach ($menu as &$item) {
            if (!empty($item['sub_menu'])) {
                sortMenuByOrderNumber($item['sub_menu']);
            }
        }
    }

    sortMenuByOrderNumber($sidebarMenu);

    function isActiveMenu($menu) {
        $slug = ltrim($menu['url_path'], '/');
        if (Request::is($slug) || Request::is($slug . '/*')) {
            return true;
        }
        if (!empty($menu['sub_menu'])) {
            foreach ($menu['sub_menu'] as $sub) {
                if (isActiveMenu($sub)) {
                    return true;
                }
            }
        }
        return false;
    }

    function filterByPermission($menu) {
        if (!empty($menu['permission_access']) && $menu['permission_access'][0]['is_read']) {
            return true;
        }
        
        if (!empty($menu['sub_menu'])) {
            foreach ($menu['sub_menu'] as $sub) {
                if (filterByPermission($sub)) {
                    return true;
                }
            }
        }

        return false;
    }

    function isLabelCheck($menu){
        if($menu['is_label']){
            return true;
        }
    }

    $sidebarMenu = array_filter($sidebarMenu, 'filterByPermission');
@endphp

<ul class="menu-inner mt-2">
    @if (count($sidebarMenu) > 0)
        @foreach ($sidebarMenu as $menu)
            @if ($menu['parent_id'] == null)
                @php 
                    $isLabel = isLabelCheck($menu); 
                @endphp
                @if ($isLabel)
                    <li class="menu-header small text-uppercase">
                        <span class="menu-header-text text-uppercase">{{ $menu['text_sidebar'] }}</span>
                    </li>
                @endif

                @if ((!empty($menu['sub_menu']) || !empty($menu['url_path'])) && !$isLabel)
                    @php $isActive = isActiveMenu($menu); @endphp
                    <li class="menu-item {{ $isActive ? 'active open' : '' }}">
                        @if (empty($menu['url_path']))
                            <a href="#submenu{{ $menu['sidebar_menu_id'] }}" class="menu-link menu-toggle" data-bs-toggle="collapse" aria-expanded="{{ $isActive ? 'true' : 'false' }}" aria-controls="submenu{{ $menu['sidebar_menu_id'] }}">
                                <i class="menu-icon tf-icons ti {{ $menu['icon'] }}"></i>
                                <div>{{ $menu['text_sidebar'] }}</div>
                            </a>
                        @else
                            <a href="{{ url($menu['url_path']) }}" class="menu-link">
                                <i class="menu-icon tf-icons ti {{ $menu['icon'] }}"></i>
                                <div>{{ $menu['text_sidebar'] }}</div>
                            </a>
                        @endif

                        @if (!empty($menu['sub_menu']))
                            <ul class="collapse list-unstyled ms-3 {{ $isActive ? 'show' : '' }}" id="submenu{{ $menu['sidebar_menu_id'] }}" style="padding: 5px 0 5px 0">
                                @foreach ($menu['sub_menu'] as $sub)
                                    @php 
                                        $isSubActive = isActiveMenu($sub);
                                        $hasPermission = filterByPermission($sub);
                                    @endphp
                                    
                                    @if ($hasPermission)
                                        <li class="menu-item {{ $isSubActive ? 'active open' : '' }}" style="padding: 5px 0 5px 0">
                                            @if (empty($sub['url_path']))
                                                <a href="#submenu{{ $sub['sidebar_menu_id'] }}" class="menu-link menu-toggle" data-bs-toggle="collapse" aria-expanded="{{ $isSubActive ? 'true' : 'false' }}" aria-controls="submenu{{ $sub['sidebar_menu_id'] }}">
                                                    <i class="menu-icon tf-icons ti {{ $sub['icon'] }}"></i>
                                                    <div>{{ $sub['text_sidebar'] }}</div>
                                                </a>
                                            @else
                                                <a href="{{ url($sub['url_path']) }}" class="menu-link">
                                                    <i class="menu-icon tf-icons ti {{ $sub['icon'] }}"></i>
                                                    <div>{{ $sub['text_sidebar'] }}</div>
                                                </a>
                                            @endif

                                            @if (!empty($sub['sub_menu']))
                                                <!-- Submenu Level 3 -->
                                                <ul class="collapse list-unstyled ms-3 {{ $isSubActive ? 'show' : '' }}" id="submenu{{ $sub['sidebar_menu_id'] }}" style="padding: 5px 0 5px 0">
                                                    @foreach ($sub['sub_menu'] as $subSub)
                                                        @if (filterByPermission($subSub))
                                                            <li class="menu-item {{ isActiveMenu($subSub) ? 'active open' : '' }}">
                                                                <a href="{{ url($subSub['url_path']) }}" class="menu-link">
                                                                    <i class="menu-icon tf-icons ti {{ $subSub['icon'] }}"></i>
                                                                    <div>{{ $subSub['text_sidebar'] }}</div>
                                                                </a>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endif
            @endif
        @endforeach
    @else
        <li class="menu-item">
            <div>No menu available</div>
        </li>
    @endif
</ul>