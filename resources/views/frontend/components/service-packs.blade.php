@props(['service'])

<div class="service-area bg-relative pd-top-100">
    <img class="position-bottom-left top_image_bounce" src="{{ asset('assets/img/icon/4.png') }}" alt="img">
    <div class="container">
        <div class="section-title text-center wow animated fadeInUp" data-wow-duration="0.8s">
            <h6 class="sub-title">Nos offres pour {{ $service->title }}</h6>
            <h2 class="title"><span>Choisissez votre </span> Pack</h2>
        </div>
        <div class="row">
            @foreach($service->servicePacks->where('is_active', true) as $pack)
                <div class="col-lg-4 col-md-6">
                    <div class="single-service-inner text-center wow animated fadeInUp" data-wow-duration="0.8s"
                        data-wow-delay="0.3s">
                        <div class="thumb">
                            <h2 class="mb-3">{{ number_format($pack->price, 2) }}€ <sub>/mois</sub></h2>
                            <h4 class="pack-type mb-4">{{ $pack->pack_type }}</h4>
                        </div>
                        <div class="details">
                            <ul class="features-list">
                                @foreach($pack->features as $feature)
                                    <li><i class="fas fa-check text-success me-2"></i>{{ $feature }}</li>
                                @endforeach
                            </ul>
                            <a href="{{ route('demande.service', ['service' => $service->title, 'pack' => $pack->pack_type]) }}" 
                               class="btn btn-primary mt-4">Choisir ce pack</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.features-list {
    list-style: none;
    padding: 0;
    margin: 0;
    text-align: left;
}
.features-list li {
    margin-bottom: 10px;
    padding: 8px;
    border-bottom: 1px solid #eee;
}
.pack-type {
    color: #246BFD;
    font-weight: bold;
    text-transform: uppercase;
}
</style> 