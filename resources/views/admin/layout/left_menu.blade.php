<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <a class="nav-link">
                    <div class="sb-nav-link-icon"></div>
                </a>

                <a class="nav-link {{ mainMenuActive('admin/dashboard') }}" href="{{url('admin')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                {{-- <div class="sb-sidenav-menu-heading">Core</div>

                <div class="sb-sidenav-menu-heading">Interface</div>
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts"
                    aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                    Layouts
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="layout-static.html">Static
                            Navigation</a><a class="nav-link" href="layout-sidenav-light.html">Light Sidenav</a>
                    </nav>
                </div>
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                    Pages
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseAuth"
                            aria-expanded="false" aria-controls="pagesCollapseAuth">Authentication
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div></a>
                        <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne"
                            data-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="login.html">Login</a><a
                                    class="nav-link" href="register.html">Register</a><a class="nav-link"
                                    href="password.html">Forgot Password</a></nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseError"
                            aria-expanded="false" aria-controls="pagesCollapseError">Error
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div></a>
                        <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne"
                            data-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="401.html">401
                                    Page</a><a class="nav-link" href="404.html">404 Page</a><a class="nav-link"
                                    href="500.html">500 Page</a></nav>
                        </div>
                    </nav>
                </div>

 --}}
                <div class="sb-sidenav-menu-heading">Master Menu</div>

                <a class="nav-link {{ mainMenuActive('admin/skill') }}" href="{{route('admin.skill.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Skill Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/keyword') }}" href="{{route('admin.keyword.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Keyword Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/category') }}" href="{{route('admin.category.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Category Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/tag') }}" href="{{route('admin.tag.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Tag Manager
                </a>
                <div class="sb-sidenav-menu-heading">Organize and Manage</div>


                <a class="nav-link {{ mainMenuActive('admin/blog') }}" href="{{route('admin.blog.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Blog Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/job') }}" href="{{route('admin.job.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Job Manager
                </a>
                <a class="nav-link {{ mainMenuActive('admin/faq') }}" href="{{route('admin.faq.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    FAQ Manager
                </a>

                <a class="nav-link {{ mainMenuActive('admin/content-manager') }}"
                    href="{{route('admin.content-manager.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-file"></i></div>
                    Content Manager
                </a>

                <a class="nav-link {{ mainMenuActive('admin/contact') }}" href="{{route('admin.contact.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-caret-right"></i></div>
                    Contact Form list
                </a>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            Super Admin
        </div>
    </nav>
</div>
