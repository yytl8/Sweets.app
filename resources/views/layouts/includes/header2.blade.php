<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="../images/favicon.png" type="image/x-icon">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">

    <!-- Title -->
    <title>viho - Premium Admin Template</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Icons and Fonts -->
    <link rel="stylesheet" href="{{ asset('css/cs/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs/icofont.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs/themify.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs/flag-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs/feather-icon.css') }}">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('css/cs/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs/owlcarousel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cs/range-slider.css') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/cs/bootstrap.css') }}">

    <!-- App Style -->
    <link rel="stylesheet" href="{{ asset('css/cs/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ asset('css/cs/color-1.css') }}" media="screen">

    <!-- Responsive -->
    <link rel="stylesheet" href="{{ asset('css/cs/responsive.css') }}">
</head>

<body class="dark-only pace-done">
    <div class="page-wrapper compact-wrapper modern-sidebar" id="pageWrapper">
        <div class="loader-wrapper">
            <div class="theme-loader">
                <div class="loader-p"></div>
            </div>
        </div>
        <!-- Loader ends-->
        <!-- page-wrapper Start-->

        <!-- Page Header Start-->
        <div class="page-main-header">
            <div class="main-header-right row m-0">
                <div class="main-header-left">
                    <div class="logo-wrapper"><a href="index.html"><img class="img-fluid" src="../images/logo/logo.png"
                                alt=""></a></div>
                    <div class="dark-logo-wrapper"><a href="index.html"><img class="img-fluid"
                                src="../images/logo/dark-logo.png" alt=""></a></div>
                    <div class="toggle-sidebar"><i class="status_toggle middle" data-feather="align-center"
                            id="sidebar-toggle"></i></div>
                </div>
                <div class="left-menu-header col">
                    <ul>
                        <li>
                            <form class="form-inline search-form">
                                <div class="search-bg"><i class="fa fa-search"></i>
                                    <input class="form-control-plaintext" placeholder="Search here.....">
                                </div>
                            </form><span class="d-sm-none mobile-search search-bg"><i class="fa fa-search"></i></span>
                        </li>
                    </ul>
                </div>
                <div class="nav-right col pull-right right-menu p-0">
                    <ul class="nav-menus">
                        <li><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i
                                    data-feather="maximize"></i></a></li>
                        <li class="onhover-dropdown">
                            <div class="bookmark-box"><i data-feather="star"></i></div>
                            <div class="bookmark-dropdown onhover-show-div">
                                <div class="form-group mb-0">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-search"></i></span></div>
                                        <input class="form-control" type="text" placeholder="Search for bookmark...">
                                    </div>
                                </div>
                                <ul class="m-t-5">
                                    <li class="add-to-bookmark"><i class="bookmark-icon"
                                            data-feather="inbox"></i>Email<span class="pull-right"><i
                                                data-feather="star"></i></span></li>
                                    <li class="add-to-bookmark"><i class="bookmark-icon"
                                            data-feather="message-square"></i>Chat<span class="pull-right"><i
                                                data-feather="star"></i></span></li>
                                    <li class="add-to-bookmark"><i class="bookmark-icon"
                                            data-feather="command"></i>Feather
                                        Icon<span class="pull-right"><i data-feather="star"></i></span></li>
                                    <li class="add-to-bookmark"><i class="bookmark-icon"
                                            data-feather="airplay"></i>Widgets<span class="pull-right"><i
                                                data-feather="star"> </i></span></li>
                                </ul>
                            </div>
                        </li>
                        <li class="onhover-dropdown">
                            <div class="notification-box"><i data-feather="bell"></i><span
                                    class="dot-animated"></span>
                            </div>
                            <ul class="notification-dropdown onhover-show-div">
                                <li>
                                    <p class="f-w-700 mb-0">You have 3 Notifications<span
                                            class="pull-right badge badge-primary badge-pill">4</span></p>
                                </li>
                                <li class="noti-primary">
                                    <div class="media"><span class="notification-bg bg-light-primary"><i
                                                data-feather="activity"> </i></span>
                                        <div class="media-body">
                                            <p>Delivery processing </p><span>10 minutes ago</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="noti-secondary">
                                    <div class="media"><span class="notification-bg bg-light-secondary"><i
                                                data-feather="check-circle"> </i></span>
                                        <div class="media-body">
                                            <p>Order Complete</p><span>1 hour ago</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="noti-success">
                                    <div class="media"><span class="notification-bg bg-light-success"><i
                                                data-feather="file-text"> </i></span>
                                        <div class="media-body">
                                            <p>Tickets Generated</p><span>3 hour ago</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="noti-danger">
                                    <div class="media"><span class="notification-bg bg-light-danger"><i
                                                data-feather="user-check"> </i></span>
                                        <div class="media-body">
                                            <p>Delivery Complete</p><span>6 hour ago</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <div class="mode"><i class="fa fa-moon-o"></i></div>
                        </li>
                        <li class="onhover-dropdown"><i data-feather="message-square"></i>
                            <ul class="chat-dropdown onhover-show-div">
                                <li>
                                    <div class="media"><img class="img-fluid rounded-circle me-3"
                                            src="../images/user/4.jpg" alt="">
                                        <div class="media-body"><span>Ain Chavez</span>
                                            <p class="f-12 light-font">Lorem Ipsum is simply dummy...</p>
                                        </div>
                                        <p class="f-12">32 mins ago</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="media"><img class="img-fluid rounded-circle me-3"
                                            src="../images/user/1.jpg" alt="">
                                        <div class="media-body"><span>Erica Hughes</span>
                                            <p class="f-12 light-font">Lorem Ipsum is simply dummy...</p>
                                        </div>
                                        <p class="f-12">58 mins ago</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="media"><img class="img-fluid rounded-circle me-3"
                                            src="../images/user/2.jpg" alt="">
                                        <div class="media-body"><span>Kori Thomas</span>
                                            <p class="f-12 light-font">Lorem Ipsum is simply dummy...</p>
                                        </div>
                                        <p class="f-12">1 hr ago</p>
                                    </div>
                                </li>
                                <li class="text-center"> <a class="f-w-700" href="javascript:void(0)">See All </a>
                                </li>
                            </ul>
                        </li>
                        <li class="onhover-dropdown p-0">
                            <button class="btn btn-primary-light" type="button"><a href="login_two.html"><i
                                        data-feather="log-out"></i>Log out</a></button>
                        </li>
                    </ul>
                </div>
                <div class="d-lg-none mobile-toggle pull-right w-auto"><i data-feather="more-horizontal"></i></div>
            </div>
        </div>
        <div class="page-body-wrapper horizontal-menu">
            <!-- Page Sidebar Start-->
            <header class="main-nav">
                <div class="sidebar-user text-center"><a class="setting-primary" href="javascript:void(0)"><i
                            data-feather="settings"></i></a><img class="img-90 rounded-circle"
                        src="../images/dashboard/1.png" alt="">
                    <div class="badge-bottom"><span class="badge badge-primary">New</span></div><a
                        href="user-profile.html">
                        <h6 class="mt-3 f-14 f-w-600">Emay Walter</h6>
                    </a>
                    <p class="mb-0 font-roboto">Human Resources Department</p>
                    <ul>
                        <li><span><span class="counter">19.8</span>k</span>
                            <p>Follow</p>
                        </li>
                        <li><span>2 year</span>
                            <p>Experince</p>
                        </li>
                        <li><span><span class="counter">95.2</span>k</span>
                            <p>Follower </p>
                        </li>
                    </ul>
                </div>
                <nav>
                    <div class="main-navbar">
                        <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                        <div id="mainnav">
                            <ul class="nav-menu custom-scrollbar">
                                <li class="back-btn">
                                    <div class="mobile-back text-end"><span>Back</span><i
                                            class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                                </li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>General </h6>
                                    </div>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="home"></i><span>Dashboard</span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="index.html">Default</a></li>
                                        <li><a href="dashboard-02.html">Ecommerce</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="airplay"></i><span>Widgets</span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="general-widget.html">General</a></li>
                                        <li><a href="chart-widget.html">Chart</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="layout"></i><span>Page layout</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>Components </h6>
                                    </div>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="box"></i><span>Ui Kits</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="folder-plus"></i><span>Bonus Ui</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="edit-3"></i><span>Builders</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="cloud-drizzle"></i><span>Animation</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="command"></i><span>Icons</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="cloud"></i><span>Buttons</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="bar-chart"></i><span>Charts</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>Forms</h6>
                                    </div>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="sliders"></i><span>Form Controls </span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="package"></i><span>Form Widgets</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="layout"></i><span>Form layout</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>Table</h6>
                                    </div>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="server"></i><span>Bootstrap Tables </span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="database"></i><span>Data Tables </span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="hard-drive"></i><span>Ex. Data Tables </span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav"
                                        href="jsgrid-table.html"><i data-feather="file-text"></i><span>Js Grid
                                            Table</span></a></li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>Applications </h6>
                                    </div>
                                </li>
                                <li class="dropdown"> <a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="box"></i><span>Project </span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="projects.html">Project List</a></li>
                                        <li><a href="projectcreate.html">Create new </a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav"
                                        href="file-manager.html"><i data-feather="git-pull-request"></i><span>File
                                            manager</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav" href="kanban.html"><i
                                            data-feather="monitor"></i><span>kanban Board</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="shopping-bag"></i><span>Ecommerce</span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="product.html">Product</a></li>
                                        <li><a href="product-page.html">Product page</a></li>
                                        <li><a href="list-products.html">Product list</a></li>
                                        <li><a href="payment-details.html">Payment Details</a></li>
                                        <li><a href="order-history.html">Order History</a></li>
                                        <li><a href="invoice-template.html">Invoice</a></li>
                                        <li><a href="cart.html">Cart</a></li>
                                        <li><a href="list-wish.html">Wishlist</a></li>
                                        <li><a href="checkout.html">Checkout</a></li>
                                        <li><a href="pricing.html">Pricing</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="mail"></i><span>Email</span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="email_inbox.html">Mail Inbox</a></li>
                                        <li><a href="email_read.html">Read mail</a></li>
                                        <li><a href="email_compose.html">Compose</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="message-circle"></i><span>Chat</span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="chat.html">Chat App</a></li>
                                        <li><a href="chat-video.html">Video chat</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="users"></i><span>Users</span></a>
                                    <ul class="nav-submenu menu-content">
                                        <li><a href="user-profile.html">Users Profile</a></li>
                                        <li><a href="edit-profile.html">Users Edit</a></li>
                                        <li><a href="user-cards.html">Users Cards</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav" href="bookmark.html"><i
                                            data-feather="heart"></i><span>Bookmarks</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav" href="contacts.html"><i
                                            data-feather="list"></i><span>Contacts</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav" href="task.html"><i
                                            data-feather="check-square"></i><span>Tasks</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav"
                                        href="calendar-basic.html"><i data-feather="calendar"></i><span>Calender
                                        </span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav"
                                        href="social-app.html"><i data-feather="zap"></i><span>Social App</span></a>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav" href="to-do.html"><i
                                            data-feather="clock"></i><span>To-Do</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav" href="search.html"><i
                                            data-feather="search"></i><span>Search Result</span></a></li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>Pages </h6>
                                    </div>
                                </li>
                                <li><a class="nav-link menu-title link-nav" href="landing-page.html"><i
                                            data-feather="navigation-2"></i><span>Landing page</span></a></li>
                                <li><a class="nav-link menu-title link-nav" href="sample-page.html"><i
                                            data-feather="file"></i><span>Sample page</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav"
                                        href="internationalization.html"><i
                                            data-feather="aperture"></i><span>Internationalization</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title link-nav"
                                        href="../starter-kit/index.html"><i data-feather="anchor"></i><span>Starter
                                            kit </span></a></li>
                                <li class="mega-menu"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="layers"></i><span>Others</span></a>
                                    <div class="mega-menu-container menu-content">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col mega-box">
                                                    <div class="link-section">
                                                        <div class="submenu-title">
                                                            <h5>Error Page</h5>
                                                        </div>
                                                        <div class="submenu-content opensubmegamenu">
                                                            <ul>

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col mega-box">
                                                    <div class="link-section">
                                                        <div class="submenu-title">
                                                            <h5> Authentication</h5>
                                                        </div>
                                                        <div class="submenu-content opensubmegamenu">
                                                            <ul>

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col mega-box">
                                                    <div class="link-section">
                                                        <div class="submenu-title">
                                                            <h5>Coming Soon</h5>
                                                        </div>
                                                        <div class="submenu-content opensubmegamenu">
                                                            <ul>

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col mega-box">
                                                    <div class="link-section">
                                                        <div class="submenu-title">
                                                            <h5>Email templates</h5>
                                                        </div>
                                                        <div class="submenu-content opensubmegamenu">
                                                            <ul>

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>Miscellaneous </h6>
                                    </div>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="image"></i><span>Gallery</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="edit"></i><span>Blog</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li><a class="nav-link menu-title link-nav" href="faq.html"><i
                                            data-feather="help-circle"></i><span>FAQ</span></a></li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="user-check"></i><span>Job Search</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="layers"></i><span>Learning</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="map"></i><span>Maps</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="git-pull-request"></i><span>Editors</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                            data-feather="database"></i><span>Knowledgebase</span></a>
                                    <ul class="nav-submenu menu-content">

                                    </ul>
                                </li>
                                <li><a class="nav-link menu-title link-nav" href="support-ticket.html"><i
                                            data-feather="headphones"></i><span>Support Ticket</span></a></li>
                            </ul>
                        </div>
                        <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
                    </div>
                </nav>
            </header>
            <!-- Page Sidebar Ends-->
            <div class="page-body">

            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 footer-copyright">
                            <p class="mb-0">Copyright 2021-22 © viho All rights reserved.</p>
                        </div>
                        <div class="col-md-6">
                            <p class="pull-right mb-0">Hand crafted & made with <i
                                    class="fa fa-heart font-secondary"></i>
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- latest jquery-->
    <script src="{{ asset('js/j/jquery-3.5.1.min.js') }}"></script>

    <!-- feather icon js-->
    <script src="{{ asset('js/j/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{ asset('js/j/icons/feather-icon/feather-icon.js') }}"></script>

    <!-- Sidebar jquery-->
    <script src="{{ asset('js/j/sidebar-menu.js') }}"></script>
    <script src="{{ asset('js/j/config.js') }}"></script>

    <!-- Bootstrap js-->
    <script src="{{ asset('js/j/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('js/j/bootstrap/bootstrap.min.js') }}"></script>

    <!-- Plugins JS start-->
    <script src="{{ asset('js/j/range-slider/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('js/j/range-slider/rangeslider-script.js') }}"></script>
    <script src="{{ asset('js/j/touchspin/vendors.min.js') }}"></script>
    <script src="{{ asset('js/j/touchspin/touchspin.js') }}"></script>
    <script src="{{ asset('js/j/touchspin/input-groups.min.js') }}"></script>
    <script src="{{ asset('js/j/owlcarousel/owl.carousel.js') }}"></script>
    <script src="{{ asset('js/j/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/j/select2/select2-custom.js') }}"></script>
    <script src="{{ asset('js/j/tooltip-init.js') }}"></script>
    <script src="{{ asset('js/j/product-tab.js') }}"></script>
    <!-- Plugins JS Ends-->

    <!-- Theme js-->
    <script src="{{ asset('js/j/script.js') }}"></script>
    <script src="{{ asset('js/j/theme-customizer/customizer.js') }}"></script>
</body>

</html>
