@once
    @push('header')
        <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/vendors/css/charts/apexcharts.css">

        <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/pages/dashboard-ecommerce.css">
        <link rel="stylesheet" type="text/css" href="{{asset('dashboard-assets')}}/app-assets/css/plugins/charts/chart-apex.css">
    @endpush
@endonce
<!-- Goal Overview Card -->
<div class="col-lg-4 col-md-3 col-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">{{$name ?? ''}}</h4>
{{--            <i data-feather="help-circle" class="font-medium-3 text-muted cursor-pointer"></i>--}}
        </div>
        <div class="card-body p-0">
            <div id="{{$id ?? 'id'}}" class="my-2"></div>
            <div class="row border-top text-center mx-0">
                <div class="col-6 border-end py-1">
                    <p class="card-text text-muted mb-0">{{__('Completed')}}</p>
                    <h3 class="fw-bolder mb-0">{{$completed}}</h3>
                </div>
                <div class="col-6 py-1">
                    <p class="card-text text-muted mb-0">{{__('In Progress')}}</p>
                    <h3 class="fw-bolder mb-0">{{$inProgress}}</h3>
                </div>
            </div>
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


            var $goalStrokeColor{{$id}} = '{{$barColor}}';
            var $strokeColor{{$id}} = '{{$strokeColor}}';
            var $textHeadingColor{{$id}} = '{{$textColor}}';
            var $gradientToColors{{$id}} = '{{$barColor2}}';



            var $goalOverviewChart{{$id}} = document.querySelector('#{{$id}}');
            var goalOverviewChartOptions{{$id}};
            var goalOverviewChart{{$id}};

            //------------ Goal Overview Chart ------------
            //---------------------------------------------
            goalOverviewChartOptions{{$id}} = {
                chart: {
                    height: 245,
                    type: 'radialBar',
                    sparkline: {
                        enabled: true
                    },
                    dropShadow: {
                        enabled: true,
                        blur: 3,
                        left: 1,
                        top: 1,
                        opacity: 0.1
                    }
                },
                colors: [$goalStrokeColor{{$id}}],
                plotOptions: {
                    radialBar: {
                        offsetY: -10,
                        startAngle: -150,
                        endAngle: 150,
                        hollow: {
                            size: '77%'
                        },
                        track: {
                            background: $strokeColor{{$id}},
                            strokeWidth: '50%'
                        },
                        dataLabels: {
                            name: {
                                show: false
                            },
                            value: {
                                color: $textHeadingColor{{$id}},
                                fontSize: '2.86rem',
                                fontWeight: '600'
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: 'horizontal',
                        shadeIntensity: 0.5,
                        gradientToColors: [$gradientToColors{{$id}}],
                        inverseColors: true,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 100]
                    }
                },
                series: [{{$value}}],
                stroke: {
                    lineCap: 'round'
                },
                grid: {
                    padding: {
                        bottom: 30
                    }
                }
            };
            goalOverviewChart{{$id}} = new ApexCharts($goalOverviewChart{{$id}}, goalOverviewChartOptions{{$id}});
            goalOverviewChart{{$id}}.render();
        });

    </script>
@endpush

