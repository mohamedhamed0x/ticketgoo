@once
    @push('header')
        <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/charts/apexcharts.css">

        <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/pages/dashboard-ecommerce.css">
        <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/plugins/charts/chart-apex.css">
    @endpush
@endonce
<!-- Goal Overview Card -->
<div class="col-lg-4 col-md-6 col-12">
    <div class="card card-browser-states">

        <div class="card-body">
            <div class="browser-states">

                <div class="d-flex align-items-center">
                    <div class="fw-bold text-body-heading me-1">54.4%</div>
                    <div id="{{$id ?? 'id'}}"></div>
                </div>
            </div>


{{--            <div class="browser-states">--}}
{{--                <div class="d-flex">--}}
{{--                    <img src="../../../app-assets/images/icons/opera.png" class="rounded me-1" height="30" alt="Opera Mini" />--}}
{{--                    <h6 class="align-self-center mb-0">Opera Mini</h6>--}}
{{--                </div>--}}
{{--                <div class="d-flex align-items-center">--}}
{{--                    <div class="fw-bold text-body-heading me-1">8.4%</div>--}}
{{--                    <div id="browser-state-chart-danger"></div>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
    </div>
</div>

<!--/ Goal Overview Card -->
@once
    @push('footer')
        <script src="{{asset('dashboard-assets')}}/app-assets/vendors/js/charts/apexcharts.min.js"></script>
    @endpush
@endonce
@push('footer')

    <script>
        $(window).on('load', function () {
            'use strict';


            var $trackBgColor{{$id}} = '{{$barColor}}';
            var $trackColor{{$id}} = '{{$color}}';



            var $goalOverviewChart{{$id}} = document.querySelector('#{{$id}}');
            var goalOverviewChartOptions{{$id}};
            var goalOverviewChart{{$id}};

            //------------ Goal Overview Chart ------------
            //---------------------------------------------
            goalOverviewChartOptions{{$id}} = {
                chart: {
                    height: 30,
                    width: 30,
                    type: 'radialBar'
                },
                grid: {
                    show: false,
                    padding: {
                        left: -15,
                        right: -15,
                        top: -12,
                        bottom: -15
                    }
                },
                colors: [$trackColor{{$id}}],
                series: [{{$value}}],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '22%'
                        },
                        track: {
                            background: $trackBgColor{{$id}}
                        },
                        dataLabels: {
                            showOn: 'always',
                            name: {
                                show: false
                            },
                            value: {
                                show: false
                            }
                        }
                    }
                },
                stroke: {
                    lineCap: 'round'
                }
            };

            goalOverviewChart{{$id}} = new ApexCharts($goalOverviewChart{{$id}}, goalOverviewChartOptions{{$id}});
            goalOverviewChart{{$id}}.render();
        });

    </script>
@endpush

