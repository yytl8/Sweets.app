
<!--
    - HEADER
  -->

<header class="headerall">
    <div class="header-top">
        <div class="container">
            <ul class="header-social-container">
                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-facebook"></ion-icon>
                    </a>
                </li>

                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-twitter"></ion-icon>
                    </a>
                </li>

                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-instagram"></ion-icon>
                    </a>
                </li>

                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-linkedin"></ion-icon>
                    </a>
                </li>
            </ul>

            <div class="header-alert-news">
                <p>
                    <b>Free Shipping</b>
                    This Week Order Over - $150
                </p>
            </div>

            <div class="header-top-actions">
                <select name="language">
                    <option value="en-US">English</option>
                    <option value="pl-PL">Polish</option>
                    <option value="fr">Fran&ccedil;ais</option>
                </select>
            </div>
        </div>
    </div>

    <div class="header-main">
        <div class="container">
            <a  class="header-logo">
                <img src="{{ asset('storage/img/logo/Logo2.webp') }}"  width="60"
                    height="60" />
            </a>

            <form  class="header-search-container">
                <input type="search" name="query" class="search-field" placeholder="Enter your product name..."
                    required />

                <button class="search-btn">
                    <ion-icon name="search-outline"></ion-icon>
                </button>
            </form>


            <div class="header-user-actions">
                <div class="header-user-actions"
                    style="display: flex; align-items: center; justify-content: space-between;">
                    <div class="dropdown"  style="text-align: center;">
                        <style>
                            #navbarDropdownMenuAvatar::after {
                                display: none;
                            }
                        </style>
                        <a class="dropdown-toggle d-flex flex-column align-items-center hidden-arrow" href="#"
                            id="navbarDropdownMenuAvatar" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                            style="position: relative;">
                            <ion-icon name="person-outline" style="font-size: 24px; color: #757575;"></ion-icon>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuAvatar">

                                <li>
                                    <p style="text-align: center; background: var(--bittersweet);">
                                        Hello,

                                    </p>
                                </li>
                                <li><a class="dropdown-item">

                                        profile</a></li>
                                <li><a class="dropdown-item" >Cart</a></li>
                                <li><a class="dropdown-item">Settings</a>
                                </li>

                                    <li>
                                        <form
                                            style="text-align: center;margin-left: 18px;" method="POST">

                                            <button style="text-align: center;" type="submit">Logout</button>
                                        </form>
                                    </li>

                                    <li>
                                        <form action="{{ route('seller.logout') }}"
                                            style="text-align: center;margin-left: 18px;" method="POST">

                                            <button style="text-align: center;" type="submit">Logout</button>
                                            @csrf
                                        </form>
                                    </li>

                                <li><a class="dropdown-item" >Log in</a></li>

                        </ul>
                    </div>
                </div>

                <a  class="action-btn" style="text-align: center;">
                    <ion-icon name="heart-outline" style="font-size: 24px; color: #757575;"></ion-icon>
                    <span class="count-favorite"></span>
                </a>

                <a  class="action-btn" style="text-align: center;">
                    <ion-icon name="bag-handle-outline" style="font-size: 24px; color: #757575;"></ion-icon>
                    <span class="count-cart"></span>
                </a>

            </div>
        </div>
    </div>

    <nav class="desktop-navigation-menu">
        <div class="container">
            <ul class="desktop-menu-category-list">
                <li class="menu-category">
                    <a  class="menu-title">Home</a>
                </li>

                <li class="menu-category">
                    <a class="menu-title cursor">Categories</a>

                    <div class="dropdown-panel">
                        <ul class="dropdown-panel-list">
                            <li class="menu-title">
                                <a href="">Computers</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Gaming</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Learning</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Office</a>
                            </li>

                            <li class="panel-list-item">
                                <img src="" alt="computers"
                                    width="250" height="119" />
                            </li>
                        </ul>

                        <ul class="dropdown-panel-list">
                            <li class="menu-title">
                                <a href="">Laptops</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Gaming</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Learing</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Office</a>
                            </li>

                            <li class="panel-list-item">
                                <img src="" alt="men's fashion"
                                    width="250" height="119" />
                            </li>
                        </ul>

                        <ul class="dropdown-panel-list">
                            <li class="menu-title">
                                <a href="">Components</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Processors</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Graphics</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Power supply</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">


                                </a>
                            </li>
                        </ul>

                        <ul class="dropdown-panel-list">
                            <li class="panel-list-item">
                                <a href="">Cooling</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Disks</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Fans</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">Motherboards</a>
                            </li>

                            <li class="panel-list-item">
                                <a href="">

                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-category">
                    <a href="" class="menu-title">Computers</a>

                    <ul class="dropdown-list">
                        <li class="dropdown-item">
                            <a href="">Gaming</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Learning</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Office</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">All</a>
                        </li>
                    </ul>
                </li>

                <li class="menu-category">
                    <a href="" class="menu-title">Laptops</a>

                    <ul class="dropdown-list">
                        <li class="dropdown-item">
                            <a href="">Gaming</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Learning</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Office</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">All</a>
                        </li>
                    </ul>
                </li>

                <li class="menu-category">
                    <a href="" class="menu-title">Components</a>

                    <ul class="dropdown-list">
                        <li class="dropdown-item">
                            <a href="">Processors</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Graphics</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Memory RAM</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Motherboards</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Fans</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Cooling</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Disks</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Cases</a>
                        </li>

                        <li class="dropdown-item">
                            <a href="">Power supply</a>
                        </li>
                    </ul>
                </li>

                <li class="menu-category">
                    <a href="" class="menu-title">FAQ</a>
                </li>

                <li class="menu-category">
                    <a href="" class="menu-title">Hot Offers</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="mobile-bottom-navigation">
        <button class="action-btn" data-mobile-menu-open-btn>
            <ion-icon name="menu-outline"></ion-icon>
        </button>

        <button class="action-btn">
            <a href="">
                <ion-icon name="bag-handle-outline"></ion-icon>
            </a>
            <span class="count-cart">0</span>
        </button>

        <button class="action-btn">
            <a href="">
                <ion-icon name="home-outline"></ion-icon>
            </a>
        </button>

        <button class="action-btn">
            <a href="">
                <ion-icon name="heart-outline"></ion-icon></a>

            <span class="count-favorite">0</span>
        </button>

        <button class="action-btn" data-mobile-menu-open-btn>
            <ion-icon name="grid-outline"></ion-icon>
        </button>
    </div>

    <nav class="mobile-navigation-menu has-scrollbar" data-mobile-menu>
        <div class="menu-top">
            <h2 class="menu-title">Menu</h2>

            <button class="menu-close-btn" data-mobile-menu-close-btn>
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </div>

        <ul class="mobile-menu-category-list">
            <li class="menu-category">
                <a href="" class="menu-title">Home</a>
            </li>

            <li class="menu-category">
                <button class="accordion-menu" data-accordion-btn>
                    <p class="menu-title">Computers</p>

                    <div>
                        <ion-icon name="add-outline" class="add-icon"></ion-icon>
                        <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
                    </div>
                </button>

                <ul class="submenu-category-list" data-accordion>
                    <li class="submenu-category">
                        <a href="" class="submenu-title">Gaming</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Learning</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Office</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">All</a>
                    </li>
                </ul>
            </li>

            <li class="menu-category">
                <button class="accordion-menu" data-accordion-btn>
                    <p class="menu-title">Laptops</p>

                    <div>
                        <ion-icon name="add-outline" class="add-icon"></ion-icon>
                        <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
                    </div>
                </button>

                <ul class="submenu-category-list" data-accordion>
                    <li class="submenu-category">
                        <a href="" class="submenu-title">Gaming</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Learning</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Office</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">All</a>
                    </li>
                </ul>
            </li>

            <li class="menu-category">
                <button class="accordion-menu" data-accordion-btn>
                    <p class="menu-title">Components 1</p>

                    <div>
                        <ion-icon name="add-outline" class="add-icon"></ion-icon>
                        <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
                    </div>
                </button>

                <ul class="submenu-category-list" data-accordion>
                    <li class="submenu-category">
                        <a href="" class="submenu-title">Processors</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Graphics</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Memory RAM</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Motherboards</a>
                    </li>
                </ul>
            </li>

            <li class="menu-category">
                <button class="accordion-menu" data-accordion-btn>
                    <p class="menu-title">Components 2</p>

                    <div>
                        <ion-icon name="add-outline" class="add-icon"></ion-icon>
                        <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
                    </div>
                </button>

                <ul class="submenu-category-list" data-accordion>
                    <li class="submenu-category">
                        <a href="" class="submenu-title">Power supply</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Cooling</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Disks</a>
                    </li>

                    <li class="submenu-category">
                        <a href="" class="submenu-title">Fans</a>
                    </li>
                </ul>
            </li>

            <li class="menu-category">
                <a href="" class="menu-title">FAQ</a>
            </li>

            <li class="menu-category">
                <a href="" class="menu-title">Hot Offers</a>
            </li>
        </ul>

        <div class="menu-bottom">
            <ul class="menu-category-list">
                <li class="menu-category">
                    <button class="accordion-menu" data-accordion-btn>
                        <p class="menu-title">Language</p>
                        <ion-icon name="caret-back-outline" class="caret-back"></ion-icon>
                    </button>

                    <ul class="submenu-category-list" data-accordion>
                        <li class="submenu-category">
                            <button data-lang="en-US" class="submenu-title btn-lang">
                                English
                            </button>
                        </li>
                        <li class="submenu-category">
                            <button data-lang="pl-PL" class="submenu-title btn-lang">
                                Polish
                            </button>
                        </li>
                        <li class="submenu-category">
                            <button data-lang="fr" class="submenu-title btn-lang">
                                French
                            </button>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="menu-social">
            <ul class="menu-social-container">
                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-facebook"></ion-icon>
                    </a>
                </li>

                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-twitter"></ion-icon>
                    </a>
                </li>

                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-instagram"></ion-icon>
                    </a>
                </li>

                <li>
                    <a href="#" class="social-link">
                        <ion-icon name="logo-linkedin"></ion-icon>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</header>
<script defer src="{{ asset('js/bootstrap.bundle.js') }}"></script>
