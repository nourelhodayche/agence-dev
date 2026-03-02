<!-- footer area start -->
<footer class="footer-area bg-black bg-cover">
    <div class="footer-subscribe">
        <div class="container">
            <div class="footer-subscribe-inner bg-cover wow animated fadeInUp" data-wow-duration="0.8s"
                style="background-image: url('{{ asset('assets/img/bg/6.png') }}');">
                <div class="row">
                    <div class="col-lg-6">
                        <h2 class="mb-lg-0 mb-3">Abonnez-vous à notre Newsletter</h2>
                    </div>
                    <div class="col-lg-6 align-self-center text-lg-end">
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex justify-content-end">
                            @csrf
                            <input type="email" name="email" class="form-control" placeholder="Votre adresse e-mail" required>
                            <button type="submit" class="btn btn-black border-radius-0">S'abonner</button>
                        </form>
                        @if(session('success'))
                            <div class="mt-2 text-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="mt-2 text-danger">{{ session('error') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="widget widget_about wow animated fadeInUp" data-wow-duration="0.8s">
                    <div class="thumb">
                        <img src="{{ asset('assets/img/logo2.png') }}" alt="img">
                    </div>
                    <div class="details">
                        <p>  Agence digitale créative <br> spécialisée dans le web, <br>le design et la stratégie.</p>
                        <p class="mt-3"><i class="fa fa-phone-alt"></i> +212 7 10 47 39 38</p>
                        <p class="mt-2"><i class="fas fa-envelope"></i> +212 7 10 47 39 38</p>
                        <ul class="social-media">
                            <li>
                                <a href="https://www.facebook.com/" target="_blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://x.com/" target="_blank">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/" target="_blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/" target="_blank">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="widget widget_nav_menu wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.3s">
                    <h4 class="widget-title">Agence</h4>
                    <ul>
                        <li><a href="{{ route('about') }}"><i class="fas fa-arrow-right"></i> À Propos</a></li>
                        <li><a href="{{ route('blog') }}"><i class="fas fa-arrow-right"></i> Blogs</a></li>
                        <li><a href="{{ route('project') }}"><i class="fas fa-arrow-right"></i> Projets</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-arrow-right"></i> Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="widget widget_nav_menu wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.6s">
                    <h4 class="widget-title">Nos Services</h4>
                    <ul>
                        </li>
                        <li><a href="{{ route('service') }}"><i class="fas fa-arrow-right"></i>Création de Site Web</a>
                        </li>
                        <li><a href="{{ route('serviceOne') }}"><i class="fas fa-arrow-right"></i>Google Ads</a>
                        </li>
                        <li><a href="{{ route('serviceTwo') }}"><i class="fas fa-arrow-right"></i> Meta Ads</a>
                        </li>
                        <li><a href="{{ route('serviceThree') }}"><i class="fas fa-arrow-right"></i>Community Management</a>
                        </li>
                        <li><a href="{{ route('serviceFour') }}"><i class="fas fa-arrow-right"></i>Rebranding & Identité Visuelle </a>
                        </li>
                        <li><a href="{{ route('serviceDetails') }}"><i class="fas fa-arrow-right"></i>Maintenance & Support Technique</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="widget widget-recent-post wow animated fadeInUp" data-wow-duration="0.8s"
                    data-wow-delay="0.9s">
                    <h4 class="widget-title">Blog Récent</h4>
                    <ul>
                        <li>
                            <div class="media">
                                <div class="media-left">
                                    <img src="{{ asset('assets/img/widget/1.png') }}" alt="blog">
                                </div>
                                <div class="media-body align-self-center">
                                    <div class="post-info mb-2"><i class="far fa-calendar-alt"></i><span>Mars 8,2025</span></div>
                                    <h6 class="title mb-0"><a href="{{ route('blogDetails') }}"> quand et pourquoi repenser votre identité visuelle ?</a></h6>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="media">
                                <div class="media-left">
                                    <img src="{{ asset('assets/img/widget/2.png') }}" alt="blog">
                                </div>
                                <div class="media-body align-self-center">
                                    <div class="post-info mb-2"><i class="far fa-calendar-alt"></i><span>Fevrier 20, 2025/span></div>
                                    <h6 class="title mb-0">
                                        <a href="{{ route('blogGrid') }}">Google Ads ou Meta Ads : que choisir pour votre business ?</a>
                                    </h6>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6 align-self-center">
                    <p>© DevCreativ 2025 | Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-lg-end">
                    <a href="{{ route('contact') }}">Contactez-Nous</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer area end -->

@push('scripts')
<script>
// Attendre que le document soit complètement chargé
document.addEventListener('DOMContentLoaded', function() {
    // Récupérer le formulaire
    var form = document.getElementById('newsletter-form');
    var messageDiv = document.getElementById('newsletter-message');

    // Ajouter l'écouteur d'événement sur le formulaire
    if (form) {
        form.addEventListener('submit', function(e) {
            // Empêcher la soumission normale du formulaire
            e.preventDefault();

            // Afficher le message de chargement
            messageDiv.textContent = 'Envoi en cours...';
            messageDiv.style.display = 'block';

            // Créer l'objet FormData
            var formData = new FormData(form);

            // Faire la requête AJAX
            fetch('{{ route("newsletter.subscribe") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                // Afficher le message de succès
                messageDiv.textContent = data.message;
                messageDiv.style.color = data.status === 'success' ? '#28a745' : '#dc3545';

                // Si succès, vider le formulaire
                if (data.status === 'success') {
                    form.reset();
                }
            })
            .catch(function(error) {
                // Afficher le message d'erreur
                messageDiv.textContent = 'Une erreur est survenue. Veuillez réessayer.';
                messageDiv.style.color = '#dc3545';
                console.error('Erreur:', error);
            });
        });
    }
});
</script>
@endpush
