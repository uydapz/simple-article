<x-DashGlobeLayout :title="$title ?? ''">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h1 class="card-title text-primary">Selamat Datang {{ auth()->user()->name }}! 🎉</h1>
                            <p class="mb-4">
                               
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('admassets/img/illustrations/bg.webp') }}" height="140"
                                data-app-light-img="{{ asset('admassets/img/illustrations/bg.webp') }}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-4 order-1">
            <div class="row">
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="fa fa-chart-line" style="font-size: 30px;"></i>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Notif belum dibaca</span>
                            <h6 class="card-title text-nowrap mb-1 text-danger">{{ $notifBelum }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="fa fa-chart-line" style="font-size: 30px;"></i>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Notif sudah dibaca</span>
                            <h6 class="card-title text-nowrap mb-1 text-success">{{ $notifSudah }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="fa fa-users" style="font-size: 30px;"></i>
                                </div>
                            </div>
                            <span>Artikel tersedia</span>
                            <h6 class="card-title text-nowrap mb-1 text-warning">..</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="fa fa-users" style="font-size: 30px;"></i>
                                </div>
                            </div>
                            <span>Kritik/Saran </span>
                            <h6 class="card-title text-nowrap mb-1 text-warning">{{ $kritik }} / {{ $saran }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-DashGlobeLayout>
