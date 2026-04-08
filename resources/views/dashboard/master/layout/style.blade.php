
@if(\Illuminate\Support\Facades\App::isLocale('ar'))
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/vendors-rtl.min.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/charts/apexcharts.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/extensions/tether-theme-arrows.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/extensions/tether.min.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/extensions/shepherd-theme-default.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/pickers/pickadate/pickadate.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/colors.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/components.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/pages/dashboard-analytics.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/pages/card-analytics.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/plugins/tour/tour.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/plugins/charts/chart-apex.css">

    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css-rtl/custom-rtl.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/assets/css/style-rtl.css">
    <!-- END: Custom CSS-->

@else
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css" rel="stylesheet"/>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/vendors.min.css">

    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/themes/bordered-layout.css">
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/core/menu/menu-types/vertical-menu.css">

    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/assets/css/style.css">
    <!-- END: Custom CSS-->

@endif
<link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/forms/select/select2.min.css">
<link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/assets/css/admin-refresh.css">
